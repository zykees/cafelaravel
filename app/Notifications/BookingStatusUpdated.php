<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class BookingStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;
    protected $oldStatus;

    public function __construct(Booking $booking, $oldStatus)
    {
        $this->booking = $booking;
        $this->oldStatus = $oldStatus;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'booking_status',
            'booking_id' => $this->booking->id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->booking->status,
            'activity_name' => $this->booking->activity->name,
            'message' => $this->getStatusMessage(),
        ];
    }

    protected function getStatusMessage()
    {
        switch($this->booking->status) {
            case 'confirmed':
                return "การจอง #{$this->booking->id} สำหรับกิจกรรม {$this->booking->activity->name} ได้รับการยืนยันแล้ว";
            case 'cancelled':
                return "การจอง #{$this->booking->id} สำหรับกิจกรรม {$this->booking->activity->name} ถูกยกเลิก";
            default:
                return "สถานะการจอง #{$this->booking->id} ถูกเปลี่ยนเป็น {$this->booking->status}";
        }
    }
}
