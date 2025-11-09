<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LineAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use LINE\Laravel\Facade\LINE;

class LineController extends Controller
{
    public function connect()
    {
        // Generate LINE Login URL with necessary permissions
        $url = LINE::auth()->createUrl(
            ['profile', 'openid', 'email'],
            route('line.callback')
        );

        return redirect($url);
    }

    public function callback(Request $request)
    {
        try {
            // Get access token
            $token = LINE::auth()->token($request);
            
            // Get user profile from LINE
            $profile = LINE::profile($token->access_token);

            // If user is logged in, connect LINE account
            if (Auth::check()) {
                $this->connectLineAccount(Auth::user(), $profile, $token);
                return redirect()->route('profile.index')
                    ->with('success', 'LINE account connected successfully.');
            }

            return redirect()->route('login')
                ->with('error', 'Please login first to connect your LINE account.');

        } catch (\Exception $e) {
            return redirect()->route('profile.index')
                ->with('error', 'Failed to connect LINE account. Please try again.');
        }
    }

    protected function connectLineAccount(User $user, $profile, $token)
    {
        // Update or create LINE account
        LineAccount::updateOrCreate(
            ['user_id' => $user->id],
            [
                'line_user_id' => $profile->userId,
                'access_token' => $token->access_token,
                'refresh_token' => $token->refresh_token,
                'token_expires_at' => now()->addSeconds($token->expires_in)
            ]
        );

        // Update user's LINE ID
        $user->update(['line_user_id' => $profile->userId]);
    }

    public function disconnect()
    {
        $user = Auth::user();
        
        // Remove LINE account connection
        if ($user->lineAccount) {
            $user->lineAccount->delete();
            $user->update(['line_user_id' => null]);
        }

        return redirect()->route('profile.index')
            ->with('success', 'LINE account disconnected successfully.');
    }

    public function sendNotification($userId, $message)
    {
        try {
            $lineAccount = LineAccount::where('user_id', $userId)->first();
            
            if (!$lineAccount) {
                return false;
            }

            // Send message using LINE Messaging API
            LINE::bot()->pushMessage($lineAccount->line_user_id, [
                'type' => 'text',
                'text' => $message
            ]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function sendFlexMessage($userId, array $flexContent)
    {
        try {
            $lineAccount = LineAccount::where('user_id', $userId)->first();
            
            if (!$lineAccount) {
                return false;
            }

            // Send Flex Message
            LINE::bot()->pushMessage($lineAccount->line_user_id, [
                'type' => 'flex',
                'altText' => 'Booking Information',
                'contents' => $flexContent
            ]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}