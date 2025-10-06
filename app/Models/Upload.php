<?php

namespace App\Models;

class Upload extends BaseModel
{
    protected $table = 'upload';

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'nogaji', 'nogaji')->withDefault();
    }

    public function overtimes()
    {
        return $this->hasMany(Ot::class);
    }

    public function travels()
    {
        return $this->hasMany(MaBulan::class);
    }

    public function document()
    {
        return $this->hasOne(Dokumen::class, 'jenis', 'jenis');
    }
}
