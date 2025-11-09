<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ReportsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start_date;
    protected $end_date;
    protected $type;

    public function __construct($type, $start_date = null, $end_date = null)
    {
        $this->type = $type;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function collection()
    {
        switch ($this->type) {
            case 'daily':
                return $this->getDailyReport();
            case 'monthly':
                return $this->getMonthlyReport();
            case 'yearly':
                return $this->getYearlyReport();
            default:
                return new Collection();
        }
    }

    public function headings(): array
    {
        return [
            'ช่วงเวลา',
            'จำนวนการจอง',
            'จำนวนนักเรียน',
            'จำนวนครู',
            'จำนวนผู้ปกครอง',
            'รายได้รวม'
        ];
    }

    public function map($row): array
    {
        return [
            $row['period'],
            $row['bookings_count'],
            $row['student_count'],
            $row['teacher_count'],
            $row['parent_count'],
            number_format($row['total_amount'], 2)
        ];
    }

    protected function getDailyReport()
    {
        return Booking::selectRaw('
                DATE(booking_date) as period,
                COUNT(*) as bookings_count,
                SUM(student_count) as student_count,
                SUM(teacher_count) as teacher_count,
                SUM(parent_count) as parent_count,
                SUM(total_price) as total_amount
            ')
            ->whereBetween('booking_date', [$this->start_date, $this->end_date])
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    protected function getMonthlyReport()
    {
        return Booking::selectRaw('
                DATE_FORMAT(booking_date, "%Y-%m") as period,
                COUNT(*) as bookings_count,
                SUM(student_count) as student_count,
                SUM(teacher_count) as teacher_count,
                SUM(parent_count) as parent_count,
                SUM(total_price) as total_amount
            ')
            ->whereBetween('booking_date', [$this->start_date, $this->end_date])
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    protected function getYearlyReport()
    {
        return Booking::selectRaw('
                YEAR(booking_date) as period,
                COUNT(*) as bookings_count,
                SUM(student_count) as student_count,
                SUM(teacher_count) as teacher_count,
                SUM(parent_count) as parent_count,
                SUM(total_price) as total_amount
            ')
            ->whereBetween('booking_date', [$this->start_date, $this->end_date])
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }
}