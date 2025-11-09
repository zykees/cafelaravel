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
        $this->channelAccessToken = config('services.line.channel_access_token');
        $this->channelSecret = config('services.line.channel_secret');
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
            $flexMessage = $this->createBookingFlexMessage($booking, 'created');
            
            // ตรวจสอบและแก้ไข UTF-8 encoding
            $this->validateAndFixUtf8($flexMessage);
            
            return $this->sendFlexMessage($user->line_user_id, $flexMessage);
        } catch (Exception $e) {
            Log::error('Exception while sending booking notification: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * ส่ง Flex Message สำหรับการแจ้งเตือนการแก้ไขการจอง
     */
    public function sendBookingUpdateNotification($user, $booking): bool
    {
        if (!$this->channelAccessToken || !$user->line_user_id) {
            Log::warning('Cannot send booking update notification: LINE not configured or user has no LINE ID', [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'has_token' => !empty($this->channelAccessToken),
                'has_line_id' => !empty($user->line_user_id)
            ]);
            return false;
        }

        try {
            $flexMessage = $this->createBookingFlexMessage($booking, 'updated');
            
            // ตรวจสอบและแก้ไข UTF-8 encoding
            $this->validateAndFixUtf8($flexMessage);
            
            return $this->sendFlexMessage($user->line_user_id, $flexMessage);
        } catch (Exception $e) {
            Log::error('Exception while sending booking update notification: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'trace' => $e->getTraceAsString()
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
     * ส่ง Flex Message สำหรับการแจ้งเตือนการเปลี่ยนสถานะ
     */
    public function sendStatusUpdateNotification($user, $booking, $oldStatus, $newStatus): bool
    {
        if (!$this->channelAccessToken || !$user->line_user_id) {
            Log::warning('Cannot send status update notification: LINE not configured or user has no LINE ID', [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'has_token' => !empty($this->channelAccessToken),
                'has_line_id' => !empty($user->line_user_id)
            ]);
            return false;
        }

        try {
            $flexMessage = $this->createStatusUpdateFlexMessage($booking, $oldStatus, $newStatus);
            
            // ตรวจสอบและแก้ไข UTF-8 encoding
            $this->validateAndFixUtf8($flexMessage);
            
            return $this->sendFlexMessage($user->line_user_id, $flexMessage);
        } catch (Exception $e) {
            Log::error('Exception while sending status update notification: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'trace' => $e->getTraceAsString()
            ]);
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
    private function createBookingFlexMessage($booking, $type = 'created'): array
    {
        $bookingUrl = route('bookings.show', $booking->id);
        $totalActivities = $booking->activities ? $booking->activities->count() : 0;
        $totalFoods = $booking->foods ? $booking->foods->count() : 0;
        
        // คำนวณราคารวม
        $totalPrice = $booking->total_price ?? 0;
        
        // กำหนดข้อความหัวเรื่องตามประเภท
        $headerText = $type === 'updated' ? '✏️ แก้ไขการจองแล้ว!' : '🎉 การจองสำเร็จ!';
        $headerColor = $type === 'updated' ? '#3498DB' : '#27AE60';
        
        // สร้างรายการกิจกรรม (แสดงแค่ 2 รายการแรก) - ทำความสะอาด text
        $activityText = '';
        if ($totalActivities > 0) {
            $activities = $booking->activities->take(2);
            foreach ($activities as $activity) {
                $activityName = $this->cleanTextForLine($activity->name);
                $activityText .= "• " . $activityName . "\n";
            }
            if ($totalActivities > 2) {
                $activityText .= "และอีก " . ($totalActivities - 2) . " กิจกรรม";
            }
        } else {
            $activityText = "ยังไม่ได้เลือกกิจกรรม";
        }

        // สร้างรายการอาหาร (แสดงแค่ 2 รายการแรก) - ทำความสะอาด text
        $foodText = '';
        if ($totalFoods > 0) {
            $foods = $booking->foods->take(2);
            foreach ($foods as $food) {
                $quantity = $food->pivot->quantity ?? 0;
                $foodName = $this->cleanTextForLine($food->name);
                $foodText .= "• " . $foodName . " ({$quantity} กล่อง)\n";
            }
            if ($totalFoods > 2) {
                $foodText .= "และอีก " . ($totalFoods - 2) . " เมนู";
            }
        } else {
            $foodText = "ยังไม่ได้เลือกอาหาร";
        }

        // ทำความสะอาดข้อมูลที่จะใช้ในข้อความ
        $schoolName = $this->cleanTextForLine($booking->school_name);
        $coordinatorName = $this->cleanTextForLine($booking->coordinator_name);
        $arrivalTime = $this->cleanTextForLine($booking->arrival_time ?? "ไม่ระบุ");
        $gradeLevel = $this->cleanTextForLine($booking->grade_level);
        $notes = $this->cleanTextForLine($booking->notes ?? "ไม่มี");
        
        // กำหนดข้อความสถานะและสี
        $statusInfo = $this->getStatusInfo($booking->status);
        
        return [
            "type" => "bubble",
            "size" => "giga",
            "header" => [
                "type" => "box",
                "layout" => "vertical",
                "contents" => [
                    [
                        "type" => "text",
                        "text" => $headerText,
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
                "backgroundColor" => $headerColor,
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
                                        "text" => substr($schoolName, 0, 70) . (mb_strlen($schoolName) > 70 ? '...' : ''),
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
                                        "text" => "📋 สถานะ:",
                                        "size" => "sm",
                                        "color" => "#666666",
                                        "flex" => 2
                                    ],
                                    [
                                        "type" => "text",
                                        "text" => $statusInfo['text'],
                                        "size" => "sm",
                                        "weight" => "bold",
                                        "color" => $statusInfo['color'],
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
                                        "text" => $arrivalTime,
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

    /**
     * สร้าง Flex Message สำหรับการแจ้งเตือนการเปลี่ยนสถานะ
     */
    private function createStatusUpdateFlexMessage($booking, $oldStatus, $newStatus): array
    {
        $bookingUrl = route('bookings.show', $booking->id);
        
        // ข้อมูลสถานะเก่าและใหม่
        $oldStatusInfo = $this->getStatusInfo($oldStatus);
        $newStatusInfo = $this->getStatusInfo($newStatus);
        
        // ทำความสะอาดข้อมูล
        $schoolName = $this->cleanTextForLine($booking->school_name);
        
        // กำหนดสีหัวข้อตามสถานะใหม่
        $headerColor = match($newStatus) {
            'confirmed' => '#28A745',
            'cancelled' => '#DC3545',
            default => '#FFA500'
        };
        
        // กำหนดข้อความหัวข้อ
        $headerText = match($newStatus) {
            'confirmed' => '🎉 การจองได้รับการยืนยัน!',
            'cancelled' => '😔 การจองถูกยกเลิก',
            default => '📝 อัปเดตสถานะการจอง'
        };

        return [
            "type" => "bubble",
            "size" => "giga",
            "header" => [
                "type" => "box",
                "layout" => "vertical",
                "contents" => [
                    [
                        "type" => "text",
                        "text" => $headerText,
                        "weight" => "bold",
                        "size" => "xl",
                        "color" => "#ffffff"
                    ],
                    [
                        "type" => "text", 
                        "text" => "การจอง #" . $booking->id,
                        "size" => "sm",
                        "color" => "#ffffff",
                        "margin" => "xs"
                    ]
                ],
                "backgroundColor" => $headerColor,
                "paddingAll" => "20px"
            ],
            "body" => [
                "type" => "box",
                "layout" => "vertical",
                "contents" => [
                    [
                        "type" => "text",
                        "text" => "📋 การเปลี่ยนแปลงสถานะ",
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
                                        "text" => substr($schoolName, 0, 70) . (mb_strlen($schoolName) > 70 ? '...' : ''),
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
                            ],
                            [
                                "type" => "separator",
                                "margin" => "md"
                            ],
                            [
                                "type" => "box",
                                "layout" => "horizontal",
                                "contents" => [
                                    [
                                        "type" => "text",
                                        "text" => "สถานะเดิม:",
                                        "size" => "sm",
                                        "color" => "#666666",
                                        "flex" => 2
                                    ],
                                    [
                                        "type" => "text",
                                        "text" => $oldStatusInfo['text'],
                                        "size" => "sm",
                                        "color" => $oldStatusInfo['color'],
                                        "flex" => 3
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
                                        "text" => "สถานะใหม่:",
                                        "size" => "sm",
                                        "color" => "#666666",
                                        "flex" => 2
                                    ],
                                    [
                                        "type" => "text",
                                        "text" => $newStatusInfo['text'],
                                        "size" => "sm",
                                        "weight" => "bold",
                                        "color" => $newStatusInfo['color'],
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
                                "text" => "🎯 กิจกรรม (" . ($booking->activities ? $booking->activities->count() : 0) . " รายการ)",
                                "size" => "sm",
                                "weight" => "bold",
                                "color" => "#E67E22",
                                "margin" => "md"
                            ],
                            [
                                "type" => "text",
                                "text" => $booking->activities && $booking->activities->count() > 0 
                                    ? $booking->activities->take(2)->pluck('name')->implode(', ') . ($booking->activities->count() > 2 ? ' และอีก ' . ($booking->activities->count() - 2) . ' กิจกรรม' : '')
                                    : "ยังไม่ได้เลือกกิจกรรม",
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
                                "text" => "🍽️ อาหาร (" . ($booking->foods ? $booking->foods->count() : 0) . " เมนู)",
                                "size" => "sm",
                                "weight" => "bold",
                                "color" => "#E67E22",
                                "margin" => "md"
                            ],
                            [
                                "type" => "text",
                                "text" => $booking->foods && $booking->foods->count() > 0 
                                    ? $booking->foods->take(2)->pluck('name')->implode(', ') . ($booking->foods->count() > 2 ? ' และอีก ' . ($booking->foods->count() - 2) . ' เมนู' : '')
                                    : "ยังไม่ได้เลือกอาหาร",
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
                                "text" => number_format($booking->total_price ?? 0, 2) . " บาท",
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
                            "label" => "ดูรายละเอียดการจอง",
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

    /**
     * ตรวจสอบและแก้ไข UTF-8 encoding สำหรับ Flex Message
     */
    private function validateAndFixUtf8(&$data)
    {
        if (is_array($data)) {
            foreach ($data as &$value) {
                $this->validateAndFixUtf8($value);
            }
        } elseif (is_string($data)) {
            // แปลงเป็น UTF-8 ที่ถูกต้อง
            if (!mb_check_encoding($data, 'UTF-8')) {
                $data = mb_convert_encoding($data, 'UTF-8', 'auto');
            }
            
            // ลบ characters ที่ไม่สามารถ encode เป็น JSON ได้
            $data = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $data);
            
            // แทนที่ characters พิเศษที่อาจทำให้เกิดปัญหา
            $data = str_replace(["\r\n", "\r", "\n"], " ", $data);
            $data = preg_replace('/\s+/', ' ', $data); // รวม whitespace
            $data = trim($data);
        }
    }

    /**
     * ข้อมูลสถานะการจอง
     */
    private function getStatusInfo($status): array
    {
        return match($status) {
            'pending' => [
                'text' => '⏳ รอดำเนินการ',
                'color' => '#FFA500'
            ],
            'confirmed' => [
                'text' => '✅ ยืนยันแล้ว',
                'color' => '#28A745'
            ],
            'cancelled' => [
                'text' => '❌ ยกเลิกแล้ว',
                'color' => '#DC3545'
            ],
            default => [
                'text' => '❓ ไม่ระบุ',
                'color' => '#6C757D'
            ]
        };
    }

    /**
     * Clean text สำหรับ LINE Message
     */
    private function cleanTextForLine($text): string
    {
        if (!$text) return '';
        
        // แปลงเป็น UTF-8
        if (!mb_check_encoding($text, 'UTF-8')) {
            $text = mb_convert_encoding($text, 'UTF-8', 'auto');
        }
        
        // ลบ control characters
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text);
        
        // แทนที่ line breaks ด้วย space
        $text = str_replace(["\r\n", "\r", "\n"], " ", $text);
        
        // รวม whitespace ที่ซ้ำกัน
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }
}
