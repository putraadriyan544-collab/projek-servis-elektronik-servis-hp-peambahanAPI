<?php

namespace Database\Factories;

use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'servis_id' => Servis::factory(),
            'jenis' => JenisPembayaran::Dp,
            'nominal' => 200000,
            'metode' => MetodePembayaran::Tunai,
            'dicatat_oleh_id' => User::factory()->admin(),
            'catatan' => null,
            'dibayar_at' => now(),
        ];
    }
}
