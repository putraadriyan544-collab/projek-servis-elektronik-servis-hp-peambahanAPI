<?php

namespace Database\Seeders;

use App\Models\PengaturanPersentase;
use Illuminate\Database\Seeder;

class PengaturanPersentaseSeeder extends Seeder
{
    public function run(): void
    {
        if (PengaturanPersentase::query()->exists()) {
            return;
        }

        PengaturanPersentase::create([
            'persentase_jasa' => 35,
            'komisi_teknisi' => 75,
            'komisi_layanan' => 25,
            'kr_teknisi' => 20,
            'kr_layanan' => 80,
            'kb_teknisi' => 50,
            'kb_layanan' => 50,
            'kk_teknisi' => 0,
            'kk_layanan' => 100,
        ]);
    }
}
