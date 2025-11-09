<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'name',
        'description',
        'duration',
        'max_participants',
        'price',
        'is_active',
        'is_featured'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'max_participants' => 'integer'
    ];

    public function images()
    {
        return $this->hasMany(ActivityImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ActivityImage::class)->where('is_primary', true);
    }

    public function bookingActivities()
    {
        return $this->hasMany(BookingActivity::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_activities')
            ->withPivot('participant_count', 'price')
            ->withTimestamps();
    }
}