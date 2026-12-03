<?php

namespace App\Services;

use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\User;

class KomisiServisService
{
    /**
     * Menghitung dan membekukan komisi teknisi, potongan sisa_potongan,
     * serta hasil layanan untuk servis Selesai.
     * Harus dipanggil di dalam DB::transaction.
     */
    public function hitungDanBekukan(Servis $servis): void
    {
        $sudahTercatat = $servis->keuangan_dibekukan_at !== null && (
            (int) $servis->komisi_teknisi_bruto > 0
            || (int) $servis->hasil_layanan !== 0
            || (int) $servis->tanggungan_kerusakan_teknisi > 0
            || (int) $servis->tanggungan_kerusakan_layanan > 0
        );

        if ($sudahTercatat) {
            return;
        }

        $perluHitungPart = $servis->total_tagihan === null
            || $servis->total_part_jual === null
            || $servis->total_part_modal === null
            || $servis->biaya_jasa === null
            || ($servis->total_tagihan === 0 && ServisPart::query()->where('servis_id', $servis->id)->where('status_persetujuan', 'disetujui')->exists());

        if ($perluHitungPart) {
            $partsDisetujui = ServisPart::query()
                ->where('servis_id', $servis->id)
                ->where('status_persetujuan', 'disetujui')
                ->lockForUpdate()
                ->get();

            $totalPartJual = (int) $partsDisetujui->sum(
                fn (ServisPart $part): int => $part->harga_jual_snapshot * $part->jumlah
            );
            $totalPartModal = (int) $partsDisetujui->sum(
                fn (ServisPart $part): int => $part->harga_beli_snapshot * $part->jumlah
            );
            $biayaJasa = (int) round(
                ($totalPartJual * $servis->persentase_jasa_snapshot) / 100,
                0,
                PHP_ROUND_HALF_UP
            );
            $totalTagihan = $totalPartJual + $biayaJasa;
        } else {
            $totalPartJual = (int) $servis->total_part_jual;
            $totalPartModal = (int) $servis->total_part_modal;
            $biayaJasa = (int) $servis->biaya_jasa;
            $totalTagihan = (int) $servis->total_tagihan;
        }

        $komisiTeknisiBruto = (int) round(
            ($biayaJasa * $servis->komisi_teknisi_snapshot) / 100,
            0,
            PHP_ROUND_HALF_UP
        );
        $jasaLayanan = $biayaJasa - $komisiTeknisiBruto;

        $laporans = LaporanKerusakan::query()
            ->where('servis_id', $servis->id)
            ->lockForUpdate()
            ->get();

        $tanggunganTeknisi = (int) $laporans->sum('nominal_teknisi');
        $tanggunganLayanan = (int) $laporans->sum('nominal_layanan');

        /** @var User $teknisi */
        $teknisi = User::query()->whereKey($servis->teknisi_id)->lockForUpdate()->firstOrFail();
        $sisaLama = (int) $teknisi->sisa_potongan;
        $bersihSebelumSisa = $komisiTeknisiBruto - $tanggunganTeknisi;

        if ($bersihSebelumSisa >= $sisaLama) {
            $potonganSisaLama = $sisaLama;
            $komisiDiterima = $bersihSebelumSisa - $sisaLama;
            $sisaBaru = 0;
        } else {
            $potonganSisaLama = max(0, $bersihSebelumSisa);
            $komisiDiterima = 0;
            $sisaBaru = $sisaLama - $bersihSebelumSisa;
        }

        $teknisi->update(['sisa_potongan' => $sisaBaru]);

        $hasilLayanan = ($totalPartJual - $totalPartModal) + $jasaLayanan - $tanggunganLayanan;

        $servis->total_part_jual = $totalPartJual;
        $servis->total_part_modal = $totalPartModal;
        $servis->biaya_jasa = $biayaJasa;
        $servis->total_tagihan = $totalTagihan;
        $servis->komisi_teknisi_bruto = $komisiTeknisiBruto;
        $servis->tanggungan_kerusakan_teknisi = $tanggunganTeknisi;
        $servis->potongan_sisa_lama = $potonganSisaLama;
        $servis->komisi_teknisi_diterima = $komisiDiterima;
        $servis->sisa_potongan_baru = $sisaBaru;
        $servis->tanggungan_kerusakan_layanan = $tanggunganLayanan;
        $servis->hasil_layanan = $hasilLayanan;

        if ($servis->keuangan_dibekukan_at === null) {
            $servis->keuangan_dibekukan_at = now();
        }
    }

    /**
     * Pembagian biaya diagnosa saat pelanggan membatalkan servis:
     * dibagi sesuai persentase komisi tanpa jasa, tanpa potongan kerusakan/sisa potongan.
     */
    public function hitungDanBekukanBiayaDiagnosa(Servis $servis): void
    {
        $sudahTercatat = $servis->keuangan_dibekukan_at !== null && (
            (int) $servis->komisi_teknisi_bruto > 0
            || (int) $servis->hasil_layanan !== 0
            || (int) $servis->tanggungan_kerusakan_teknisi > 0
            || (int) $servis->tanggungan_kerusakan_layanan > 0
        );

        if ($sudahTercatat) {
            return;
        }

        $biaya = (int) $servis->biaya_diagnosa;
        $komisiTeknisi = (int) round(
            ($biaya * $servis->komisi_teknisi_snapshot) / 100,
            0,
            PHP_ROUND_HALF_UP
        );
        $hasilLayanan = $biaya - $komisiTeknisi;

        $servis->komisi_teknisi_bruto = $komisiTeknisi;
        $servis->tanggungan_kerusakan_teknisi = 0;
        $servis->potongan_sisa_lama = 0;
        $servis->komisi_teknisi_diterima = $komisiTeknisi;
        $servis->sisa_potongan_baru = 0;
        $servis->tanggungan_kerusakan_layanan = 0;
        $servis->hasil_layanan = $hasilLayanan;

        if ($servis->keuangan_dibekukan_at === null) {
            $servis->keuangan_dibekukan_at = now();
        }
    }
}
