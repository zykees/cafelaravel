<?php

namespace App\Services;

use App\Models\User;
use App\Models\LineAccount;
use LINE\LINEBot;
use LINE\LINEBot\HTTPClient\CurlHTTPClient;
use LINE\LINEBot\MessageBuilder\FlexMessageBuilder;
use LINE\LINEBot\MessageBuilder\TextMessageBuilder;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use LINE\LINEBot\MessageBuilder\MultiMessageBuilder;
use LINE\LINEBot\MessageBuilder\ImageMessageBuilder;
use Illuminate\Support\Collection;

class LineService
{
    protected $bot;
    protected $channelToken;
    protected $channelSecret;
    protected $channelId;
    protected $callbackUrl;
    
    // Rate Limiting and Batch Processing
    private $messageQueue;
    private $lastSentTime;
    private $rateLimit = 1000; // messages per minute
    private $minInterval = 0.06; // seconds between messages
    private $retryAttempts = 3;
    private $retryDelay = 1000; // milliseconds
    private $batchSize = 5; // messages per batch
    
    // Rate Limiting Properties
    // protected $messageQueue = [];
    // protected $lastSentTime = null;
    // protected $rateLimit = 1000; // messages per minute
    // protected $minInterval = 0.06; // minimum interval between messages in seconds
    // protected $retryAttempts = 3;
    // protected $retryDelay = 1000; // milliseconds

    public function __construct()
    {
        // ตั้งค่า LINE Login
        $this->channelId = config('services.line.channel_id', '');
        $this->channelSecret = config('services.line.channel_secret', '');
        $this->callbackUrl = config('services.line.callback_url', '');
        
        // ตั้งค่า LINE Bot
        $this->channelToken = config('line.channel_token', '');
        
        // สร้าง instance เฉพาะเมื่อมีค่า config และมี LINE Bot SDK
        if ($this->channelToken && $this->channelSecret && class_exists('LINE\LINEBot\HTTPClient\CurlHTTPClient')) {
            try {
                $httpClient = new CurlHTTPClient($this->channelToken);
                $this->bot = new LINEBot($httpClient, ['channelSecret' => $this->channelSecret]);
            } catch (Exception $e) {
                Log::error('LINE Bot initialization failed: ' . $e->getMessage());
                $this->bot = null;
            }
        } else {
            $this->bot = null;
        }
    }
    
    /**
     * สร้าง URL สำหรับ LINE Login
     */
    public function getLoginUrl($state)
    {
        $params = http_build_query([
            'response_type' => 'code',
            'client_id' => $this->channelId,
            'redirect_uri' => $this->callbackUrl,
            'state' => $state,
            'scope' => 'profile openid',
            'bot_prompt' => 'aggressive'
        ]);

        return "https://access.line.me/oauth2/v2.1/authorize?{$params}";
    }

