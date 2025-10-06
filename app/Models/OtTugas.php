<?php

namespace App\Models;

class OtTugas extends BaseModel
{
    protected $table = 'ot_tugas';

    protected $casts = [
        'tarikh_mula' => 'datetime',
        'tarikh_tamat' => 'datetime',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'nogaji', 'nogaji')->withDefault();
    }

    public function claims()
    {
        return $this->hasMany(OtBayaran::class);
    }

    public function getSumJumlahJamSiangAttribute()
    {
        return $this->claims()->sum('jumlah_jam_siang');
    }

    public function getSumJumlahJamMalamAttribute()
    {
        return $this->claims()->sum('jumlah_jam_malam');
    }

    public function getSumJumlahJamAttribute()
    {
        return round($this->sum_jumlah_jam_siang + $this->sum_jumlah_jam_malam, 2);
    }

    public function getTotalTuntutanAttribute()
    {
        return $this->sum_jumlah_jam * $this->staff->salary->gaji_sejam;
    }

    public function getTarikhAttribute()
    {
        return $this->tarikh_mula == $this->tarikh_tamat ?
            $this->tarikh_mula?->format('d/m/Y') :
            $this->tarikh_mula?->format('d/m/Y').' - '.$this->tarikh_tamat->format('d/m/Y');
    }

    public function getTarikhLocaleAttribute()
    {
        return $this->tarikh_mula == $this->tarikh_tamat ?
            $this->tarikh_mula->translatedFormat('j F Y') :
            $this->tarikh_mula->translatedFormat('j F Y').' - '.$this->tarikh_tamat->translatedFormat('j F Y');
    }
}
