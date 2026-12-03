<?php

namespace App\Enums;

enum JabatanTeknisi: string
{
    case Junior = 'junior';
    case Senior = 'senior';
    case Master = 'master';

    public function label(): string
    {
        return match ($this) {
            self::Junior => 'Junior',
            self::Senior => 'Senior',
            self::Master => 'Master',
        };
    }
}