    /**
     * ขอ Access Token จาก Authorization Code
     */
    public function getAccessToken($code)
    {
        $response = Http::asForm()->post('https://api.line.me/oauth2/v2.1/token', [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->callbackUrl,
            'client_id' => $this->channelId,
            'client_secret' => $this->channelSecret
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('LINE Token Error:', $response->json());
        throw new Exception('Cannot get LINE access token');
    }

    /**
     * ดึงข้อมูลโปรไฟล์ผู้ใช้
     */
    public function getProfile($accessToken)
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$accessToken}"
        ])->get('https://api.line.me/v2/profile');

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('LINE Profile Error:', $response->json());
        throw new Exception('Cannot get LINE profile');
    }

    /**
     * ตรวจสอบความถูกต้องของ ID Token
     */
    public function verifyIdToken($idToken)
    {
        $response = Http::asForm()->post('https://api.line.me/oauth2/v2.1/verify', [
            'id_token' => $idToken,
            'client_id' => $this->channelId
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('LINE ID Token Error:', $response->json());
        throw new Exception('Cannot verify LINE ID token');
    }

    /**
     * รีเฟรช Access Token
     */
    public function refreshToken($refreshToken)
    {
        $response = Http::asForm()->post('https://api.line.me/oauth2/v2.1/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
            'client_id' => $this->channelId,
            'client_secret' => $this->channelSecret
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('LINE Refresh Token Error:', $response->json());
        throw new Exception('Cannot refresh LINE token');
    }

    /**
     * ส่งข้อความแจ้งเตือนไปยังผู้ใช้
     * @param User|object $user ผู้ใช้หรือออบเจ็กต์ที่มี line_user_id
     * @param string|array $message ข้อความหรือ Flex Message
     */
    // protected $messageQueue = [];
    // protected $lastSentTime = null;
    // protected $rateLimit = 1000; // messages per minute
    // protected $minInterval = 0.06; // minimum interval between messages in seconds

    public function sendNotification($user, $message, $options = []): bool
    {
        // ตรวจสอบว่า LINE Bot พร้อมใช้งานหรือไม่
        if (!$this->bot) {
            Log::info('LINE Bot is not configured yet. Skipping notification.');
            return false;
        }

        try {
            if (!$user->line_user_id) {
                return false;
            }

            // จัดการ Rate Limiting
            if ($this->lastSentTime !== null) {
                $timeSinceLastSend = microtime(true) - $this->lastSentTime;
                if ($timeSinceLastSend < $this->minInterval) {
                    usleep(($this->minInterval - $timeSinceLastSend) * 1000000);
                }
            }

            // ตรวจสอบประเภทของข้อความ
            if (is_string($message)) {
                $messageBuilder = new TextMessageBuilder($message);
            } elseif (isset($options['batch']) && $options['batch']) {
                // Add to queue for batch processing
                $this->messageQueue[] = [
                    'user_id' => $user->line_user_id,
                    'message' => $message
                ];
                return true;
            } else {
                // ส่ง Flex Message หรือข้อความประเภทอื่นๆ
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$this->channelToken}"
                ])->post('https://api.line.me/v2/bot/message/push', [
                    'to' => $user->line_user_id,
                    'messages' => [$message]
                ]);

                if (!$response->successful()) {
                    Log::error('LINE Notification Error:', $response->json());
                    return false;
                }

                return true;
            }

            $response = $this->bot->pushMessage($user->line_user_id, $messageBuilder);

            if (!$response->isSucceeded()) {
                Log::error('LINE Notification Error: ' . $response->getHTTPStatus() . ' ' . $response->getRawBody());
                return false;
            }

            return true;
        } catch (Exception $e) {
            Log::error('LINE Notification Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * ส่ง Flex Message สำหรับการจอง
     */
    public function sendBookingNotification(User $user, array $bookingData): bool
    {
        // ตรวจสอบว่า LINE Bot พร้อมใช้งานหรือไม่
        if (!$this->bot) {
            Log::info('LINE Bot is not configured yet. Skipping booking notification.');
            return false;
        }

        try {
            if (!$user->line_user_id) {
                return false;
            }

            $flexMessage = $this->createBookingFlexMessage($bookingData);
            $response = $this->bot->pushMessage($user->line_user_id, $flexMessage);

            if (!$response->isSucceeded()) {
                Log::error('LINE Flex Message Error: ' . $response->getHTTPStatus() . ' ' . $response->getRawBody());
                return false;
            }

            return true;
        } catch (Exception $e) {
            Log::error('LINE Flex Message Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * สร้าง Flex Message สำหรับการจอง
     */
    protected function createBookingFlexMessage(array $data): FlexMessageBuilder
    {
        $contents = [
            'type' => 'bubble',
            'header' => [
                'type' => 'box',
                'layout' => 'vertical',
                'contents' => [
                    [
                        'type' => 'text',
                        'text' => 'การจองของคุณ #' . $data['booking_id'],
                        'weight' => 'bold',
                        'size' => 'xl',
                        'color' => '#ffffff'
                    ]
                ],
                'backgroundColor' => '#0367D3'
            ],
            'body' => [
                'type' => 'box',
                'layout' => 'vertical',
                'contents' => [
                    [
                        'type' => 'box',
                        'layout' => 'horizontal',
                        'contents' => [
                            [
                                'type' => 'text',
                                'text' => 'โรงเรียน:',
                                'size' => 'sm',
                                'color' => '#555555',
                                'flex' => 2
                            ],
                            [
                                'type' => 'text',
                                'text' => $data['school_name'],
                                'size' => 'sm',
                                'color' => '#111111',
                                'flex' => 4
                            ]
                        ]
                    ],
                    [
                        'type' => 'box',
                        'layout' => 'horizontal',
                        'contents' => [
                            [
                                'type' => 'text',
                                'text' => 'วันที่:',
                                'size' => 'sm',
                                'color' => '#555555',
                                'flex' => 2
                            ],
                            [
                                'type' => 'text',
                                'text' => $data['booking_date'],
                                'size' => 'sm',
                                'color' => '#111111',
                                'flex' => 4
                            ]
                        ],
                        'margin' => 'md'
                    ],
                    [
                        'type' => 'box',
                        'layout' => 'horizontal',
                        'contents' => [
                            [
                                'type' => 'text',
                                'text' => 'สถานะ:',
                                'size' => 'sm',
                                'color' => '#555555',
                                'flex' => 2
                            ],
                            [
                                'type' => 'text',
                                'text' => $data['status'],
                                'size' => 'sm',
                                'color' => $this->getStatusColor($data['status']),
                                'flex' => 4,
                                'weight' => 'bold'
                            ]
                        ],
                        'margin' => 'md'
                    ]
                ]
            ],
            'footer' => [
                'type' => 'box',
                'layout' => 'vertical',
                'contents' => [
                    [
                        'type' => 'button',
                        'action' => [
                            'type' => 'uri',
                            'label' => 'ดูรายละเอียด',
                            'uri' => $data['detail_url']
                        ],
                        'style' => 'primary'
                    ]
                ]
            ]
        ];

        return new FlexMessageBuilder('การจองของคุณ', $contents);
    }

    /**
     * รับสีสำหรับสถานะการจอง
     */
    protected function getStatusColor(string $status): string
    {
        return match($status) {
            'confirmed' => '#2ECC71',
            'cancelled' => '#E74C3C',
            default => '#F1C40F'
        };
    }

    /**
     * เชื่อมต่อบัญชี LINE กับผู้ใช้
     */
    public function linkAccount(User $user, string $lineUserId): bool
    {
        // ตรวจสอบว่า LINE Bot พร้อมใช้งานหรือไม่
        if (!$this->bot) {
            Log::info('LINE Bot is not configured yet. Cannot link account.');
            return false;
        }

        try {
            LineAccount::updateOrCreate(
                ['user_id' => $user->id],
                ['line_user_id' => $lineUserId]
            );

            $user->update(['line_user_id' => $lineUserId]);

            // ส่งข้อความต้อนรับ
            $this->sendNotification($user, 'เชื่อมต่อบัญชีสำเร็จ! คุณจะได้รับการแจ้งเตือนเกี่ยวกับการจองผ่าน LINE');

            return true;
        } catch (Exception $e) {
            Log::error('LINE Account Linking Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * ยกเลิกการเชื่อมต่อบัญชี LINE
     */
    public function unlinkAccount(User $user): bool
    {
        try {
            // ส่งข้อความแจ้งยกเลิกการเชื่อมต่อ
            $this->sendNotification($user, 'บัญชีของคุณถูกยกเลิกการเชื่อมต่อกับ LINE แล้ว');

            LineAccount::where('user_id', $user->id)->delete();
            $user->update(['line_user_id' => null]);

            return true;
        } catch (Exception $e) {
            Log::error('LINE Account Unlinking Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * จัดการ Webhook Events จาก LINE Platform
     */
    public function handleWebhook($payload)
    {
        if (!isset($payload['events']) || !is_array($payload['events'])) {
            Log::error('Invalid webhook payload');
            return;
        }

        foreach ($payload['events'] as $event) {
            $this->handleEvent($event);
        }
    }

    /**
     * จัดการ Event แต่ละประเภทจาก LINE
     */
    protected function handleEvent($event)
    {
        if (!isset($event['type'])) {
            return;
        }

        $type = $event['type'];
        $userId = $event['source']['userId'] ?? null;

        if (!$userId) {
            return;
        }

        switch ($type) {
            case 'message':
                $this->handleMessage($event);
                break;
            
            case 'follow':
                $this->handleFollow($userId);
                break;
            
            case 'unfollow':
                $this->handleUnfollow($userId);
                break;

            case 'postback':
                $this->handlePostback($event);
                break;
        }
    }

    /**
     * จัดการข้อความที่ได้รับจากผู้ใช้
     */
    protected function handleMessage($event)
    {
        if (!isset($event['message']['type'])) {
            return;
        }

        $messageType = $event['message']['type'];
        $userId = $event['source']['userId'];

        switch ($messageType) {
            case 'text':
                $text = $event['message']['text'];
                // จัดการข้อความตามคีย์เวิร์ด
                if (str_contains(strtolower($text), 'สวัสดี')) {
                    $this->sendNotification(
                        (object)['line_user_id' => $userId], 
                        'สวัสดีค่ะ ยินดีต้อนรับสู่ Kids Cafe! 🎈'
                    );
                }
                elseif (str_contains(strtolower($text), 'จอง')) {
                    $this->sendBookingMenu($userId);
                }
                elseif (str_contains(strtolower($text), 'เมนู')) {
                    $this->sendMainMenu($userId);
                }
                break;
        }
    }

    /**
     * จัดการเมื่อผู้ใช้กด Follow
     */
    protected function handleFollow($userId)
    {
        $this->sendNotification(
            (object)['line_user_id' => $userId],
            "ยินดีต้อนรับสู่ Kids Cafe! 🎈\n\nเราพร้อมให้บริการและดูแลความสนุกของเด็กๆ ทุกคน\nสามารถพิมพ์ 'เมนู' เพื่อดูคำสั่งที่ใช้งานได้"
        );
    }

    /**
     * จัดการเมื่อผู้ใช้กด Unfollow
     */
    protected function handleUnfollow($userId)
    {
        // อัพเดทสถานะการ unfollow ใน database
        $user = User::where('line_user_id', $userId)->first();
        if ($user) {
            $this->unlinkAccount($user);
        }
    }

    /**
     * จัดการ Postback Events
     */
    protected function handlePostback($event)
    {
        if (!isset($event['postback']['data'])) {
            return;
        }

        $userId = $event['source']['userId'];
        $data = [];
        parse_str($event['postback']['data'], $data);

        switch ($data['action'] ?? '') {
            case 'booking':
                $this->sendBookingMenu($userId);
                break;
            case 'schedule':
                $this->sendScheduleMenu($userId);
                break;
        }
    }

    /**
     * ส่งเมนูหลัก
     */
    protected function sendMainMenu($userId)
    {
        $flexMessage = [
            'type' => 'flex',
            'altText' => 'เมนูหลัก Kids Cafe',
            'contents' => [
                'type' => 'bubble',
                'hero' => [
                    'type' => 'image',
                    'url' => asset('images/kids-cafe-banner.jpg'),
                    'size' => 'full',
                    'aspectRatio' => '20:13',
                    'aspectMode' => 'cover'
                ],
                'body' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'contents' => [
                        [
                            'type' => 'text',
                            'text' => 'Kids Cafe',
                            'weight' => 'bold',
                            'size' => 'xl',
                            'align' => 'center'
                        ],
                        [
                            'type' => 'text',
                            'text' => 'เลือกบริการที่ต้องการ',
                            'size' => 'sm',
                            'align' => 'center',
                            'margin' => 'md'
                        ]
                    ]
                ],
                'footer' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'spacing' => 'sm',
                    'contents' => [
                        [
                            'type' => 'button',
                            'style' => 'primary',
                            'action' => [
                                'type' => 'postback',
                                'label' => 'จองกิจกรรม',
                                'data' => 'action=booking'
                            ]
                        ],
                        [
                            'type' => 'button',
                            'style' => 'secondary',
                            'action' => [
                                'type' => 'postback',
                                'label' => 'ตารางกิจกรรม',
                                'data' => 'action=schedule'
                            ]
                        ],
                        [
                            'type' => 'button',
                            'action' => [
                                'type' => 'uri',
                                'label' => 'เว็บไซต์',
                                'uri' => route('home')
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $this->sendNotification((object)['line_user_id' => $userId], $flexMessage);
    }

    /**
     * ส่งเมนูการจอง
     */
    protected function sendBookingMenu($userId)
    {
        $message = [
            'type' => 'flex',
            'altText' => 'เมนูการจอง',
            'contents' => [
                'type' => 'bubble',
                'body' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'contents' => [
                        [
                            'type' => 'text',
                            'text' => 'การจองกิจกรรม',
                            'weight' => 'bold',
                            'size' => 'xl',
                            'align' => 'center'
                        ],
                        [
                            'type' => 'text',
                            'text' => 'กรุณาเลือกประเภทกิจกรรมที่ต้องการจอง',
                            'size' => 'sm',
                            'align' => 'center',
                            'margin' => 'md',
                            'color' => '#888888'
                        ]
                    ]
                ],
                'footer' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'spacing' => 'sm',
                    'contents' => [
                        [
                            'type' => 'button',
                            'action' => [
                                'type' => 'uri',
                                'label' => 'ดูกิจกรรมทั้งหมด',
                                'uri' => route('activities.index')
                            ],
                            'style' => 'primary'
                        ]
                    ]
                ]
            ]
        ];

        $this->sendNotification((object)['line_user_id' => $userId], $message);
    }

    /**
     * ส่งเมนูตารางกิจกรรม
     */
    protected function sendScheduleMenu($userId)
    {
        $message = [
            'type' => 'flex',
            'altText' => 'ตารางกิจกรรม',
            'contents' => [
                'type' => 'bubble',
                'body' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'contents' => [
                        [
                            'type' => 'text',
                            'text' => 'ตารางกิจกรรม',
                            'weight' => 'bold',
                            'size' => 'xl',
                            'align' => 'center'
                        ],
                        [
                            'type' => 'text',
                            'text' => 'ดูตารางกิจกรรมทั้งหมดได้ที่ปุ่มด้านล่าง',
                            'size' => 'sm',
                            'align' => 'center',
                            'margin' => 'md',
                            'color' => '#888888'
                        ]
                    ]
                ],
                'footer' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'spacing' => 'sm',
                    'contents' => [
                        [
                            'type' => 'button',
                            'action' => [
                                'type' => 'uri',
                                'label' => 'ดูตารางกิจกรรม',
                                'uri' => route('schedule.index')
                            ],
                            'style' => 'primary'
                        ]
                    ]
                ]
            ]
        ];

        $this->sendNotification((object)['line_user_id' => $userId], $message);
    }
}