<?php

namespace App\Enums;

enum JenisPembayaran: string
{
    case Dp = 'dp';
    case Pelunasan = 'pelunasan';
    case BiayaDiagnosa = 'biaya_diagnosa';
    case Refund = 'refund';

    public function label(): string
    {
        return match ($this) {
            self::Dp => 'DP',
            self::Pelunasan => 'Pelunasan',
            self::BiayaDiagnosa => 'Biaya Diagnosa',
            self::Refund => 'Refund',
        };
    }
}
