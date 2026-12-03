<?php

namespace Database\Factories;

use App\Enums\KategoriServis;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\Servis;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Servis>
 */
class ServisFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_service' => 'SRV-'.strtoupper(Str::random(8)),
            'pelanggan_id' => User::factory()->pelanggan(),
            'teknisi_id' => User::factory()->teknisi(),
            'admin_penerima_id' => User::factory()->admin(),
            'tipe_hp_id' => TipeHp::factory(),
            'kategori' => KategoriServis::Ringan,
            'keluhan' => fake()->sentence(),
            'kondisi_awal' => fake()->sentence(),
            'foto_awal_path' => null,
            'catatan_admin' => null,
            'estimasi_diagnosa_at' => now()->addDay()->toDateString(),
            'estimasi_perbaikan_at' => now()->addDays(3)->toDateString(),
            'estimasi_nominal' => 'Rp 500.000',
            'tahap' => TahapServis::Diagnosa,
            'status_pembayaran' => StatusPembayaran::BelumDibayar,
            'sedang_part_tambahan' => false,
            'keputusan_admin' => StatusKeputusan::Menunggu,
            'keputusan_pelanggan' => StatusKeputusan::Menunggu,
            'diwakilkan_admin' => false,
            'persentase_jasa_snapshot' => 35,
            'komisi_teknisi_snapshot' => 75,
            'komisi_layanan_snapshot' => 25,
            'kr_teknisi_snapshot' => 20,
            'kr_layanan_snapshot' => 80,
            'kb_teknisi_snapshot' => 50,
            'kb_layanan_snapshot' => 50,
            'kk_teknisi_snapshot' => 0,
            'kk_layanan_snapshot' => 100,
        ];
    }

    public function diagnosa(): static
    {
        return $this->state(fn () => ['tahap' => TahapServis::Diagnosa]);
    }

    public function persetujuan(): static
    {
        return $this->state(fn () => [
            'tahap' => TahapServis::Persetujuan,
            'deskripsi_diagnosa' => 'Perlu penggantian komponen.',
        ]);
    }

    public function perbaikan(): static
    {
        return $this->state(fn () => [
            'tahap' => TahapServis::Perbaikan,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
        ]);
    }

    public function qc(): static
    {
        return $this->state(fn () => [
            'tahap' => TahapServis::Qc,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
        ]);
    }

    public function penyerahan(): static
    {
        return $this->state(fn () => [
            'tahap' => TahapServis::Penyerahan,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => [
            'tahap' => TahapServis::Selesai,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'keuangan_dibekukan_at' => now(),
        ]);
    }

    public function batal(): static
    {
        return $this->state(fn () => [
            'tahap' => TahapServis::Batal,
            'alasan_batal' => 'Dibatalkan.',
            'dibatalkan_oleh' => 'pelanggan',
        ]);
    }
}
