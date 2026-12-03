<?php

namespace App\Services;

use App\Models\Servis;

class KodeServiceGenerator
{
    private const ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    public function generate(): string
    {
        do {
            $kode = 'SRV-'.$this->randomCode(8);
        } while (Servis::withTrashed()->where('kode_service', $kode)->exists());

        return $kode;
    }

    private function randomCode(int $length): string
    {
        $maxIndex = strlen(self::ALPHABET) - 1;
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= self::ALPHABET[random_int(0, $maxIndex)];
        }

        return $result;
    }
}
