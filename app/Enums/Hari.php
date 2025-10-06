<?php

namespace App\Enums;

enum Hari: string
{
    case HB = 'HB';
    case HA = 'HA';
    case HK = 'HK';

    public function label(): string
    {
        return match ($this) {
            self::HB => 'HA (Hari Rehat Mingguan)',
            self::HA => 'HB (Hari Bekerja Biasa)',
            self::HK => 'HK (Hari Kelepasan Am)',
        };
    }

    public function text(): string
    {
        return match ($this) {
            self::HB => 'HB',
            self::HA => 'HA',
            self::HK => 'HK',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::HB => 'info',
            self::HA => 'warning',
            self::HK => 'danger',
        };
    }

    public function badge(): string
    {
        return sprintf(
            '<span class="fs-xs fw-semibold py-1 badge text-%s bg-%s-light">%s</span>',
            $this->color(),
            $this->color(),
            htmlspecialchars($this->text())
        );
    }
}