<?php

namespace App\Services;

use App\Models\Ot;
use Carbon\Carbon;
use App\Models\OtKadar;
use App\Models\OtWaktu;

class OtCalculatorBak
{
    public function kira(Ot $overtime, $tarikhYMD, $from, $to, $startTime, $endTime, $waktuKerja, $hari): array
    {
        $startTime = Carbon::parse("$tarikhYMD ".request()->start_time);
        $endTime = Carbon::parse("$tarikhYMD ".request()->end_time);

        $otWaktu = OtWaktu::find($waktuKerja);
        $waktuMasuk = Carbon::parse("$tarikhYMD {$otWaktu->masuk}");
        $waktuKeluar = Carbon::parse("$tarikhYMD {$otWaktu->keluar}");

        if ($hari === 'HB') {

            if ($overtime->staff->isUser()) {

                $waktuKeluarPegawai = $waktuKeluar->copy()->addMinutes(30);

                if (! ($endTime->lte($waktuMasuk) || $startTime->gte($waktuKeluarPegawai))) {

                    return ['error' => 'Tuntutan hanya sah sebelum waktu kerja atau selepas 30 minit tamat waktu kerja.'];
                }
            }

            if (! ($endTime->lte($waktuMasuk) || $startTime->gte($waktuKeluar))) {

                return ['error' => 'Tuntutan hanya sah sebelum waktu kerja atau selepas tamat waktu kerja.'];
            }
        }

        $siangStart = Carbon::parse("$tarikhYMD 06:00");
        $siangEnd = Carbon::parse("$tarikhYMD 22:00");
        $mlm1Start = Carbon::parse("$tarikhYMD 00:00");
        $mlm1End = Carbon::parse("$tarikhYMD 06:00");
        $mlm2Start = Carbon::parse("$tarikhYMD 22:00");
        $mlm2End = Carbon::parse("$tarikhYMD 23:59");

        $minSiang = $this->overlapMinutes($startTime, $endTime, $siangStart, $siangEnd);
        $minMalam = $this->overlapMinutes($startTime, $endTime, $mlm1Start, $mlm1End)
            + $this->overlapMinutes($startTime, $endTime, $mlm2Start, $mlm2End);

        if ($overtime->staff->isUser()) {

            $rehatTimes = config('ot.rehat', [
                ['13:00', '14:00'],
                ['19:30', '20:00'],
            ]);

            foreach ($rehatTimes as [$rehatStart, $rehatEnd]) {
                $rs = Carbon::parse("$tarikhYMD $rehatStart");
                $re = Carbon::parse("$tarikhYMD $rehatEnd");
                $minRehat = $this->overlapMinutes($startTime, $endTime, $rs, $re);
                $minSiang = max(0, $minSiang - $minRehat);
            }
        }

        // $totalMin = $minSiang + $minMalam;

        // if ($totalMin >= 480) {
        //     $tolak = 60;
        //     $tolakSiang = min($minSiang, $tolak);
        //     $minSiang -= $tolakSiang;
        //     $tolak -= $tolakSiang;
        //     if ($tolak > 0) {
        //         $minMalam = max(0, $minMalam - $tolak);
        //     }
        // }

        $jamSiang = $this->bulatkanKe15Minit($minSiang / 60);
        $jamMalam = $this->bulatkanKe15Minit($minMalam / 60);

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

        if ($min == 0) {
            return "{$jam} jam";
        }

        return "{$jam} jam ".str_pad($min, 2, '0', STR_PAD_LEFT)." minit";
    }
}