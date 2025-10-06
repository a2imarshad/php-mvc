<?php

namespace App\Models;

class OtKadar extends BaseModel
{
    protected $table = 'ot_kadar';

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'nogaji', 'nogaji')->withDefault();
    }
}
