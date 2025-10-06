<?php

namespace App\Enums;

enum Sebagai: string
{
    case PEMANDU = 'PEMANDU';
    case URUS_SETIA = 'URUS SETIA';

    public function label(): string
    {
        return match ($this) {
            self::PEMANDU => 'PEMANDU KENDERAAN',
            self::URUS_SETIA => 'URUS SETIA / PETUGAS',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PEMANDU => 'warning',
            self::URUS_SETIA => 'info',
        };
    }

    public function badge(): string
    {
        return sprintf(
            '<span class="fs-xs fw-semibold py-1 badge text-%s bg-%s-light">%s</span>',
            $this->color(),
            $this->color(),
            htmlspecialchars($this->label())
        );
    }
}