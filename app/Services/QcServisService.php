<?php

namespace App\Services;

use App\Enums\HasilQc;
use App\Enums\TahapServis;
use App\Models\QcRiwayat;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class QcServisService
{
    public function __construct(
        private readonly ServisTransitionService $transitionService,
    ) {}

    public function prosesQc(
        Servis $servis,
        User $teknisi,
        HasilQc $hasil,
        ?string $catatan = null
    ): QcRiwayat {
        return DB::transaction(function () use ($servis, $teknisi, $hasil, $catatan): QcRiwayat {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Qc) {
                throw new DomainException('Pemeriksaan QC hanya dapat dilakukan pada tahap Quality Control.');
            }

            if ($lockedServis->teknisi_id !== $teknisi->id) {
                throw new DomainException('Hanya teknisi yang menangani perbaikan yang dapat melakukan QC.');
            }

            if ($hasil === HasilQc::Gagal && trim((string) $catatan) === '') {
                throw new DomainException('Catatan wajib diisi jika hasil QC gagal.');
            }

            $now = now();

            $riwayat = QcRiwayat::query()->create([
                'servis_id' => $lockedServis->id,
                'teknisi_id' => $teknisi->id,
                'hasil' => $hasil,
                'catatan' => $catatan !== null ? trim($catatan) : null,
                'diperiksa_at' => $now,
                'created_at' => $now,
            ]);

            if ($hasil === HasilQc::Gagal) {
                $this->transitionService->transition(
                    $lockedServis,
                    TahapServis::Perbaikan,
                    $teknisi,
                    'Gagal QC: '.trim((string) $catatan),
                );

                return $riwayat;
            }

            $partsDisetujui = ServisPart::query()
                ->where('servis_id', $lockedServis->id)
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
                ($totalPartJual * $lockedServis->persentase_jasa_snapshot) / 100,
                0,
                PHP_ROUND_HALF_UP
            );
            $totalTagihan = $totalPartJual + $biayaJasa;

            $this->transitionService->transition(
                $lockedServis,
                TahapServis::Penyerahan,
                $teknisi,
                'Lolos QC — siap penyerahan unit',
                function (Servis $s) use ($totalPartJual, $totalPartModal, $biayaJasa, $totalTagihan): void {
                    $s->total_part_jual = $totalPartJual;
                    $s->total_part_modal = $totalPartModal;
                    $s->biaya_jasa = $biayaJasa;
                    $s->total_tagihan = $totalTagihan;
                },
            );

            return $riwayat;
        });
    }
}
