<?php

namespace App\Services;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationService
{
    public function generateQuotation(Booking $booking)
    {
        $pdf = PDF::loadView('admin.bookings.quotation-pdf', [
            'booking' => $booking->load('activities')
        ]);

        return $pdf;
    }

    public function getQuotationNumber(Booking $booking)
    {
        return 'QT' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
    }

    public function calculateTotal(Booking $booking)
    {
        // คำนวณค่าเข้าพื้นฐาน
        $total = ($booking->student_count * $booking->student_entry_fee) +
                ($booking->teacher_count * $booking->teacher_entry_fee) +
                ($booking->parent_count * $booking->parent_entry_fee);

        // คำนวณค่ากิจกรรม
        foreach ($booking->activities as $activity) {
            $total += $activity->pivot->price * $activity->pivot->participant_count;
        }

        // คำนวณค่าอาหาร (ถ้ามี)
        foreach ($booking->foods as $food) {
            $total += $food->pivot->price * $food->pivot->quantity;
        }

        return $total;
    }
}