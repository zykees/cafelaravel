<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

    protected $fillable = [
        'name',
        'email',
        'google_id',
        'avatar',
        'line_user_id',
        'line_display_name',
        'line_picture_url',
        'google_token',
        'google_refresh_token',
        'token_expires_at',
        'is_active',
        'role'
    ];

    protected $hidden = [
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function lineAccount()
    {
        return $this->hasOne(LineAccount::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}