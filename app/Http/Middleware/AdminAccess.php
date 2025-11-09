<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is admin guard (traditional admin login)
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }
        
        // Check if user is regular user with admin role (Google OAuth admin)
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }
        
        // If neither, redirect to admin login
        return redirect()->route('admin.login');
    }
}
