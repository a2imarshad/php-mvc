<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Staff extends BaseModel
{
    protected $connection = 'staff';
    protected $table = 'staff';

    public function user()
    {
        return $this->hasOne(User::class, 'nogaji')->withDefault();
    }

    public function department()
    {
        return $this->hasOne(Bahagian::class, 'bahagian', 'bahagian')->withDefault();
    }

    public function position()
    {
        return $this->hasOne(Jawatan::class, 'id', 'jawatan')->withDefault();
    }

    public function salary()
    {
        return $this->hasOne(Gaji::class, 'nogaji', 'nogaji')->withDefault();
    }

    public function avatar(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? config('app.staff_url')."/storage/$value" : asset('images/avatar.jpg'),
        );
    }


    public function hasJawatan(array $positions): bool
    {
        return in_array($this->jawatan, $positions);
    }

    public function isUser()
    {
        return ! $this->isJaga() && ! $this->isPemandu();
    }

    public function isJaga()
    {
        return $this->hasJawatan(Jawatan::JAGA);
    }

    public function isPemandu()
    {
        return $this->hasJawatan(Jawatan::PEMANDU);
    }

    public function scopeActive(Builder $builder)
    {
        $builder->where('aktif', 'Y');
    }

    public function getEmail()
    {
        return config('app.env') == 'local' ? 'azim@perda.gov.my' : ($this->emel ? "$this->emel@perda.gov.my" : null);
    }

    public static function getAllStaff($kumpulan = false, $bahagian = false, $groupByBahagian = false)
    {
        $query = self::query()
            ->join('bahagian', 'staff.bahagian', '=', 'bahagian.bahagian')
            ->select('staff.id', 'staff.nogaji', 'staff.nama', 'bahagian.nama_pendek as bahagian')
            ->where('staff.aktif', 'Y');

        if ($kumpulan) {
            $query->whereIn('staff.kumpulan', $kumpulan);
        }

        if ($bahagian) {
            $query->where('staff.bahagian', $bahagian);
        }

        if ($groupByBahagian) {
            $query->orderBy('bahagian')->orderBy('staff.nama');
        } else {
            $query->orderBy('staff.nama');
        }

        $results = $query->get();

        if ($groupByBahagian) {
            return $results->groupBy('bahagian');
        }

        return $results;
    }
}
