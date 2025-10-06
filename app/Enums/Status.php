<?php

namespace App\Enums;

enum Status: int
{
    case BARU = 1;
    case SOKONGAN = 2;
    case KELULUSAN = 3;
    case LULUS = 4;
    case DIBAYAR = 5;
    case BATAL = 6;
    case PEMBETULAN = 7;
    case HANTAR_SEMULA = 8;
    case KELULUSAN_TIMBALAN = 9;
    case TIMBALAN_CUTI_GANTI = 10;
    case TIMBALAN_GAGAL = 11;

    public function label(): string
    {
        return match ($this) {
            self::BARU => 'Baru',
            self::SOKONGAN => 'Proses Sokongan',
            self::KELULUSAN => 'Proses Kelulusan',
            self::LULUS => 'Lulus',
            self::DIBAYAR => 'Dibayar',
            self::BATAL => 'Batal',
            self::PEMBETULAN => 'Pembetulan',
            self::HANTAR_SEMULA => 'Hantar Semula',
            self::KELULUSAN_TIMBALAN => 'Proses Kelulusan TPB(M)',
            self::TIMBALAN_CUTI_GANTI => 'TPB(M) Cuti Ganti',
            self::TIMBALAN_GAGAL => 'TPB(M) Tidak Lulus',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BARU => 'info',
            self::SOKONGAN,
            self::KELULUSAN,
            self::KELULUSAN_TIMBALAN => 'warning',

            self::LULUS,
            self::DIBAYAR,
            self::TIMBALAN_CUTI_GANTI => 'success',

            self::BATAL,
            self::PEMBETULAN,
            self::HANTAR_SEMULA,
            self::TIMBALAN_GAGAL => 'danger',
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
