<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'description',
        'cover_image',
        'image_list',
        'category',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'image_list' => 'array'
    ];

    public function getImagesAttribute()
    {
        return array_merge([$this->cover_image], $this->image_list ?? []);
    }

    public function getThumbnailAttribute()
    {
        return $this->cover_image;
    }
}