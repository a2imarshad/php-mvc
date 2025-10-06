<?php

namespace App\Models;

class Gaji extends BaseModel
{
    protected $connection = 'staff';
    protected $table = 'gaji';

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'nogaji')->withDefault();
    }

    // public function getGajiAttribute()
    // {
    //     return $this->gaji_semasa;
    // }

    public function getGajiSejamAttribute()
    {
        $result = ($this->gaji_semasa * 12) / 2504;
        return round($result, 2);
    }

    public function getPer3GajiAttribute()
    {
        $result = $this->gaji_semasa * 1 / 3;
        return round($result, 2);
    }
}
