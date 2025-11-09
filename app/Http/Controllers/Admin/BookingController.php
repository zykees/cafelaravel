<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookingRequest;
use App\Models\Booking;
use App\Models\Activity;
use App\Services\LineService;
use App\Services\LineMessagingService;
use App\Services\QuotationService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    protected $lineService;
    protected $lineMessagingService;
    protected $quotationService;

    public function __construct(LineService $lineService, LineMessagingService $lineMessagingService, QuotationService $quotationService)
    {
        $this->lineService = $lineService;
        $this->lineMessagingService = $lineMessagingService;
        $this->quotationService = $quotationService;
    }

    public function index()
    {
        // ดึงข้อมูลสำหรับตาราง (มี pagination)
        $bookings = Booking::with(['user', 'activities'])
            ->orderBy('booking_date', 'desc')
            ->paginate(10);

        // ดึงข้อมูลทั้งหมดสำหรับปฏิทิน (ไม่มี pagination)
        $allBookings = Booking::with(['user', 'activities'])
            ->orderBy('booking_date', 'asc')
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'title' => $booking->school_name . ' (' . $booking->student_count . ' คน)',
                    'start' => $booking->booking_date->format('Y-m-d'),
                    'end' => $booking->booking_date->format('Y-m-d'),
                    'status' => $booking->status,
                    'url' => route('admin.bookings.show', $booking->id),
                    'allDay' => true,
                    'display' => 'block'
                ];
            });

        // ดึงข้อมูลสถิติสำหรับ Cards
        $stats = [
            'total' => Booking::count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count()
        ];

        return view('admin.bookings.index', compact('bookings', 'allBookings', 'stats'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'activities', 'foods']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function stats()
    {
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        // Get bookings by month for the current year
        $monthlyBookings = Booking::selectRaw('MONTH(booking_date) as month, COUNT(*) as count')
            ->whereYear('booking_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Fill in missing months with zero
        $chartData = array_replace(
            array_fill(1, 12, 0),
            $monthlyBookings
        );

        return response()->json([
            'stats' => [
                'total' => $totalBookings,
                'pending' => $pendingBookings,
                'confirmed' => $confirmedBookings,
                'cancelled' => $cancelledBookings,
            ],
            'chartData' => array_values($chartData)
        ]);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        $oldStatus = $booking->status;
        $newStatus = $request->status;
        
        // อัปเดตสถานะ
        $booking->update([
            'status' => $newStatus
        ]);

        // ส่งการแจ้งเตือนผ่าน LINE Flex Message
        try {
            if ($booking->user && $booking->user->line_user_id) {
                $success = $this->lineMessagingService->sendStatusUpdateNotification(
                    $booking->user, 
                    $booking, 
                    $oldStatus, 
                    $newStatus
                );
                
                if ($success) {
                    \Log::info('Status update notification sent successfully', [
                        'booking_id' => $booking->id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ]);
                }
            }
        } catch (\Exception $e) {
            // ไม่ให้ error ในการส่ง LINE message กระทบกับการอัปเดตสถานะ
            \Log::error('Failed to send LINE status update notification', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }

        // แสดงข้อความสำเร็จตามสถานะที่อัปเดต
        $successMessage = match($newStatus) {
            'confirmed' => 'ยืนยันการจองเรียบร้อยแล้ว และส่งการแจ้งเตือนไปยัง LINE ของลูกค้าแล้ว',
            'cancelled' => 'ยกเลิกการจองเรียบร้อยแล้ว และส่งการแจ้งเตือนไปยัง LINE ของลูกค้าแล้ว',
            default => 'อัพเดทสถานะการจองเรียบร้อยแล้ว และส่งการแจ้งเตือนไปยัง LINE ของลูกค้าแล้ว'
        };

        return redirect()->back()->with('success', $successMessage);
    }

    public function calendar()
    {
        $bookings = Booking::with(['user'])
            ->get()
            ->map(function($booking) {
                return [
                    'id' => $booking->id,
                    'title' => $booking->school_name,
                    'start' => $booking->booking_date,
                    'url' => route('admin.bookings.show', $booking),
                    'backgroundColor' => match($booking->status) {
                        'confirmed' => '#28a745',
                        'cancelled' => '#dc3545',
                        default => '#ffc107'
                    }
                ];
            });

        return view('admin.bookings.calendar', compact('bookings'));
    }

    public function showQuotation(Booking $booking)
    {
        $booking->load(['activities', 'user']);
        return view('admin.bookings.quotation', compact('booking'));
    }

    public function downloadQuotation(Booking $booking)
{
    $adminName = auth()->user()->name ?? 'ผู้จัดการ';

    $pdf = PDF::loadView('admin.bookings.quotation-pdf', [
        'booking' => $booking->load(['activities', 'foods']),
        'adminName' => $adminName
    ]);

    return $pdf->download('quotation-' . $booking->id . '.pdf');
}

    public function getStats()
    {
        $stats = [
            'total' => Booking::count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'today' => Booking::whereDate('booking_date', today())->count(),
            'this_month' => Booking::whereMonth('booking_date', now()->month)
                                  ->whereYear('booking_date', now()->year)
                                  ->count()
        ];

        return response()->json($stats);
    }

    public function updateEntryFee(Request $request, Booking $booking)
    {
        $request->validate([
            'type' => 'required|in:student,teacher,parent',
            'price' => 'required|numeric|min:0'
        ]);

        $column = $request->type . '_entry_fee';
        $booking->update([$column => $request->price]);

        // คำนวณราคารวมใหม่
        $totalPrice = 
            ($booking->student_count * $booking->student_entry_fee) +
            ($booking->teacher_count * $booking->teacher_entry_fee) +
            ($booking->parent_count * $booking->parent_entry_fee);

        // เพิ่มค่ากิจกรรม
        foreach ($booking->activities as $activity) {
            $totalPrice += $activity->pivot->price * $activity->pivot->participant_count;
        }

        // เพิ่มค่าอาหาร
        foreach ($booking->foods as $food) {
            $totalPrice += $food->pivot->price * $food->pivot->quantity;
        }

        // อัพเดทราคารวม
        $booking->update(['total_price' => $totalPrice]);

        return response()->json([
            'success' => true,
            'total_price' => $totalPrice
        ]);
    }

    public function updateCompanyInfo(Request $request, Booking $booking)
    {
        $request->validate([
            'field' => 'required|in:address,phone,email',
            'value' => 'required|string|max:255'
        ]);

        $column = 'company_' . $request->field;
        $booking->update([$column => $request->value]);

        return response()->json([
            'success' => true,
            'message' => 'ข้อมูลบริษัทถูกอัพเดทแล้ว'
        ]);
    }
}