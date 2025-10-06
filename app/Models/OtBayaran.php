<?php

namespace App\Models;

use Carbon\Carbon;
use App\Enums\Hari;
use App\Enums\Sebagai;
use Illuminate\Database\Eloquent\Casts\Attribute;

class OtBayaran extends BaseModel
{
    protected $table = 'ot_bayaran';

    protected function casts(): array
    {
        return [
            'tarikh' => 'datetime',
            'masa_mula' => 'datetime',
            'masa_tamat' => 'datetime',
            'hari' => Hari::class,
            'sebagai' => Sebagai::class
        ];
    }

    public function hour()
    {
        return $this->belongsTo(OtWaktu::class, 'waktu_kerja');
    }

    public function month()
    {
        return $this->belongsTo(Ot::class);
    }

    public function tarikh(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->translatedFormat('d/m/Y') : null,
            set: fn ($value) => $value ? Carbon::createFromFormat('d/m/Y', $value)->toDateString() : null
        );
    }

    public function getMulaAttribute()
    {
        return $this->masa_mula?->translatedFormat('h:i a');
    }

    public function getTamatAttribute()
    {
        return $this->masa_tamat?->translatedFormat('h:i a');
    }
}
