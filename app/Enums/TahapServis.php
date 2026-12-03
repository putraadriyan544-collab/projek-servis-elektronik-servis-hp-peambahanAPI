<?php

namespace App\Enums;

enum TahapServis: string
{
    case Diagnosa = 'diagnosa';
    case Persetujuan = 'persetujuan';
    case Perbaikan = 'perbaikan';
    case Qc = 'qc';
    case Penyerahan = 'penyerahan';
    case Selesai = 'selesai';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::Diagnosa => 'Proses Diagnosa',
            self::Persetujuan => 'Persetujuan',
            self::Perbaikan => 'Proses Perbaikan',
            self::Qc => 'Quality Control',
            self::Penyerahan => 'Penyerahan Unit',
            self::Selesai => 'Selesai',
            self::Batal => 'Perbaikan Batal',
        };
    }
}
