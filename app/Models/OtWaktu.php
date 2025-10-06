<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class OtWaktu extends BaseModel
{
    protected $table = 'ot_waktu';

    public function claim()
    {
        return $this->hasOne(OtBayaran::class, 'waktu_kerja', 'id');
    }

    public function scopeForUser(Builder $builder)
    {
        $builder->whereBetween('id', [1, 4]);
    }

    public function scopeForJaga(Builder $builder)
    {
        $builder->whereBetween('id', [5, 7]);
    }
}
