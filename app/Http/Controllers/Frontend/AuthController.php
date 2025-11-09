<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Exception;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Debug information
            \Log::info('Google User Data:', [
                'id' => $googleUser->getId(),
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName()
            ]);
            
            $existingUser = User::where('google_id', $googleUser->getId())->first();

            if ($existingUser) {
                $this->loginUserWithRemember($existingUser, $googleUser);
                return redirect()->route('home')->with('welcome_back', true);
            } else {
                // Check if email already exists
                $userWithEmail = User::where('email', $googleUser->getEmail())->first();
                if ($userWithEmail) {
                    // Update existing user with Google ID and refresh token
                    $userWithEmail->update([
                        'google_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                        'google_refresh_token' => $googleUser->refreshToken,
                        'google_token' => $googleUser->token
                    ]);
                    $this->loginUserWithRemember($userWithEmail, $googleUser);
                    return redirect()->route('home')->with('account_linked', true);
                }

                // Create new user
                $role = 'user'; // Default role
                
                // Check if email should have admin role
                $adminEmails = [
                    'admin@childrenscafe.com',
                    'manager@childrenscafe.com'
                ];
                
                if (in_array($googleUser->getEmail(), $adminEmails)) {
                    $role = 'admin';
                }
                
                $newUser = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'google_token' => $googleUser->token ?? null,
                    'google_refresh_token' => $googleUser->refreshToken ?? null,
                    'token_expires_at' => now()->addDays(30),
                    'role' => $role
                ]);

                $this->loginUserWithRemember($newUser, $googleUser);
                return redirect()->route('home')->with('welcome', true);
            }
        } catch (Exception $e) {
            \Log::error('Google Login Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('login')
                ->with('error', 'เกิดข้อผิดพลาดในการเข้าสู่ระบบด้วย Google: ' . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    protected function loginUserWithRemember(User $user, $googleUser)
    {
        // Update user's Google tokens
        $user->update([
            'google_token' => $googleUser->token ?? null,
            'google_refresh_token' => $googleUser->refreshToken ?? null,
            'token_expires_at' => now()->addDays(30) // token จะหมดอายุใน 30 วัน
        ]);

        // Login with remember me
        Auth::login($user, true);
    }
}
