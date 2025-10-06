<?php

use Carbon\Carbon;

function formatDate($date, $format = 'd/m/Y')
{
    return $date ? Carbon::parse($date)->format($format) : null;
}

function formatTime($date, $format = 'H:i')
{
    return $date ? Carbon::parse($date)->format($format) : null;
}

function formatTimeLocale($date, $format = 'h:i A')
{
    return $date ? Carbon::parse($date)->translatedFormat($format) : null;
}

function formatDateTime($date, $format = 'd/m/Y H:i')
{
    return $date ? Carbon::parse($date)->format($format) : null;
}

function formatDayLocale($date, $format = 'l')
{
    return $date ? strtoupper(Carbon::parse($date)->translatedFormat($format)) : null;
}

function formatDateLocale($date, $format = 'j F Y')
{
    return $date ? strtoupper(Carbon::parse($date)->translatedFormat($format)) : null;
}

function formatDateTimeLocale($date, $format = 'j F Y H:i')
{
    return $date ? strtoupper(Carbon::parse($date)->translatedFormat($format)) : null;
}

function formatMonthLocale($month, $format = 'F')
{
    return $month ? strtoupper(Carbon::createFromDate(now('Y'), $month, 1)->translatedFormat($format)) : null;
}

function parseDateInput($date, $inputFormat = 'd/m/Y', $outputFormat = 'Y-m-d')
{
    return $date ? Carbon::createFromFormat($inputFormat, $date)->format($outputFormat) : null;
}

function now($format = 'Y-m-d H:i:s')
{
    return Carbon::now()->format($format);
}

function formatDecimal($value)
{
    return number_format($value, 2);
}