<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'school_name',
        'province',
        'district',
        'sub_district',
        'coordinator_name',
        'phone',
        'line_id',
        'booking_date',
        'arrival_time',
        'student_count',
        'grade_level',
        'teacher_count',
        'parent_count',
        'notes',
        'status',
        'cancelled_at',
        'cancelled_by',
        'student_entry_fee',
        'teacher_entry_fee',
        'parent_entry_fee',
        'total_price',
        'company_address',
        'company_phone',
        'company_email'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'cancelled_at' => 'datetime',
        'student_entry_fee' => 'decimal:2',
        'teacher_entry_fee' => 'decimal:2',
        'parent_entry_fee' => 'decimal:2',
        'total_price' => 'decimal:2'
    ];
      protected $dates = [
        'booking_date',
        'arrival_time',
        'cancelled_at',
        'created_at',
        'updated_at'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookingActivities()
    {
        return $this->hasMany(BookingActivity::class);
    }

    public function activities()
    {
        return $this->belongsToMany(Activity::class, 'booking_activities')
            ->withPivot('participant_count', 'price')
            ->withTimestamps();
    }

    public function foods()
    {
        return $this->belongsToMany(Food::class, 'booking_foods')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    // Accessors & Mutators
    public function getTotalParticipantsAttribute()
    {
        return $this->student_count + $this->teacher_count + $this->parent_count;
    }

    public function getTotalEntryFeeAttribute()
    {
        return ($this->student_count * $this->student_entry_fee) +
               ($this->teacher_count * $this->teacher_entry_fee) +
               ($this->parent_count * $this->parent_entry_fee);
    }

    public function getTotalAmountAttribute()
    {
        // คำนวณราคารวมจาก total_price + ค่ากิจกรรม + ค่าอาหาร
        $activityTotal = 0;
        $foodTotal = 0;
        
        // ตรวจสอบว่าโหลด relationships แล้วหรือไม่
        if ($this->relationLoaded('bookingActivities')) {
            $activityTotal = $this->bookingActivities->sum(function($activity) {
                return $activity->participant_count * $activity->price;
            });
        }
        
        if ($this->relationLoaded('foods')) {
            $foodTotal = $this->foods->sum(function($food) {
                return $food->pivot->quantity * $food->pivot->price;
            });
        }
        
        return $this->total_price + $activityTotal + $foodTotal;
    }

    public function getStatusTextAttribute()
    {
        return [
            'pending' => 'รอการยืนยัน',
            'confirmed' => 'ยืนยันแล้ว',
            'cancelled' => 'ยกเลิกแล้ว'
        ][$this->status] ?? $this->status;
    }

    /**
     * Return a bootstrap color name for the current status.
     * e.g. 'warning', 'success', 'danger'
     */
    public function getStatusColorAttribute()
    {
        return [
            'pending' => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'danger'
        ][$this->status] ?? 'secondary';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed']);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('booking_date', '>=', now()->startOfDay());
    }
}