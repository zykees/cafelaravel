<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubDistrict extends Model
{
    public $incrementing = false;
    
    protected $fillable = ['id', 'district_id', 'name_th', 'name_en', 'zip_code'];

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function getNameAttribute()
    {
        return $this->name_th;
    }
}
