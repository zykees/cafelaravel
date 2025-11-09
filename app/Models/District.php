<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    public $incrementing = false;
    
    protected $fillable = ['id', 'province_id', 'name_th', 'name_en'];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function subDistricts()
    {
        return $this->hasMany(SubDistrict::class);
    }

    public function getNameAttribute()
    {
        return $this->name_th;
    }
}
