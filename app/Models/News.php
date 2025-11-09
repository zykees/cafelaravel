<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'content',
        'priority',
        'publish_at',
        'is_active'
    ];

    public function images()
    {
        return $this->hasMany(NewsImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(NewsImage::class)->where('is_primary', true);
    }

    protected $casts = [
        'publish_at' => 'datetime',
        'is_active' => 'boolean'
    ];
}