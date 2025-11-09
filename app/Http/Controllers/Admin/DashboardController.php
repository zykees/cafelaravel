<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // สถิติทั่วไป
        $stats = [
            'total_bookings' => Booking::count(),
            'total_users' => User::count(),
            'total_activities' => Activity::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count()
        ];

        // กราฟแสดงการจองรายเดือน
        $monthlyBookings = Booking::selectRaw('MONTH(booking_date) as month, COUNT(*) as count')
            ->whereYear('booking_date', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // แปลงเป็น array 12 เดือน
        $chartData = array_replace(
            array_fill(1, 12, 0),
            $monthlyBookings
        );

        // การจองล่าสุด
        $recentBookings = Booking::with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // กิจกรรมยอดนิยม
        $popularActivities = Activity::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'chartData',
            'recentBookings',
            'popularActivities'
        ));
    }
}