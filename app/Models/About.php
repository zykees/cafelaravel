<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'description', 
        'image',
        'hero_image',
        'address',
        'phone',
        'email',
        'opening_hours',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'line_url',
        'google_map_url'
    ];
}
