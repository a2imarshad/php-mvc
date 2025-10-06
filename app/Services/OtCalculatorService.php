<?php

namespace App\Services;

use App\Enums\Sebagai;
use App\Models\Ot;
use App\Models\OtKadar;
use App\Models\OtWaktu;
use Carbon\Carbon;

class OtCalculatorService
{
    public function kira(Ot $overtime, $tarikhYMD, $from, $to, $startTime, $endTime, $waktuKerja, $hari, $sebagai = null): array
    {
        $sebagaiUrusSetia = $sebagai == Sebagai::URUS_SETIA->value;

        $startTime = Carbon::parse("$tarikhYMD $startTime");
        $endTime = Carbon::parse("$tarikhYMD $endTime");

        $otWaktu = OtWaktu::find($waktuKerja);
        $waktuMasuk = Carbon::parse("$tarikhYMD {$otWaktu->masuk}");
        $waktuKeluar = Carbon::parse("$tarikhYMD {$otWaktu->keluar}");

        // validasi untuk hari bekerja
        if ($hari === 'HB') {

            if ($overtime->staff->isUser() || $sebagaiUrusSetia) {

                $waktuKeluarPegawai = $waktuKeluar->copy()->addMinutes(30);
                if (! ($endTime->lte($waktuMasuk) || $startTime->gte($waktuKeluarPegawai))) {
                    return ['error' => 'Tuntutan hanya sah sebelum waktu kerja atau selepas 30 minit tamat waktu kerja.'];
                }
            }

            if (! ($endTime->lte($waktuMasuk) || $startTime->gte($waktuKeluar))) {
                return ['error' => 'Tuntutan hanya sah sebelum waktu kerja atau selepas tamat waktu kerja.'];
            }
        }

        // kira minit siang & malam ikut config
        $siang = config('ot.siang');
        $siangStart = Carbon::parse("$tarikhYMD {$siang[0]}");
        $siangEnd = Carbon::parse("$tarikhYMD {$siang[1]}");

        $minSiang = $this->overlapMinutes($startTime, $endTime, $siangStart, $siangEnd);

        $minMalam = 0;
        foreach (config('ot.malam') as [$ms, $me]) {
            $mStart = Carbon::parse("$tarikhYMD $ms");
            $mEnd = Carbon::parse("$tarikhYMD $me");
            $minMalam += $this->overlapMinutes($startTime, $endTime, $mStart, $mEnd);
        }

        // tolak rehat
        if ($overtime->staff->isUser() || $sebagaiUrusSetia) {
            foreach (config('ot.rehat') as [$rs, $re]) {
                $rs = Carbon::parse("$tarikhYMD $rs");
                $re = Carbon::parse("$tarikhYMD $re");
                $minRehat = $this->overlapMinutes($startTime, $endTime, $rs, $re);
                $minSiang = max(0, $minSiang - $minRehat);
            }
        }

        // tukar minit ke jam bulat 15
        $jamSiang = $this->bulatkanKe15Minit($minSiang / 60);
        $jamMalam = $this->bulatkanKe15Minit($minMalam / 60);

        // kadar
        $otRate = OtKadar::where('hari', $hari)->get();
        $kadarSiang = $otRate->firstWhere('waktu', 'SIANG')->nilai ?? 1;
        $kadarMalam = $otRate->firstWhere('waktu', 'MALAM')->nilai ?? 1;

        $jumlahJamSiang = round($jamSiang * $kadarSiang, 2);
        $jumlahJamMalam = round($jamMalam * $kadarMalam, 2);

        return [
            'from' => $from,
            'to' => $to,
            'masa_mula' => $startTime->toDateTimeString(),
            'masa_tamat' => $endTime->toDateTimeString(),
            'hari' => $hari,
            'jam_siang' => $jamSiang,
            'jam_malam' => $jamMalam,
            'jumlah_jam_siang' => $jumlahJamSiang,
            'jumlah_jam_malam' => $jumlahJamMalam,
            'jam_siang_text' => $this->formatJamMinit($jamSiang),
            'jam_malam_text' => $this->formatJamMinit($jamMalam),
        ];
    }

    private function bulatkanKe15Minit(float $jamDecimal): float
    {
        return round($jamDecimal * 4) / 4;
    }

    private function overlapMinutes(Carbon $aStart, Carbon $aEnd, Carbon $bStart, Carbon $bEnd): int
    {
        $start = $aStart->greaterThan($bStart) ? $aStart : $bStart;
        $end = $aEnd->lessThan($bEnd) ? $aEnd : $bEnd;
        return $end->greaterThan($start) ? $start->diffInMinutes($end) : 0;
    }

    private function formatJamMinit(float $jamDecimal): string
    {
        $jam = floor($jamDecimal);
        $min = round(($jamDecimal - $jam) * 60);

        if ($jam == 0 && $min > 0) {
            return "{$min} minit";
        }

        if ($min == 0) {
            return "{$jam} jam";
        }

        return "{$jam} jam {$min} minit";
    }
}
