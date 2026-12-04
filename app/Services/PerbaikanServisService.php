<?php

namespace App\Services;

use App\Enums\JenisMutasiStok;
use App\Enums\LabelKerusakan;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\LaporanKerusakan;
use App\Models\MutasiStok;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PerbaikanServisService
{
    public function __construct(
        private readonly ServisTransitionService $transitionService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function buatLaporanKerusakan(Servis $servis, array $data, User $teknisi, UploadedFile $foto): LaporanKerusakan
    {
        $fotoPath = Storage::disk('local')->putFile('servis/kerusakan', $foto);

        try {
            return DB::transaction(function () use ($servis, $data, $teknisi, $fotoPath): LaporanKerusakan {
                /** @var Servis $locked */
                $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

                if ($locked->tahap !== TahapServis::Perbaikan || $locked->teknisi_id !== $teknisi->id) {
                    throw new DomainException('Laporan kerusakan hanya dapat dibuat oleh teknisi tugas pada tahap Proses Perbaikan.');
                }

                /** @var Sparepart $sparepart */
                $sparepart = Sparepart::query()->findOrFail((int) $data['sparepart_id']);
                $servisPart = ServisPart::query()
                    ->where('servis_id', $locked->id)
                    ->where('sparepart_id', $sparepart->id)
                    ->latest('id')
                    ->first();

                $jumlah = (int) $data['jumlah'];
                $hargaBeli = $servisPart ? $servisPart->harga_beli_snapshot : $sparepart->harga_beli;

                return LaporanKerusakan::create([
                    'servis_id' => $locked->id,
                    'servis_part_id' => $servisPart?->id,
                    'sparepart_id' => $sparepart->id,
                    'teknisi_id' => $teknisi->id,
                    'jumlah' => $jumlah,
                    'harga_beli_snapshot' => $hargaBeli,
                    'total_kerugian_modal' => $jumlah * $hargaBeli,
                    'kronologi' => $data['kronologi'],
                    'foto_path' => $fotoPath,
                    'label' => null,
                    'status_penggantian' => StatusStokPart::BelumDikeluarkan,
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($fotoPath);

            throw $e;
        }
    }

    public function beriLabel(Servis $servis, LaporanKerusakan $laporan, LabelKerusakan $label, User $admin): LaporanKerusakan
    {
        return DB::transaction(function () use ($servis, $laporan, $label, $admin): LaporanKerusakan {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedServis->tahap, [TahapServis::Selesai, TahapServis::Batal], true)) {
                throw new DomainException('Label kerusakan sudah dikunci setelah servis Selesai atau Batal.');
            }

            /** @var LaporanKerusakan $lockedLaporan */
            $lockedLaporan = LaporanKerusakan::query()
                ->whereKey($laporan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLaporan->status_penggantian !== StatusStokPart::BelumDikeluarkan) {
                throw new DomainException('Label kerusakan tidak dapat diubah setelah stok pengganti dikeluarkan.');
            }

            [$persenTeknisi, $persenLayanan] = match ($label) {
                LabelKerusakan::KR => [$lockedServis->kr_teknisi_snapshot, $lockedServis->kr_layanan_snapshot],
                LabelKerusakan::KB => [$lockedServis->kb_teknisi_snapshot, $lockedServis->kb_layanan_snapshot],
                LabelKerusakan::KK => [$lockedServis->kk_teknisi_snapshot, $lockedServis->kk_layanan_snapshot],
            };

            $totalModal = $lockedLaporan->total_kerugian_modal;
            $nominalTeknisi = DiagnosaServisService::hitungPersentaseBulat($totalModal, $persenTeknisi);
            $nominalLayanan = $totalModal - $nominalTeknisi;

            $lockedLaporan->update([
                'label' => $label,
                'persen_teknisi_snapshot' => $persenTeknisi,
                'persen_layanan_snapshot' => $persenLayanan,
                'nominal_teknisi' => $nominalTeknisi,
                'nominal_layanan' => $nominalLayanan,
                'dilabeli_oleh_id' => $admin->id,
                'dilabeli_at' => now(),
            ]);

            return $lockedLaporan->fresh();
        });
    }

    public function hapusLabel(Servis $servis, LaporanKerusakan $laporan): LaporanKerusakan
    {
        return DB::transaction(function () use ($servis, $laporan): LaporanKerusakan {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedServis->tahap, [TahapServis::Selesai, TahapServis::Batal], true)) {
                throw new DomainException('Label kerusakan sudah dikunci setelah servis Selesai atau Batal.');
            }

            /** @var LaporanKerusakan $lockedLaporan */
            $lockedLaporan = LaporanKerusakan::query()
                ->whereKey($laporan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLaporan->status_penggantian !== StatusStokPart::BelumDikeluarkan) {
                throw new DomainException('Label kerusakan tidak dapat dihapus setelah stok pengganti dikeluarkan.');
            }

            $lockedLaporan->update([
                'label' => null,
                'persen_teknisi_snapshot' => null,
                'persen_layanan_snapshot' => null,
                'nominal_teknisi' => 0,
                'nominal_layanan' => 0,
                'dilabeli_oleh_id' => null,
                'dilabeli_at' => null,
            ]);

            return $lockedLaporan->fresh();
        });
    }

    public function toggleStokPengganti(Servis $servis, LaporanKerusakan $laporan, User $admin): LaporanKerusakan
    {
        return DB::transaction(function () use ($servis, $laporan, $admin): LaporanKerusakan {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Perbaikan) {
                throw new DomainException('Status stok pengganti kerusakan hanya dapat diubah saat tahap Proses Perbaikan.');
            }

            /** @var LaporanKerusakan $lockedLaporan */
            $lockedLaporan = LaporanKerusakan::query()
                ->whereKey($laporan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            /** @var Sparepart $sparepart */
            $sparepart = Sparepart::query()->whereKey($lockedLaporan->sparepart_id)->lockForUpdate()->firstOrFail();

            $stokSebelum = $sparepart->stok;

            if ($lockedLaporan->status_penggantian === StatusStokPart::BelumDikeluarkan) {
                if ($stokSebelum < $lockedLaporan->jumlah) {
                    throw new DomainException("Stok pengganti {$sparepart->nama} tidak mencukupi (tersedia {$stokSebelum}, butuh {$lockedLaporan->jumlah}).");
                }

                $stokSesudah = $stokSebelum - $lockedLaporan->jumlah;
                $sparepart->update(['stok' => $stokSesudah]);
                $lockedLaporan->update(['status_penggantian' => StatusStokPart::SudahDikeluarkan]);

                MutasiStok::create([
                    'sparepart_id' => $sparepart->id,
                    'servis_id' => $lockedServis->id,
                    'jenis' => JenisMutasiStok::Keluar,
                    'jumlah' => -$lockedLaporan->jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'user_id' => $admin->id,
                    'catatan' => "Stok pengganti kerusakan {$lockedServis->kode_service}",
                    'created_at' => now(),
                ]);
            } else {
                $stokSesudah = $stokSebelum + $lockedLaporan->jumlah;
                $sparepart->update(['stok' => $stokSesudah]);
                $lockedLaporan->update(['status_penggantian' => StatusStokPart::BelumDikeluarkan]);

                MutasiStok::create([
                    'sparepart_id' => $sparepart->id,
                    'servis_id' => $lockedServis->id,
                    'jenis' => JenisMutasiStok::Masuk,
                    'jumlah' => $lockedLaporan->jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'user_id' => $admin->id,
                    'catatan' => "Pengembalian stok pengganti kerusakan {$lockedServis->kode_service}",
                    'created_at' => now(),
                ]);
            }

            return $lockedLaporan->fresh();
        });
    }

    public function keluarkanStokPengganti(Servis $servis, LaporanKerusakan $laporan, User $admin): LaporanKerusakan
    {
        return $this->toggleStokPengganti($servis, $laporan, $admin);
    }

    public function kirimKeQc(Servis $servis, User $teknisi): Servis
    {
        return DB::transaction(function () use ($servis, $teknisi): Servis {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Perbaikan || $locked->teknisi_id !== $teknisi->id) {
                throw new DomainException('Hanya teknisi tugas pada tahap Perbaikan yang dapat mengirim ke QC.');
            }

            $laporans = LaporanKerusakan::query()
                ->where('servis_id', $locked->id)
                ->lockForUpdate()
                ->get();

            foreach ($laporans as $laporan) {
                if ($laporan->label === null) {
                    throw new DomainException('Semua laporan kerusakan harus diberi label oleh Admin sebelum masuk QC.');
                }

                if ($laporan->status_penggantian !== StatusStokPart::SudahDikeluarkan) {
                    throw new DomainException('Semua stok pengganti laporan kerusakan harus sudah dikeluarkan sebelum masuk QC.');
                }
            }

            return $this->transitionService->transition(
                $locked,
                TahapServis::Qc,
                $teknisi,
                'Perbaikan selesai, dikirim ke Quality Control',
            );
        });
    }

    public function hapusLaporanKerusakan(Servis $servis, LaporanKerusakan $laporan, User $teknisi): void
    {
        $fotoPath = DB::transaction(function () use ($servis, $laporan, $teknisi): string {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Perbaikan || $lockedServis->teknisi_id !== $teknisi->id) {
                throw new DomainException('Laporan kerusakan hanya dapat dihapus oleh teknisi tugas pada tahap Proses Perbaikan.');
            }

            /** @var LaporanKerusakan $lockedLaporan */
            $lockedLaporan = LaporanKerusakan::query()
                ->whereKey($laporan->id)
                ->where('servis_id', $lockedServis->id)
                ->where('teknisi_id', $teknisi->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLaporan->label !== null) {
                throw new DomainException('Laporan kerusakan yang sudah diberi label tidak dapat dihapus karena sudah terkunci.');
            }

            if ($lockedLaporan->status_penggantian !== StatusStokPart::BelumDikeluarkan) {
                throw new DomainException('Laporan kerusakan dengan stok pengganti yang sudah dikeluarkan tidak dapat dihapus.');
            }

            $fotoPath = $lockedLaporan->foto_path;
            $lockedLaporan->delete();

            return $fotoPath;
        });

        if ($fotoPath !== '') {
            Storage::disk('local')->delete($fotoPath);
        }
    }
}
