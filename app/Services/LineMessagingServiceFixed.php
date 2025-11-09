<?php

namespace App\Services;

use App\Models\User;
use App\Models\LineAccount;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class LineMessagingService
{
    private $channelAccessToken;
    private $channelSecret;

    public function __construct()
    {
        $this->channelAccessToken = config('line.channel_access_token');
        $this->channelSecret = config('line.channel_secret');
    }

    /**
     * ส่งข้อความแบบง่าย
     */
    public function sendMessage($users, $message, array $options = []): bool
    {
        if (!$this->channelAccessToken) {
            Log::error('LINE Channel Access Token not configured');
            return false;
        }

        // แปลง user เป็น array ถ้าเป็น single user
        $users = $users instanceof Collection ? $users : collect([$users]);
        
        return $this->sendImmediate($users, $message);
    }

    /**
     * ส่ง Flex Message สำหรับการแจ้งเตือนการจอง
     */
    public function sendBookingNotification($user, $booking): bool
    {
        if (!$this->channelAccessToken || !$user->line_user_id) {
            Log::warning('Cannot send booking notification: LINE not configured or user has no LINE ID', [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'has_token' => !empty($this->channelAccessToken),
                'has_line_id' => !empty($user->line_user_id)
            ]);
            return false;
        }

        try {
            $flexMessage = $this->createBookingFlexMessage($booking);
            return $this->sendFlexMessage($user->line_user_id, $flexMessage);
        } catch (Exception $e) {
            Log::error('Exception while sending booking notification: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'booking_id' => $booking->id
            ]);
            return false;
        }
    }

    /**
     * ส่ง Flex Message ผ่าน LINE Messaging API
     */
    private function sendFlexMessage($lineUserId, $flexMessage): bool
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->channelAccessToken,
            ])->post('https://api.line.me/v2/bot/message/push', [
                'to' => $lineUserId,
                'messages' => [
                    [
                        'type' => 'flex',
                        'altText' => 'การจองทัศนศึกษา',
                        'contents' => $flexMessage
                    ]
                ]
            ]);

            if ($response->successful()) {
                Log::info('Booking notification sent successfully', [
                    'line_user_id' => $lineUserId,
                    'status' => $response->status()
                ]);
                return true;
            } else {
                Log::error('Failed to send booking notification', [
                    'line_user_id' => $lineUserId,
                    'status' => $response->status(),
                    'error' => $response->json()
                ]);
                return false;
            }
        } catch (Exception $e) {
            Log::error('Exception while sending flex message: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * ส่งข้อความทันที
     */
    private function sendImmediate($users, $message): bool
    {
        $success = true;
        foreach ($users as $user) {
            if (!$user->line_user_id) {
                continue;
            }

            try {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $this->channelAccessToken,
                ])->post('https://api.line.me/v2/bot/message/push', [
                    'to' => $user->line_user_id,
                    'messages' => [
                        [
                            'type' => 'text',
                            'text' => $message
                        ]
                    ]
                ]);

                if (!$response->successful()) {
                    Log::error('Failed to send message to user', [
                        'user_id' => $user->id,
                        'line_user_id' => $user->line_user_id,
                        'error' => $response->json()
                    ]);
                    $success = false;
                }
            } catch (Exception $e) {
                Log::error('Exception while sending message: ' . $e->getMessage());
                $success = false;
            }
        }

        return $success;
    }

    /**
     * สร้าง Flex Message สำหรับการแจ้งเตือนการจอง
     */
    private function createBookingFlexMessage($booking): array
    {
        $bookingUrl = route('bookings.show', $booking->id);
        $totalActivities = $booking->activities ? $booking->activities->count() : 0;
        $totalFoods = $booking->foods ? $booking->foods->count() : 0;
        
        // คำนวณราคารวม
        $totalPrice = $booking->total_price ?? 0;
        
        // สร้างรายการกิจกรรม (แสดงแค่ 2 รายการแรก)
        $activityText = '';
        if ($totalActivities > 0) {
            $activities = $booking->activities->take(2);
            foreach ($activities as $activity) {
                $activityText .= "• " . $activity->name . "\n";
            }
            if ($totalActivities > 2) {
                $activityText .= "และอีก " . ($totalActivities - 2) . " กิจกรรม";
            }
        } else {
            $activityText = "ยังไม่ได้เลือกกิจกรรม";
        }

        // สร้างรายการอาหาร (แสดงแค่ 2 รายการแรก)
        $foodText = '';
        if ($totalFoods > 0) {
            $foods = $booking->foods->take(2);
            foreach ($foods as $food) {
                $quantity = $food->pivot->quantity ?? 0;
                $foodText .= "• " . $food->name . " ({$quantity} ชิ้น)\n";
            }
            if ($totalFoods > 2) {
                $foodText .= "และอีก " . ($totalFoods - 2) . " เมนู";
            }
        } else {
            $foodText = "ยังไม่ได้เลือกอาหาร";
        }

        return [
            "type" => "bubble",
            "size" => "giga",
            "header" => [
                "type" => "box",
                "layout" => "vertical",
                "contents" => [
                    [
                        "type" => "text",
                        "text" => "🎉 การจองสำเร็จ!",
                        "weight" => "bold",
                        "size" => "xl",
                        "color" => "#ffffff"
                    ],
                    [
                        "type" => "text", 
                        "text" => "ทัศนศึกษาคาเฟ่เด็ก",
                        "size" => "sm",
                        "color" => "#ffffff",
                        "margin" => "xs"
                    ]
                ],
                "backgroundColor" => "#27AE60",
                "paddingAll" => "20px"
            ],
            "body" => [
                "type" => "box",
                "layout" => "vertical",
                "contents" => [
                    [
                        "type" => "text",
                        "text" => "📋 รายละเอียดการจอง",
                        "weight" => "bold",
                        "size" => "md",
                        "color" => "#2C3E50",
                        "margin" => "none"
                    ],
                    [
                        "type" => "separator",
                        "margin" => "md"
                    ],
                    [
                        "type" => "box",
                        "layout" => "vertical",
                        "contents" => [
                            [
                                "type" => "box",
                                "layout" => "horizontal",
                                "contents" => [
                                    [
                                        "type" => "text",
                                        "text" => "🏫 โรงเรียน:",
                                        "size" => "sm",
                                        "color" => "#666666",
                                        "flex" => 2
                                    ],
                                    [
                                        "type" => "text",
                                        "text" => substr($booking->school_name, 0, 20) . (strlen($booking->school_name) > 20 ? '...' : ''),
                                        "size" => "sm",
                                        "weight" => "bold",
                                        "flex" => 3,
                                        "wrap" => true
                                    ]
                                ],
                                "margin" => "md"
                            ],
                            [
                                "type" => "box",
                                "layout" => "horizontal",
                                "contents" => [
                                    [
                                        "type" => "text",
                                        "text" => "📅 วันที่:",
                                        "size" => "sm",
                                        "color" => "#666666",
                                        "flex" => 2
                                    ],
                                    [
                                        "type" => "text",
                                        "text" => $booking->booking_date->format('d/m/Y'),
                                        "size" => "sm",
                                        "weight" => "bold",
                                        "flex" => 3
                                    ]
                                ],
                                "margin" => "sm"
                            ],
                            [
                                "type" => "box",
                                "layout" => "horizontal",
                                "contents" => [
                                    [
                                        "type" => "text",
                                        "text" => "⏰ เวลา:",
                                        "size" => "sm",
                                        "color" => "#666666",
                                        "flex" => 2
                                    ],
                                    [
                                        "type" => "text",
                                        "text" => $booking->arrival_time ?? "ไม่ระบุ",
                                        "size" => "sm",
                                        "weight" => "bold",
                                        "flex" => 3
                                    ]
                                ],
                                "margin" => "sm"
                            ],
                            [
                                "type" => "box",
                                "layout" => "horizontal",
                                "contents" => [
                                    [
                                        "type" => "text",
                                        "text" => "👥 จำนวน:",
                                        "size" => "sm",
                                        "color" => "#666666",
                                        "flex" => 2
                                    ],
                                    [
                                        "type" => "text",
                                        "text" => "นร.{$booking->student_count} คร.{$booking->teacher_count} ปค.{$booking->parent_count}",
                                        "size" => "sm",
                                        "weight" => "bold",
                                        "flex" => 3
                                    ]
                                ],
                                "margin" => "sm"
                            ]
                        ]
                    ],
                    [
                        "type" => "separator",
                        "margin" => "lg"
                    ],
                    [
                        "type" => "box",
                        "layout" => "vertical",
                        "contents" => [
                            [
                                "type" => "text",
                                "text" => "🎯 กิจกรรม ({$totalActivities} รายการ)",
                                "size" => "sm",
                                "weight" => "bold",
                                "color" => "#E67E22",
                                "margin" => "md"
                            ],
                            [
                                "type" => "text",
                                "text" => trim($activityText),
                                "size" => "xs",
                                "color" => "#666666",
                                "wrap" => true,
                                "margin" => "xs"
                            ]
                        ]
                    ],
                    [
                        "type" => "box",
                        "layout" => "vertical",
                        "contents" => [
                            [
                                "type" => "text",
                                "text" => "🍽️ อาหาร ({$totalFoods} เมนู)",
                                "size" => "sm",
                                "weight" => "bold",
                                "color" => "#E67E22",
                                "margin" => "md"
                            ],
                            [
                                "type" => "text",
                                "text" => trim($foodText),
                                "size" => "xs",
                                "color" => "#666666",
                                "wrap" => true,
                                "margin" => "xs"
                            ]
                        ]
                    ]
                ]
            ],
            "footer" => [
                "type" => "box",
                "layout" => "vertical",
                "contents" => [
                    [
                        "type" => "box",
                        "layout" => "horizontal",
                        "contents" => [
                            [
                                "type" => "text",
                                "text" => "💰 ราคารวม:",
                                "size" => "sm",
                                "weight" => "bold",
                                "color" => "#2C3E50",
                                "flex" => 2
                            ],
                            [
                                "type" => "text",
                                "text" => number_format($totalPrice, 2) . " บาท",
                                "size" => "lg",
                                "weight" => "bold",
                                "color" => "#E74C3C",
                                "flex" => 3
                            ]
                        ],
                        "margin" => "md"
                    ],
                    [
                        "type" => "separator",
                        "margin" => "md"
                    ],
                    [
                        "type" => "button",
                        "action" => [
                            "type" => "uri",
                            "label" => "✏️ แก้ไขการจอง",
                            "uri" => $bookingUrl
                        ],
                        "style" => "primary",
                        "color" => "#3498DB",
                        "margin" => "sm"
                    ],
                    [
                        "type" => "text",
                        "text" => "📞 ติดต่อสอบถาม: 02-xxx-xxxx",
                        "size" => "xs",
                        "color" => "#95A5A6",
                        "align" => "center",
                        "margin" => "md"
                    ]
                ]
            ]
        ];
    }
}
