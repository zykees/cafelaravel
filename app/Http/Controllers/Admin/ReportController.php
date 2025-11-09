<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Activity;
use App\Exports\BookingsReportExport;
use App\Exports\RevenueReportExport;
use App\Exports\ActivityReportExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * แสดงหน้ารายงาน
     */
    public function index()
    {
        // ข้อมูลสำหรับ Dashboard
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        
        // การจองวันนี้ - นับทั้งหมด (รอยืนยัน + ยืนยันแล้ว)
        $todayBookings = Booking::whereDate('booking_date', $today)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->get();
        
        // รายได้วันนี้ - นับเฉพาะที่ยืนยันแล้ว
        $todayConfirmedBookings = Booking::whereDate('booking_date', $today)
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();
        
        // การจองเดือนนี้ - นับทั้งหมด
        $monthBookings = Booking::whereDate('booking_date', '>=', $thisMonth)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->get();
        
        // รายได้เดือนนี้ - นับเฉพาะที่ยืนยันแล้ว
        $monthConfirmedBookings = Booking::whereDate('booking_date', '>=', $thisMonth)
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();
        
        $stats = [
            'today_bookings' => $todayBookings->count(),
            'today_revenue' => $todayConfirmedBookings->sum('total_amount'), // เฉพาะที่ยืนยันแล้ว
            'month_bookings' => $monthBookings->count(),
            'month_revenue' => $monthConfirmedBookings->sum('total_amount'), // เฉพาะที่ยืนยันแล้ว
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
        ];

        // กิจกรรมยอดนิยม - ปิด strict mode ชั่วคราว
        DB::statement("SET sql_mode = ''");
        
        $popularActivities = Activity::select('activities.*', DB::raw('COUNT(booking_activities.id) as booking_count'))
            ->leftJoin('booking_activities', 'activities.id', '=', 'booking_activities.activity_id')
            ->leftJoin('bookings', 'booking_activities.booking_id', '=', 'bookings.id')
            ->where(function($query) {
                $query->whereIn('bookings.status', ['confirmed', 'completed'])
                      ->orWhereNull('bookings.status');
            })
            ->groupBy('activities.id')
            ->orderBy('booking_count', 'desc')
            ->limit(5)
            ->get();
            
        // เปิด strict mode กลับ
        DB::statement("SET sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO'");

        // ข้อมูลการจองรายเดือน (6 เดือนล่าสุด) - เฉพาะที่ยืนยันแล้ว
        $monthlyBookings = Booking::with(['bookingActivities', 'foods'])
            ->where('booking_date', '>=', Carbon::now()->subMonths(6))
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();

        $monthlyData = $monthlyBookings->groupBy(function($booking) {
            return $booking->booking_date->format('Y-m');
        })->map(function($bookings) {
            $yearMonth = $bookings->first()->booking_date;
            return (object)[
                'year' => $yearMonth->year,
                'month' => $yearMonth->month,
                'count' => $bookings->count(),
                'revenue' => $bookings->sum('total_amount')
            ];
        })->values();

        return view('admin.reports.index', compact('stats', 'popularActivities', 'monthlyData'));
    }

    /**
     * รายงานการจอง
     */
    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'activities', 'foods', 'province', 'district', 'subDistrict']);

        // Filter by date range
        if ($request->start_date) {
            $query->whereDate('booking_date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('booking_date', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('booking_date', 'desc')->paginate(20);

        return view('admin.reports.bookings', compact('bookings'));
    }

    /**
     * Export รายงานการจอง
     */
    public function exportBookings(Request $request)
    {
        $filename = 'booking-report-' . date('Y-m-d-H-i-s') . '.xlsx';
        
        return Excel::download(
            new BookingsReportExport($request->start_date, $request->end_date, $request->status), 
            $filename
        );
    }

    /**
     * Export รายงานตามประเภท
     */
    public function export(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:booking,revenue,activity',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $reportType = $request->report_type;

        $filename = $reportType . '-report-' . date('Y-m-d-H-i-s') . '.xlsx';

        switch ($reportType) {
            case 'booking':
                return Excel::download(
                    new BookingsReportExport($startDate, $endDate), 
                    $filename
                );

            case 'revenue':
                return Excel::download(
                    new RevenueReportExport($startDate, $endDate), 
                    $filename
                );

            case 'activity':
                return Excel::download(
                    new ActivityReportExport($startDate, $endDate), 
                    $filename
                );

            default:
                return response()->json(['error' => 'Invalid report type'], 400);
        }
    }

    /**
     * รายงานรายวัน - เฉพาะวันนี้และยืนยันแล้ว
     */
    public function daily(Request $request)
    {
        // บังคับให้เป็นวันนี้เท่านั้น
        $date = Carbon::today();
        
        $dailyBookings = Booking::with(['bookingActivities', 'foods'])
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();
        
        $dailyStats = [
            'bookings' => $dailyBookings,
            'total_bookings' => $dailyBookings->count(),
            'total_revenue' => $dailyBookings->sum('total_amount'),
            'total_participants' => $dailyBookings->sum(function($booking) {
                return ($booking->student_count ?: 0) + ($booking->teacher_count ?: 0) + ($booking->parent_count ?: 0);
            })
        ];

        return view('admin.reports.daily', compact('dailyStats', 'date'));
    }

    /**
     * รายงานรายเดือน
     */
    public function monthly(Request $request)
    {
        $month = $request->month ? Carbon::parse($request->month) : Carbon::now();
        
        $monthlyBookings = Booking::with(['bookingActivities', 'foods'])
            ->whereYear('booking_date', $month->year)
            ->whereMonth('booking_date', $month->month)
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();

        $monthlyStats = $monthlyBookings->groupBy(function($booking) {
            return $booking->booking_date->format('Y-m-d');
        })->map(function($dayBookings, $date) {
            return (object)[
                'date' => $date,
                'bookings' => $dayBookings->count(),
                'revenue' => $dayBookings->sum('total_amount'),
                'participants' => $dayBookings->sum(function($booking) {
                    return ($booking->student_count ?: 0) + ($booking->teacher_count ?: 0) + ($booking->parent_count ?: 0);
                })
            ];
        })->values()->sortBy('date');

        return view('admin.reports.monthly', compact('monthlyStats', 'month'));
    }

    /**
     * รายงานรายปี
     */
    public function yearly(Request $request)
    {
        $year = $request->year ?: Carbon::now()->year;
        
        $yearlyBookings = Booking::with(['bookingActivities', 'foods'])
            ->whereYear('booking_date', $year)
            ->whereIn('status', ['confirmed', 'completed'])
            ->get();

        $yearlyStats = $yearlyBookings->groupBy(function($booking) {
            return $booking->booking_date->month;
        })->map(function($monthBookings, $month) {
            return (object)[
                'month' => $month,
                'bookings' => $monthBookings->count(),
                'revenue' => $monthBookings->sum('total_amount'),
                'participants' => $monthBookings->sum(function($booking) {
                    return ($booking->student_count ?: 0) + ($booking->teacher_count ?: 0) + ($booking->parent_count ?: 0);
                })
            ];
        })->values()->sortBy('month');

        return view('admin.reports.yearly', compact('yearlyStats', 'year'));
    }
}
