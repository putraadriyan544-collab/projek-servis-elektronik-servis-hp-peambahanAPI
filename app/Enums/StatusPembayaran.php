<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case BelumDibayar = 'belum_dibayar';
    case Dp = 'dp';
    case Lunas = 'lunas';

    public function label(): string
    {
        return match ($this) {
            self::BelumDibayar => 'Belum Dibayar',
            self::Dp => 'DP',
            self::Lunas => 'Lunas',
        };
    }
}
