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

class BookingsReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Booking::with(['user', 'activities', 'foods', 'bookingActivities']);

        if ($this->startDate) {
            $query->whereDate('booking_date', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('booking_date', '<=', $this->endDate);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        } else {
            // ถ้าไม่ระบุสถานะ ให้ดึงเฉพาะการจองที่สำเร็จ (ยืนยันแล้วและเสร็จสิ้น)
            $query->whereIn('status', ['confirmed', 'completed']);
        }

        return $query->orderBy('booking_date', 'desc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'รหัสการจอง',
            'ชื่อโรงเรียน',
            'ผู้ประสานงาน',
            'เบอร์โทร',
            'LINE ID',
            'จังหวัด',
            'อำเภอ/เขต',
            'ตำบล/แขวง',
            'วันที่จอง',
            'เวลาที่มาถึง',
            'จำนวนนักเรียน',
            'ระดับชั้น',
            'จำนวนครู',
            'จำนวนผู้ปกครอง',
            'กิจกรรม',
            'อาหาร',
            'ราคารวม',
            'สถานะ',
            'หมายเหตุ',
            'วันที่สร้าง'
        ];
    }

    /**
     * @var Booking $booking
     */
    public function map($booking): array
    {
        return [
            'BK' . str_pad($booking->id, 6, '0', STR_PAD_LEFT),
            $booking->school_name,
            $booking->coordinator_name,
            $booking->phone,
            $booking->line_id,
            $booking->province ?: '-',
            $booking->district ?: '-',
            $booking->sub_district ?: '-',
            Carbon::parse($booking->booking_date)->format('d/m/Y'),
            $booking->arrival_time ?: '-',
            $booking->student_count ?: 0,
            $booking->grade_level ?: '-',
            $booking->teacher_count ?: 0,
            $booking->parent_count ?: 0,
            $booking->activities->pluck('name')->implode(', ') ?: '-',
            $booking->foods->pluck('name')->implode(', ') ?: '-',
            number_format($booking->total_amount, 2),
            $this->getStatusText($booking->status),
            $booking->notes ?: '-',
            $booking->created_at->format('d/m/Y H:i')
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

    /**
     * Get status text in Thai
     */
    private function getStatusText($status)
    {
        switch ($status) {
            case 'pending':
                return 'รอดำเนินการ';
            case 'confirmed':
                return 'ยืนยันแล้ว';
            case 'completed':
                return 'เสร็จสิ้น';
            case 'cancelled':
                return 'ยกเลิก';
            default:
                return $status;
        }
    }
}
