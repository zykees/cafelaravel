<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LineAccount;
use App\Models\User;
use App\Services\LineMessagingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LineController extends Controller
{
    protected $lineService;
    protected $channelId;
    protected $channelSecret;
    protected $redirectUrl;

    public function __construct(LineMessagingService $lineService)
    {
        $this->lineService = $lineService;
        $this->channelId = config('line.login_channel_id');
        $this->channelSecret = config('line.login_channel_secret');
        $this->redirectUrl = config('line.login_callback_url');
    }

    public function connect()
    {
        $user = Auth::user();
        
        // Check if user already has LINE connection
        if ($user->line_user_id) {
            return redirect()->route('profile.show')
                ->with('error', 'บัญชีของคุณเชื่อมต่อกับ LINE อยู่แล้ว');
        }

        // สร้าง state และเก็บใน session แบบ flash
        $state = Str::random(40);
        session()->flash('line_state', $state);
        
        // Debug: แสดงค่า state ที่สร้าง
        Log::debug('LINE Connect State:', [
            'state' => $state,
            'session_state' => session('line_state'),
            'user_id' => $user->id
        ]);

        $queryParams = http_build_query([
            'response_type' => 'code',
            'client_id' => $this->channelId,
            'redirect_uri' => $this->redirectUrl,
            'state' => $state,
            'scope' => 'profile openid',
            'bot_prompt' => 'aggressive'
        ]);

        return redirect('https://access.line.me/oauth2/v2.1/authorize?' . $queryParams);
    }

    public function callback(Request $request)
    {
        // Debug: แสดงค่า state ที่ได้รับและที่เก็บใน session
        Log::debug('LINE State Check:', [
            'request_state' => $request->state,
            'session_state' => session('line_state'),
            'session_all' => session()->all()
        ]);

        if ($request->state !== session('line_state')) {
            return redirect()->route('profile.show')
                ->with('error', 'การยืนยันตัวตนไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง');
        }

        try {
            // Debug: แสดงค่าที่จะส่งไป
            $params = [
                'grant_type' => 'authorization_code',
                'code' => $request->code,
                'redirect_uri' => $this->redirectUrl,
                'client_id' => $this->channelId,
                'client_secret' => $this->channelSecret,
            ];
            Log::debug('LINE Login Parameters:', $params);

            // ขอ access token
            $response = Http::asForm()->post('https://api.line.me/oauth2/v2.1/token', $params);

            // Debug: แสดงค่าที่ได้รับกลับมา
            Log::debug('LINE Login Response:', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            if (!$response->successful()) {
                throw new \Exception('ไม่สามารถรับ access token ได้: ' . $response->body());
            }

            $tokenData = $response->json();
            
            // ขอข้อมูลโปรไฟล์ผู้ใช้ LINE
            $profileResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $tokenData['access_token']
            ])->get('https://api.line.me/v2/profile');

            if (!$profileResponse->successful()) {
                throw new \Exception('ไม่สามารถดึงข้อมูลโปรไฟล์ LINE ได้');
            }

            $profile = $profileResponse->json();
            
            // Check if profile data is valid
            if (!isset($profile['userId']) || !isset($profile['displayName'])) {
                throw new \Exception('ข้อมูลโปรไฟล์ LINE ไม่ครบถ้วน');
            }

            // อัพเดทข้อมูลผู้ใช้
            $user = Auth::user();
            
            // Check if this LINE account is already connected to another user
            $existingUser = User::where('line_user_id', $profile['userId'])
                ->where('id', '!=', $user->id)
                ->first();
                
            if ($existingUser) {
                throw new \Exception('บัญชี LINE นี้ถูกเชื่อมต่อกับผู้ใช้อื่นแล้ว');
            }
            
            $user->update([
                'line_user_id' => $profile['userId'],
                'line_display_name' => $profile['displayName'],
                'line_picture_url' => $profile['pictureUrl'] ?? null,
            ]);

            // Also update/create LineAccount table record for comprehensive tracking
            LineAccount::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'line_user_id' => $profile['userId'],
                    'access_token' => $tokenData['access_token'],
                    'refresh_token' => $tokenData['refresh_token'] ?? null,
                    'token_expires_at' => isset($tokenData['expires_in']) 
                        ? now()->addSeconds($tokenData['expires_in']) 
                        : null
                ]
            );

            Log::info('LINE account connected successfully', [
                'user_id' => $user->id,
                'line_user_id' => $profile['userId'],
                'line_display_name' => $profile['displayName']
            ]);

            // ส่งข้อความต้อนรับ
            $this->lineService->sendMessage($user, 
                "สวัสดีคุณ {$profile['displayName']} 👋\n\nเชื่อมต่อบัญชีสำเร็จแล้ว! คุณจะได้รับการแจ้งเตือนเกี่ยวกับการจองผ่านทาง LINE"
            );

            return redirect()->route('profile.show')
                ->with('success', 'เชื่อมต่อบัญชี LINE สำเร็จ');

        } catch (\Exception $e) {
            Log::error('LINE Login Error: ' . $e->getMessage());
            return redirect()->route('profile.show')
                ->with('error', 'เกิดข้อผิดพลาดในการเชื่อมต่อบัญชี LINE: ' . $e->getMessage());
        }
    }

    public function disconnect()
    {
        $user = Auth::user();
        
        // Check if user has LINE connection
        if (!$user->line_user_id) {
            return redirect()->route('profile.show')
                ->with('error', 'ไม่พบการเชื่อมต่อบัญชี LINE');
        }

        try {
            // Send goodbye message before disconnecting
            $this->lineService->sendMessage($user, 
                "บัญชีของคุณถูกยกเลิกการเชื่อมต่อกับเว็บไซต์ Children's Cafe แล้ว\n\nคุณจะไม่ได้รับการแจ้งเตือนผ่าน LINE อีกต่อไป\n\nขอบคุณที่ใช้บริการของเรา 🙏"
            );

            // Remove LINE data from user account
            $user->update([
                'line_user_id' => null,
                'line_display_name' => null,
                'line_picture_url' => null
            ]);

            // Also remove from LineAccount table if exists
            if ($user->lineAccount) {
                $user->lineAccount->delete();
            }

            Log::info('LINE account disconnected successfully', [
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);

            return redirect()->route('profile.show')
                ->with('success', 'ยกเลิกการเชื่อมต่อบัญชี LINE สำเร็จแล้ว');

        } catch (\Exception $e) {
            Log::error('LINE Disconnect Error: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'error' => $e->getTraceAsString()
            ]);

            // Even if sending message fails, still disconnect the account
            $user->update([
                'line_user_id' => null,
                'line_display_name' => null,
                'line_picture_url' => null
            ]);

            if ($user->lineAccount) {
                $user->lineAccount->delete();
            }

            return redirect()->route('profile.show')
                ->with('success', 'ยกเลิกการเชื่อมต่อบัญชี LINE สำเร็จแล้ว (ไม่สามารถส่งข้อความแจ้งเตือนได้)');
        }
    }

}
