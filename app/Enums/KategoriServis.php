<?php

namespace App\Enums;

enum KategoriServis: string
{
    case Ringan = 'ringan';
    case Berat = 'berat';

    public function label(): string
    {
        return match ($this) {
            self::Ringan => 'Ringan',
            self::Berat => 'Berat',
        };
    }
}
