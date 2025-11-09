<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class LineWebhookController extends Controller
{
    /**
     * Handle LINE webhook events
     */
    public function webhook(Request $request)
    {
        try {
            // Log the incoming webhook for debugging
            Log::info('LINE Webhook received:', [
                'headers' => $request->headers->all(),
                'body' => $request->getContent(),
                'ip' => $request->ip()
            ]);

            // Get the request body
            $body = $request->getContent();
            $data = json_decode($body, true);

            // Validate LINE signature (optional but recommended)
            if (!$this->validateSignature($request)) {
                Log::warning('LINE Webhook: Invalid signature');
                return response('Unauthorized', 401);
            }

            // Process webhook events
            if (isset($data['events'])) {
                foreach ($data['events'] as $event) {
                    $this->handleEvent($event);
                }
            }

            // Always return 200 OK to LINE Platform
            return response('OK', 200);

        } catch (\Exception $e) {
            Log::error('LINE Webhook error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Still return 200 to prevent LINE from retrying
            return response('OK', 200);
        }
    }

    /**
     * Validate LINE webhook signature
     */
    private function validateSignature(Request $request): bool
    {
        $channelSecret = config('services.line.channel_secret');
        
        if (!$channelSecret) {
            Log::warning('LINE Channel Secret not configured');
            return true; // Skip validation if not configured
        }

        $signature = $request->header('X-Line-Signature');
        if (!$signature) {
            return false;
        }

        $body = $request->getContent();
        $hash = base64_encode(hash_hmac('sha256', $body, $channelSecret, true));

        return hash_equals($signature, $hash);
    }

    /**
     * Handle individual webhook events
     */
    private function handleEvent(array $event)
    {
        Log::info('Processing LINE event:', $event);

        switch ($event['type']) {
            case 'message':
                $this->handleMessage($event);
                break;
                
            case 'follow':
                $this->handleFollow($event);
                break;
                
            case 'unfollow':
                $this->handleUnfollow($event);
                break;
                
            case 'postback':
                $this->handlePostback($event);
                break;
                
            default:
                Log::info('Unhandled LINE event type: ' . $event['type']);
                break;
        }
    }

    /**
     * Handle message events
     */
    private function handleMessage(array $event)
    {
        $userId = $event['source']['userId'];
        $message = $event['message'];

        Log::info('LINE Message received:', [
            'userId' => $userId,
            'messageType' => $message['type'],
            'text' => $message['text'] ?? null
        ]);

        // Handle text messages
        if ($message['type'] === 'text') {
            $text = $message['text'];
            
            // Simple auto-response
            if (stripos($text, 'สวัสดี') !== false || stripos($text, 'hello') !== false) {
                $this->sendReplyMessage($event['replyToken'], [
                    'type' => 'text',
                    'text' => 'สวัสดีครับ! ยินดีต้อนรับสู่ระบบจองทัศนศึกษา กรุณาเข้าสู่ระบบผ่านเว็บไซต์เพื่อดูข้อมูลการจองของคุณ'
                ]);
            }
        }
    }

    /**
     * Handle follow events (user adds bot as friend)
     */
    private function handleFollow(array $event)
    {
        $userId = $event['source']['userId'];
        
        Log::info('User followed bot:', ['userId' => $userId]);
        
        // Send welcome message
        $this->sendReplyMessage($event['replyToken'], [
            'type' => 'text',
            'text' => "ยินดีต้อนรับ! 🎉\n\nขอบคุณที่เพิ่มเราเป็นเพื่อน\nคุณจะได้รับการแจ้งเตือนเมื่อมีการจองทัศนศึกษาใหม่\n\nสำหรับการจองใหม่ กรุณาเข้าสู่ระบบผ่านเว็บไซต์"
        ]);
    }

    /**
     * Handle unfollow events (user removes bot)
     */
    private function handleUnfollow(array $event)
    {
        $userId = $event['source']['userId'];
        
        Log::info('User unfollowed bot:', ['userId' => $userId]);
        
        // Could update user's LINE connection status in database
        // But we can't send messages to unfollowed users
    }

    /**
     * Handle postback events (button clicks, etc.)
     */
    private function handlePostback(array $event)
    {
        $userId = $event['source']['userId'];
        $postbackData = $event['postback']['data'];
        
        Log::info('LINE Postback received:', [
            'userId' => $userId,
            'data' => $postbackData
        ]);

        // Parse postback data
        parse_str($postbackData, $params);
        
        if (isset($params['action'])) {
            switch ($params['action']) {
                case 'view_booking':
                    $bookingId = $params['booking_id'] ?? null;
                    $this->handleViewBooking($event['replyToken'], $bookingId);
                    break;
                    
                case 'edit_booking':
                    $bookingId = $params['booking_id'] ?? null;
                    $this->handleEditBooking($event['replyToken'], $bookingId);
                    break;
                    
                default:
                    Log::info('Unhandled postback action: ' . $params['action']);
                    break;
            }
        }
    }

    /**
     * Handle view booking postback
     */
    private function handleViewBooking(string $replyToken, ?string $bookingId)
    {
        if (!$bookingId) {
            return;
        }

        $webUrl = config('app.url') . '/bookings/' . $bookingId;
        
        $this->sendReplyMessage($replyToken, [
            'type' => 'text',
            'text' => "คุณสามารถดูรายละเอียดการจองได้ที่:\n{$webUrl}"
        ]);
    }

    /**
     * Handle edit booking postback
     */
    private function handleEditBooking(string $replyToken, ?string $bookingId)
    {
        if (!$bookingId) {
            return;
        }

        $editUrl = config('app.url') . '/bookings/' . $bookingId;
        
        $this->sendReplyMessage($replyToken, [
            'type' => 'text',
            'text' => "คุณสามารถแก้ไขการจองได้ที่:\n{$editUrl}"
        ]);
    }

    /**
     * Send reply message via LINE API
     */
    private function sendReplyMessage(string $replyToken, array $message)
    {
        try {
            $accessToken = config('services.line.channel_access_token');
            
            if (!$accessToken) {
                Log::error('LINE Channel Access Token not configured');
                return;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json'
            ])->post('https://api.line.me/v2/bot/message/reply', [
                'replyToken' => $replyToken,
                'messages' => [$message]
            ]);

            if ($response->successful()) {
                Log::info('LINE Reply message sent successfully');
            } else {
                Log::error('Failed to send LINE reply message:', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error sending LINE reply message:', [
                'message' => $e->getMessage()
            ]);
        }
    }
}
