<?php

namespace App\Enums;

enum HasilQc: string
{
    case Lolos = 'lolos';
    case Gagal = 'gagal';

    public function label(): string
    {
        return match ($this) {
            self::Lolos => 'Lolos QC',
            self::Gagal => 'Gagal QC',
        };
    }
}
