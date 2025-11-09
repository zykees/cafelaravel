<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // ดึงข้อมูลเฉพาะที่ยืนยันแล้วเท่านั้น
        $bookings = Booking::with(['bookingActivities', 'foods'])
            ->whereIn('status', ['confirmed', 'completed']);

        if ($this->startDate) {
            $bookings->whereDate('booking_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $bookings->whereDate('booking_date', '<=', $this->endDate);
        }

        $bookingsData = $bookings->get();

        // กลุ่มตามวันที่และคำนวณ
        $grouped = $bookingsData->groupBy(function($booking) {
            return $booking->booking_date->format('Y-m-d');
        });

        return $grouped->map(function($dayBookings, $date) {
            $totalRevenue = $dayBookings->sum('total_amount');
            $bookingCount = $dayBookings->count();
            
            return (object)[
                'date' => $date,
                'booking_count' => $bookingCount,
                'total_revenue' => $totalRevenue,
                'avg_revenue' => $bookingCount > 0 ? $totalRevenue / $bookingCount : 0,
                'total_students' => $dayBookings->sum('student_count'),
                'total_teachers' => $dayBookings->sum('teacher_count'),
                'total_parents' => $dayBookings->sum('parent_count')
            ];
        })->values()->sortByDesc('date');
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'วันที่',
            'จำนวนการจอง',
            'รายได้รวม (บาท)',
            'รายได้เฉลี่ย (บาท)',
            'จำนวนนักเรียน',
            'จำนวนครู',
            'จำนวนผู้ปกครอง',
            'จำนวนผู้เข้าร่วมรวม'
        ];
    }

    /**
     * @var object $row
     */
    public function map($row): array
    {
        return [
            Carbon::parse($row->date)->format('d/m/Y'),
            number_format($row->booking_count),
            number_format($row->total_revenue, 2),
            number_format($row->avg_revenue, 2),
            number_format($row->total_students ?: 0),
            number_format($row->total_teachers ?: 0),
            number_format($row->total_parents ?: 0),
            number_format(($row->total_students ?: 0) + ($row->total_teachers ?: 0) + ($row->total_parents ?: 0))
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
        ];
    }
}
