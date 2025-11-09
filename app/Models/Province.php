<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    public $incrementing = false;
    
    protected $fillable = [
        'id',
        'name_th',
        'name_en',
        'geography_id'
    ];

    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public function getNameAttribute()
    {
        return $this->name_th;
    }
}
