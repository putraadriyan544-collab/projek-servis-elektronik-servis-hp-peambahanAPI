<?php

namespace App\Enums;

enum StatusStokPart: string
{
    case BelumDikeluarkan = 'belum_dikeluarkan';
    case SudahDikeluarkan = 'sudah_dikeluarkan';
    case Dikembalikan = 'dikembalikan';

    public function label(): string
    {
        return match ($this) {
            self::BelumDikeluarkan => 'Belum Dikeluarkan',
            self::SudahDikeluarkan => 'Sudah Dikeluarkan',
            self::Dikembalikan => 'Dikembalikan',
        };
    }
}
