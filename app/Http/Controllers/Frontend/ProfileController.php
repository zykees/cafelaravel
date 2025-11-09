<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ProfileUpdateRequest;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $bookingsCount = $user->bookings()->count();
        $totalSpent = $user->bookings()->sum('total_price');
        $latestBookings = $user->bookings()
            ->with('activities')
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.profile.show', compact(
            'user',
            'bookingsCount',
            'totalSpent',
            'latestBookings'
        ));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('frontend.profile.edit', compact('user'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();

        $data = $request->validated();

        // Debug: ดูข้อมูลที่ส่งมา
        \Log::info('Profile Update Data:', $data);
        \Log::info('User Before Update:', $user->toArray());

        // จัดการรูปโปรไฟล์
        if ($request->hasFile('avatar')) {
            // ลบรูปเก่าถ้ามี (เฉพาะรูปที่อัปโหลดเอง ไม่ใช่ Google Avatar)
            if ($user->avatar && 
                !str_contains($user->avatar, 'googleusercontent.com') && 
                !str_contains($user->avatar, 'ui-avatars.com') &&
                Storage::exists(str_replace('/storage/', '', $user->avatar))) {
                Storage::delete(str_replace('/storage/', '', $user->avatar));
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = Storage::url($path);
        }

        // อัปเดตเฉพาะฟิลด์ที่ส่งมา
        $user->update($data);

        \Log::info('User After Update:', $user->fresh()->toArray());

        return redirect()->route('profile.show')
            ->with('success', 'อัพเดทข้อมูลส่วนตัวเรียบร้อยแล้ว');
    }

    public function bookingHistory()
    {
        $bookings = Auth::user()->bookings()
            ->with(['activities'])
            ->latest()
            ->paginate(10);

        // คำนวณสถิติการจอง
        $statistics = [
            'total_bookings' => Auth::user()->bookings()->count(),
            'total_spent' => Auth::user()->bookings()->sum('total_price'),
            'pending_bookings' => Auth::user()->bookings()->where('status', 'pending')->count(),
            'confirmed_bookings' => Auth::user()->bookings()->where('status', 'confirmed')->count(),
            'cancelled_bookings' => Auth::user()->bookings()->where('status', 'cancelled')->count(),
        ];

        return view('frontend.profile.booking-history', compact('bookings', 'statistics'));
    }
}
