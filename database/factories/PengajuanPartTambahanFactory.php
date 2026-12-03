<?php

namespace Database\Factories;

use App\Enums\StatusKeputusan;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengajuanPartTambahan>
 */
class PengajuanPartTambahanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'servis_id' => Servis::factory()->perbaikan(),
            'teknisi_id' => User::factory()->teknisi(),
            'alasan' => 'Ditemukan kerusakan komponen tambahan saat pembongkaran.',
            'keputusan_admin' => StatusKeputusan::Menunggu,
            'keputusan_pelanggan' => StatusKeputusan::Menunggu,
            'diwakilkan_admin' => false,
            'status' => 'diagnosa',
        ];
    }
}
