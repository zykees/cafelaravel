<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Food extends Model
{
    protected $table = 'foods';

    protected $fillable = [
        'name',
        'description',
        'price',
        'ingredients',
        'is_active',
        'is_recommended'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_recommended' => 'boolean'
    ];

    /**
     * Get all images associated with the food.
     */
    public function images(): HasMany
    {
        return $this->hasMany(FoodImage::class)->orderBy('order');
    }

    /**
     * Get the primary image of the food.
     */
    public function primaryImage()
    {
        return $this->hasOne(FoodImage::class)->where('is_main', true);
    }

    /**
     * Scope a query to only include active foods.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_foods')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    /**
     * Scope a query to only include recommended foods.
     */
    public function scopeRecommended($query)
    {
        return $query->where('is_recommended', true);
    }
}