<?php

namespace App\Enums;

enum JenisMutasiStok: string
{
    case Masuk = 'masuk';
    case Keluar = 'keluar';
    case Kembali = 'kembali';
    case Koreksi = 'koreksi';

    public function label(): string
    {
        return match ($this) {
            self::Masuk => 'Masuk',
            self::Keluar => 'Keluar',
            self::Kembali => 'Kembali',
            self::Koreksi => 'Koreksi',
        };
    }
}
