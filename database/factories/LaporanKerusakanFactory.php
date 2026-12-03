<?php

namespace Database\Factories;

use App\Enums\StatusStokPart;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LaporanKerusakan>
 */
class LaporanKerusakanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'servis_id' => Servis::factory()->perbaikan(),
            'servis_part_id' => null,
            'sparepart_id' => Sparepart::factory(),
            'teknisi_id' => User::factory()->teknisi(),
            'jumlah' => 1,
            'harga_beli_snapshot' => 120000,
            'total_kerugian_modal' => 120000,
            'kronologi' => 'Pin konektor terlipat saat pelepasan unit.',
            'foto_path' => 'kerusakan/contoh.jpg',
            'label' => null,
            'status_penggantian' => StatusStokPart::BelumDikeluarkan,
        ];
    }
}
