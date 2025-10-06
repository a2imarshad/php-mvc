<?php

namespace App\Services;

use App\Models\Upload;
use App\Models\OtTugas;

class OtCheckService
{
    public static function hasJmaya($user, $ot)
    {
        return Upload::whereIn('jenis', ['ot_jmaya', 'ot_bayaran'])
            ->where('nogaji', $user->nogaji)
            ->where('bulan', $ot->bulan)
            ->where('tahun', $ot->tahun)
            ->exists();
    }

    public static function hasMemo($user, $ot)
    {
        return Upload::where('jenis', 'ot_arahan')
            ->where('nogaji', $user->nogaji)
            ->where('bulan', $ot->bulan)
            ->where('tahun', $ot->tahun)
            ->exists();
    }

    public static function requiresMemo($ot)
    {
        return OtTugas::where('ot_id', $ot->id)
            ->where('memo', 1)
            ->exists();
    }
}
