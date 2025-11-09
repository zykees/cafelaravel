<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodImage extends Model
{
    protected $fillable = [
        'food_id',
        'image_path',
        'is_main',
        'order'
    ];

    protected $casts = [
        'is_main' => 'boolean'
    ];

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }
}
