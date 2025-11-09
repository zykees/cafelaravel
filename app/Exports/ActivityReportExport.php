<?php

namespace App\Exports;

use App\Models\Activity;
use App\Models\BookingActivity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ActivityReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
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
        $query = Activity::select([
            'activities.id',
            'activities.name',
            'activities.price',
            'activities.description',
            DB::raw('COUNT(booking_activities.id) as booking_count'),
            DB::raw('SUM(booking_activities.participant_count) as total_participants'),
            DB::raw('SUM(booking_activities.participant_count * activities.price) as total_revenue')
        ])
        ->leftJoin('booking_activities', 'activities.id', '=', 'booking_activities.activity_id')
        ->leftJoin('bookings', function($join) {
            $join->on('booking_activities.booking_id', '=', 'bookings.id')
                 ->whereIn('bookings.status', ['confirmed', 'completed']);
        });

        if ($this->startDate || $this->endDate) {
            $query->where(function($q) {
                if ($this->startDate) {
                    $q->whereDate('bookings.booking_date', '>=', $this->startDate);
                }
                if ($this->endDate) {
                    $q->whereDate('bookings.booking_date', '<=', $this->endDate);
                }
            });
        }

        return $query->groupBy('activities.id', 'activities.name', 'activities.price', 'activities.description')
                    ->orderBy('total_revenue', 'desc')
                    ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'รหัสกิจกรรม',
            'ชื่อกิจกรรม',
            'ราคา/คน (บาท)',
            'จำนวนการจอง',
            'จำนวนผู้เข้าร่วม',
            'รายได้รวม (บาท)',
            'คำอธิบาย'
        ];
    }

    /**
     * @var Activity $activity
     */
    public function map($activity): array
    {
        return [
            'AC' . str_pad($activity->id, 4, '0', STR_PAD_LEFT),
            $activity->name,
            number_format($activity->price, 2),
            number_format($activity->booking_count ?: 0),
            number_format($activity->total_participants ?: 0),
            number_format($activity->total_revenue ?: 0, 2),
            strip_tags($activity->description) ?: '-'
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
