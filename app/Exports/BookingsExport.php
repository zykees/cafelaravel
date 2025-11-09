<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookingsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start_date;
    protected $end_date;

    public function __construct($start_date = null, $end_date = null)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function collection()
    {
        $query = Booking::with(['user', 'activities']);

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('booking_date', [$this->start_date, $this->end_date]);
        }

        return $query->orderBy('booking_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'รหัสการจอง',
            'โรงเรียน',
            'ที่อยู่',
            'ผู้ประสานงาน',
            'เบอร์โทร',
            'วันที่จอง',
            'เวลามาถึง',
            'จำนวนนักเรียน',
            'จำนวนครู',
            'จำนวนผู้ปกครอง',
            'กิจกรรมที่เลือก',
            'ราคารวม',
            'สถานะ',
            'วันที่สร้างรายการ'
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->id,
            $booking->school_name,
            "{$booking->sub_district} {$booking->district} {$booking->province}",
            $booking->coordinator_name,
            $booking->phone,
            $booking->booking_date->format('d/m/Y'),
            $booking->arrival_time,
            $booking->student_count,
            $booking->teacher_count,
            $booking->parent_count,
            $booking->activities->pluck('name')->implode(', '),
            number_format($booking->total_price, 2),
            $booking->status_text,
            $booking->created_at->format('d/m/Y H:i:s')
        ];
    }
}