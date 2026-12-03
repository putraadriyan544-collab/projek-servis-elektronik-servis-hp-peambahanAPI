<?php

namespace App\Services;

use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\Pembayaran;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class PenyerahanServisService
{
    public function __construct(
        private readonly ServisTransitionService $transitionService,
        private readonly KomisiServisService $komisiServisService,
    ) {}

    /**
     * @return array{
     *     total_part_jual: int,
     *     biaya_jasa: int,
     *     total_tagihan: int,
     *     total_dp: int,
     *     sisa_bayar: int
     * }
     */
    public function hitungRingkasanTagihan(Servis $servis): array
    {
        $totalPartJual = $servis->total_part_jual;
        $biayaJasa = $servis->biaya_jasa;
        $totalTagihan = $servis->total_tagihan;

        if ($totalTagihan === null) {
            $partsDisetujui = ServisPart::query()
                ->where('servis_id', $servis->id)
                ->where('status_persetujuan', 'disetujui')
                ->get();

            $totalPartJual = (int) $partsDisetujui->sum(
                fn (ServisPart $part): int => $part->harga_jual_snapshot * $part->jumlah
            );
            $biayaJasa = (int) round(
                ($totalPartJual * $servis->persentase_jasa_snapshot) / 100,
                0,
                PHP_ROUND_HALF_UP
            );
            $totalTagihan = $totalPartJual + $biayaJasa;
        }

        $totalDp = (int) Pembayaran::query()
            ->where('servis_id', $servis->id)
            ->where('jenis', JenisPembayaran::Dp->value)
            ->sum('nominal');

        $sisaBayar = max(0, (int) $totalTagihan - $totalDp);

        return [
            'total_part_jual' => (int) $totalPartJual,
            'biaya_jasa' => (int) $biayaJasa,
            'total_tagihan' => (int) $totalTagihan,
            'total_dp' => $totalDp,
            'sisa_bayar' => $sisaBayar,
        ];
    }

    public function catatPelunasan(
        Servis $servis,
        User $admin,
        int $nominal,
        MetodePembayaran $metode,
        ?string $catatan = null
    ): Servis {
        return DB::transaction(function () use ($servis, $admin, $nominal, $metode, $catatan): Servis {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Penyerahan) {
                throw new DomainException('Pelunasan hanya dapat dicatat pada tahap Penyerahan Unit.');
            }

            if ($lockedServis->status_pembayaran === StatusPembayaran::Lunas) {
                throw new DomainException('Pembayaran servis ini sudah berstatus Lunas.');
            }

            $ringkasan = $this->hitungRingkasanTagihan($lockedServis);
            $sisaBayar = $ringkasan['sisa_bayar'];

            if ($nominal !== $sisaBayar) {
                throw new DomainException('Nominal pelunasan harus sama dengan sisa bayar sebesar Rp '.number_format($sisaBayar, 0, ',', '.').'.');
            }

            if ($nominal > 0) {
                Pembayaran::query()->create([
                    'servis_id' => $lockedServis->id,
                    'jenis' => JenisPembayaran::Pelunasan,
                    'nominal' => $nominal,
                    'metode' => $metode,
                    'dicatat_oleh_id' => $admin->id,
                    'catatan' => $catatan !== null && trim($catatan) !== '' ? trim($catatan) : 'Pelunasan penyerahan unit',
                    'dibayar_at' => now(),
                ]);
            }

            $lockedServis->update([
                'status_pembayaran' => StatusPembayaran::Lunas,
            ]);

            return $lockedServis->fresh();
        });
    }

    public function selesaikanServis(Servis $servis, User $admin): Servis
    {
        return DB::transaction(function () use ($servis, $admin): Servis {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Penyerahan) {
                throw new DomainException('Servis hanya dapat diselesaikan dari tahap Penyerahan Unit.');
            }

            if ($lockedServis->status_pembayaran !== StatusPembayaran::Lunas) {
                throw new DomainException('Servis hanya dapat dipindahkan ke Selesai setelah pembayaran berstatus Lunas.');
            }

            return $this->transitionService->transition(
                $lockedServis,
                TahapServis::Selesai,
                $admin,
                'Unit diserahkan dan servis selesai',
                function (Servis $s): void {
                    $s->garansi_mulai_at = now();
                    $this->komisiServisService->hitungDanBekukan($s);
                },
            );
        });
    }
}
