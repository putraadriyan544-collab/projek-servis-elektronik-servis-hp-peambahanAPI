<?php

namespace App\Console\Commands;

use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\Servis;
use App\Services\KomisiServisService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillKomisiServisCommand extends Command
{
    protected $signature = 'servis:backfill-komisi';

    protected $description = 'Menghitung dan membekukan komisi secara idempoten untuk servis uji yang sudah Selesai atau Batal berbayar diagnosa sebelum Tahap 12.';

    public function handle(KomisiServisService $komisiServisService): int
    {
        $jumlahDiproses = 0;

        DB::transaction(function () use ($komisiServisService, &$jumlahDiproses): void {
            $kandidat = Servis::query()
                ->where(function ($q): void {
                    $q->whereNull('keuangan_dibekukan_at')
                        ->orWhere(function ($sub): void {
                            $sub->where('komisi_teknisi_bruto', 0)
                                ->where('hasil_layanan', 0)
                                ->where('tanggungan_kerusakan_teknisi', 0)
                                ->where('tanggungan_kerusakan_layanan', 0);
                        });
                })
                ->where(function ($query): void {
                    $query->where('tahap', TahapServis::Selesai->value)
                        ->orWhere(function ($sub): void {
                            $sub->where('tahap', TahapServis::Batal->value)
                                ->where('dibatalkan_oleh', 'pelanggan')
                                ->where('ada_biaya_diagnosa', true)
                                ->where('status_pembayaran', StatusPembayaran::Lunas->value);
                        });
                })
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($kandidat as $servis) {
                if ($servis->tahap === TahapServis::Selesai) {
                    $komisiServisService->hitungDanBekukan($servis);
                } else {
                    $komisiServisService->hitungDanBekukanBiayaDiagnosa($servis);
                }

                $servis->save();
                $jumlahDiproses++;
            }
        });

        $this->info("Selesai backfill komisi untuk {$jumlahDiproses} servis.");

        return self::SUCCESS;
    }
}
