<?php

namespace App\Enums;

enum LabelKerusakan: string
{
    case KR = 'KR';
    case KB = 'KB';
    case KK = 'KK';

    public function label(): string
    {
        return match ($this) {
            self::KR => 'KR — Kelalaian Ringan',
            self::KB => 'KB — Kelalaian Berat',
            self::KK => 'KK — Kecelakaan Kerja',
        };
    }
}
