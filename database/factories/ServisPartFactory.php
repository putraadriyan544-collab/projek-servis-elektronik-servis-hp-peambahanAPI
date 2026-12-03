<?php

namespace Database\Factories;

use App\Enums\StatusStokPart;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServisPart>
 */
class ServisPartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'servis_id' => Servis::factory(),
            'pengajuan_part_tambahan_id' => null,
            'sparepart_id' => Sparepart::factory(),
            'nama_part_snapshot' => 'LCD AMOLED',
            'harga_beli_snapshot' => 500000,
            'harga_jual_snapshot' => 650000,
            'jumlah' => 1,
            'is_tambahan' => false,
            'status_persetujuan' => 'menunggu',
            'status_stok' => StatusStokPart::BelumDikeluarkan,
        ];
    }
}
