<?php

namespace App\Enums;

enum StatusKeputusan: string
{
    case Menunggu = 'menunggu';
    case Setuju = 'setuju';
    case Tolak = 'tolak';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::Setuju => 'Setuju',
            self::Tolak => 'Tolak',
        };
    }
}
