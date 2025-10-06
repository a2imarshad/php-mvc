<?php

namespace App\Models;

use Carbon\Carbon;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Ot extends BaseModel
{
    protected $table = 'ot';

    protected $casts = [
        'status_tuntutan' => Status::class,
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'nogaji', 'nogaji')->withDefault();
    }

    public function penyokong()
    {
        return $this->belongsTo(Staff::class, 'penyokong_id', 'nogaji')->withDefault();
    }

    public function pelulus()
    {
        return $this->belongsTo(Staff::class, 'pelulus_id', 'nogaji')->withDefault();
    }

    public function timbalan()
    {
        return $this->belongsTo(Staff::class, 'timbalan_id', 'nogaji')->withDefault();
    }

    public function claims()
    {
        return $this->hasMany(OtBayaran::class);
    }

    public function department()
    {
        return $this->belongsTo(Bahagian::class, 'bahagian_semasa', 'bahagian')->withDefault();
    }

    public function position()
    {
        return $this->belongsTo(Jawatan::class, 'jawatan_semasa')->withDefault();
    }

    public function getBahagianAttribute()
    {
        return $this->bahagian_semasa ? $this->department->nama_pendek : $this->staff->department->nama_pendek;
    }

    public function getJawatanAttribute()
    {
        return $this->jawatan_semasa ? $this->position->jawatan : $this->staff->position->jawatan;
    }

    public function getKodAttribute()
    {
        return $this->kod_semasa ?? $this->staff->kod;
    }

    public function getGredAttribute()
    {
        return $this->gred_semasa ?? $this->staff->gred;
    }

    public function getMonthYearAttribute()
    {
        return Carbon::create($this->tahun, $this->bulan, 1)->translatedFormat('F Y');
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
        return round($this->sum_jumlah_jam * $this->staff->salary->gaji_sejam, 2);
    }

    public function peratusTuntutan(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ! empty($value) ? $value : round($this->total_tuntutan / $this->staff->salary->gaji_semasa * 100, 2)
        );
    }

    public function jumlahTuntutan(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ! empty($value) ? $value : $this->total_tuntutan
        );
    }

    public function semasa(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('d/m/Y H:i') : null
        );
    }

    public function semasaHantar(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('d/m/Y H:i') : null
        );
    }

    public function semasaPenyokong(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('d/m/Y H:i') : null
        );
    }

    public function semasaAdmin(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value)->format('d/m/Y H:i') : null
        );
    }

    public function scopeUserNewClaims(Builder $builder)
    {
        $builder->where('nogaji', auth()->nogaji())
            ->whereIn('status_tuntutan', [Status::BARU, Status::PEMBETULAN]);
    }

    public function scopeUserCompletedClaims(Builder $builder)
    {
        $builder->where('nogaji', auth()->nogaji())
            ->whereNotIn('status_tuntutan', [Status::BARU, Status::PEMBETULAN]);
    }

    public function scopePendingApproval(Builder $builder)
    {
        $builder->where(function ($query) {
            $query->where(function ($q) {
                $q->where('status_tuntutan', Status::SOKONGAN)
                    ->where('penyokong_id', auth()->nogaji());
            })
                ->orWhere(function ($q) {
                    $q->where('status_tuntutan', Status::KELULUSAN)
                        ->where('pelulus_id', auth()->nogaji());
                })
                ->orWhere(function ($q) {
                    $q->where('status_tuntutan', Status::KELULUSAN_TIMBALAN)
                        ->where('timbalan_id', auth()->nogaji());
                });
        });
    }
}
