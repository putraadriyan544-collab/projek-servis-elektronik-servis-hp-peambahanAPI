<?php

namespace Database\Factories;

use App\Enums\HasilQc;
use App\Models\QcRiwayat;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QcRiwayat>
 */
class QcRiwayatFactory extends Factory
{
    public function definition(): array
    {
        return [
            'servis_id' => Servis::factory()->qc(),
            'teknisi_id' => User::factory()->teknisi(),
            'hasil' => HasilQc::Lolos,
            'catatan' => null,
            'diperiksa_at' => now(),
            'created_at' => now(),
        ];
    }
}
