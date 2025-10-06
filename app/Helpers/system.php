<?php

use App\Models\OtKadar;
use App\Models\CutiUmum;
use Carbon\Carbon;

function roleName($role)
{
    $map = [
        'super_admin' => 'Admin BTM',
        'kew' => 'Pentadbir Sistem',
        'timbalan' => 'Timbalan PB (M)',
        'user' => 'Pengguna Awam',
    ];

    $name = $map[$role];

    return $name;
}

function badgeHari($hari)
{
    $map = [
        'HA' => 'bg-info-light text-info',
        'HB' => 'bg-warning-light text-warning',
        'HK' => 'bg-danger-light text-danger',
    ];

    $hariText = $hari;
    $class = $map[$hari];

    return '<span class="fs-xs fw-semibold py-1 badge '.$class.'">'.$hariText.'</span>';
}

function getKadar($hari, $waktu, $jam_kerja)
{
    $rate = OtKadar::where('hari', $hari)
        ->where('waktu', $waktu)
        ->first();

    if (! $rate || $jam_kerja == 0) {
        return (object) [
            'text' => '-',
            'duration' => 0,
            'total' => 0,
            'rate' => 0
        ];
    }

    if ($rate->nilai > 0) {
        return (object) [
            'text' => formatHourMinute($jam_kerja).' x '.$rate->nilai,
            'duration' => formatHourMinute($jam_kerja),
            'total' => $jam_kerja * $rate->nilai,
            'rate' => $rate->nilai
        ];
    }

    return (object) [
        'text' => '-',
        'duration' => 0,
        'total' => 0,
        'rate' => $rate->nilai
    ];
}

function decimalHour($decimal_hours)
{
    $hours = floor($decimal_hours);
    $minutes = round(($decimal_hours - $hours) * 60);

    if ($minutes == 60) {
        $hours++;
        $minutes = 0;
    }

    return (object) ['hours' => $hours, 'minutes' => $minutes];
}

function formatHourMinute($decimal_hours)
{
    $hours = decimalHour($decimal_hours);

    $output = '';

    if ($hours->hours > 0) {
        $output .= $hours->hours.' jam';
    }

    if ($hours->minutes > 0) {
        if ($output)
            $output .= ' ';
        $output .= $hours->minutes.' minit';
    }

    if (empty($output)) {
        // $output = '0 minit';
        $output = '-';
    }

    return $output;
}

function isPublicHoliday($date, $format = 'd/m/Y'): bool
{
    $date = Carbon::createFromFormat($format, $date)->toDateString();

    return CutiUmum::where('tarikh', $date)
        ->exists();
}

function minutesToTime($minutes)
{
    return Carbon::createFromTime(floor($minutes / 60), $minutes % 60)->format('h:i A');
}