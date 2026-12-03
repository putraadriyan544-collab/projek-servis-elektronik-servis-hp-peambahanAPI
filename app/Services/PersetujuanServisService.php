<?php

namespace App\Services;

use App\Enums\JenisMutasiStok;
use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\MutasiStok;
use App\Models\Pembayaran;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class PersetujuanServisService
{
    public function __construct(
        private readonly ServisTransitionService $transitionService,
        private readonly KomisiServisService $komisiServisService,
    ) {}

    public function keputusanAdmin(Servis $servis, StatusKeputusan $keputusan, User $admin, ?string $alasanBatal = null): Servis
    {
        return DB::transaction(function () use ($servis, $keputusan, $admin, $alasanBatal): Servis {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Servis tidak berada di tahap Persetujuan.');
            }

            if ($keputusan === StatusKeputusan::Setuju) {
                if ($locked->keputusan_admin !== StatusKeputusan::Menunggu) {
                    throw new DomainException('Keputusan Admin sudah ditetapkan sebelumnya.');
                }

                $locked->update(['keputusan_admin' => StatusKeputusan::Setuju]);

                return $locked->fresh();
            }

            // Admin menolak (bisa terjadi saat pelanggan menunggu atau bahkan setelah pelanggan setuju & bayar DP)
            $this->kembalikanSemuaPartKeluarLocked($locked, $admin, 'Pengembalian stok karena servis dibatalkan Admin');

            $totalDpMasuk = (int) Pembayaran::query()
                ->where('servis_id', $locked->id)
                ->where('jenis', JenisPembayaran::Dp->value)
                ->sum('nominal');

            if ($totalDpMasuk > 0) {
                Pembayaran::create([
                    'servis_id' => $locked->id,
                    'jenis' => JenisPembayaran::Refund,
                    'nominal' => $totalDpMasuk,
                    'metode' => MetodePembayaran::Tunai,
                    'dicatat_oleh_id' => $admin->id,
                    'catatan' => 'Pengembalian penuh DP karena pembatalan oleh Admin',
                    'dibayar_at' => now(),
                ]);
            }

            return $this->transitionService->transition(
                $locked,
                TahapServis::Batal,
                $admin,
                $alasanBatal ?: 'Dibatalkan oleh Admin di tahap Persetujuan',
                function (Servis $s) use ($alasanBatal): void {
                    $s->keputusan_admin = StatusKeputusan::Tolak;
                    $s->dibatalkan_oleh = 'admin';
                    $s->alasan_batal = $alasanBatal ?: 'Dibatalkan oleh Admin';
                    $s->status_pembayaran = StatusPembayaran::Lunas;
                },
            );
        });
    }

    public function wakiliPelanggan(Servis $servis, User $admin): Servis
    {
        return DB::transaction(function () use ($servis): Servis {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Servis tidak berada di tahap Persetujuan.');
            }

            if ($locked->keputusan_admin !== StatusKeputusan::Setuju) {
                throw new DomainException('Admin harus menyetujui terlebih dahulu sebelum mewakili pelanggan.');
            }

            if ($locked->keputusan_pelanggan !== StatusKeputusan::Menunggu) {
                throw new DomainException('Keputusan pelanggan sudah ditetapkan sebelumnya.');
            }

            $locked->update([
                'keputusan_pelanggan' => StatusKeputusan::Setuju,
                'diwakilkan_admin' => true,
            ]);

            return $locked->fresh();
        });
    }

    public function keputusanPelanggan(Servis $servis, StatusKeputusan $keputusan, User $pelanggan, ?string $alasanBatal = null): Servis
    {
        return DB::transaction(function () use ($servis, $keputusan, $pelanggan, $alasanBatal): Servis {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Servis tidak berada di tahap Persetujuan.');
            }

            if ($locked->keputusan_pelanggan !== StatusKeputusan::Menunggu) {
                throw new DomainException('Keputusan Anda sudah dicatat sebelumnya.');
            }

            if ($keputusan === StatusKeputusan::Setuju) {
                $locked->update(['keputusan_pelanggan' => StatusKeputusan::Setuju]);

                return $locked->fresh();
            }

            if ($locked->status_pembayaran === StatusPembayaran::Dp) {
                throw new DomainException('Servis tidak dapat dibatalkan setelah DP dibayarkan.');
            }

            $this->kembalikanSemuaPartKeluarLocked($locked, $pelanggan, 'Pengembalian stok karena pembatalan oleh Pelanggan');

            return $this->transitionService->transition(
                $locked,
                TahapServis::Batal,
                $pelanggan,
                $alasanBatal ?: 'Ditolak oleh Pelanggan',
                function (Servis $s) use ($alasanBatal): void {
                    $s->keputusan_pelanggan = StatusKeputusan::Tolak;
                    $s->dibatalkan_oleh = 'pelanggan';
                    $s->alasan_batal = $alasanBatal ?: 'Ditolak oleh Pelanggan';
                    if (! $s->ada_biaya_diagnosa || $s->biaya_diagnosa === 0) {
                        $s->status_pembayaran = StatusPembayaran::Lunas;
                    }
                },
            );
        });
    }

    public function catatDp(Servis $servis, MetodePembayaran $metode, User $admin, ?string $catatan = null): Pembayaran
    {
        return DB::transaction(function () use ($servis, $metode, $admin, $catatan): Pembayaran {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Pembayaran DP hanya dapat dicatat pada tahap Persetujuan.');
            }

            if ($locked->keputusan_admin !== StatusKeputusan::Setuju) {
                throw new DomainException('Admin harus menyetujui terlebih dahulu sebelum mencatat DP.');
            }

            if (! $locked->wajib_dp || $locked->nominal_dp <= 0) {
                throw new DomainException('Servis ini tidak mewajibkan pembayaran DP.');
            }

            if ($locked->status_pembayaran !== StatusPembayaran::BelumDibayar) {
                throw new DomainException('DP untuk servis ini sudah tercatat.');
            }

            $pembayaran = Pembayaran::create([
                'servis_id' => $locked->id,
                'jenis' => JenisPembayaran::Dp,
                'nominal' => $locked->nominal_dp,
                'metode' => $metode,
                'dicatat_oleh_id' => $admin->id,
                'catatan' => $catatan,
                'dibayar_at' => now(),
            ]);

            $locked->update(['status_pembayaran' => StatusPembayaran::Dp]);

            return $pembayaran;
        });
    }

    public function keluarkanStokPart(Servis $servis, ServisPart $servisPart, User $admin): ServisPart
    {
        return DB::transaction(function () use ($servis, $servisPart, $admin): ServisPart {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Pengembalian stok hanya dapat dilakukan selama servis masih di tahap Persetujuan.');
            }

            if ($lockedServis->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Pengeluaran stok part tahap persetujuan hanya dilakukan di tahap Persetujuan.');
            }

            if ($lockedServis->keputusan_admin !== StatusKeputusan::Setuju) {
                throw new DomainException('Admin harus menyetujui terlebih dahulu sebelum mengeluarkan stok.');
            }

            /** @var ServisPart $lockedPart */
            $lockedPart = ServisPart::query()
                ->whereKey($servisPart->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedPart->status_stok, [StatusStokPart::BelumDikeluarkan, StatusStokPart::Dikembalikan], true)) {
                throw new DomainException('Stok untuk sparepart ini sudah dikeluarkan.');
            }

            /** @var Sparepart $sparepart */
            $sparepart = Sparepart::query()->whereKey($lockedPart->sparepart_id)->lockForUpdate()->firstOrFail();

            if ($sparepart->stok < $lockedPart->jumlah) {
                throw new DomainException("Stok {$sparepart->nama} tidak mencukupi (tersedia {$sparepart->stok}, butuh {$lockedPart->jumlah}). Status: Menunggu Sparepart.");
            }

            $stokSebelum = $sparepart->stok;
            $stokSesudah = $stokSebelum - $lockedPart->jumlah;

            $sparepart->update(['stok' => $stokSesudah]);
            $lockedPart->update(['status_stok' => StatusStokPart::SudahDikeluarkan]);

            MutasiStok::create([
                'sparepart_id' => $sparepart->id,
                'servis_id' => $lockedServis->id,
                'jenis' => JenisMutasiStok::Keluar,
                'jumlah' => -$lockedPart->jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'user_id' => $admin->id,
                'catatan' => "Pengeluaran stok untuk {$lockedServis->kode_service}",
                'created_at' => now(),
            ]);

            return $lockedPart->fresh();
        });
    }

    public function kembalikanStokPart(Servis $servis, ServisPart $servisPart, User $admin): ServisPart
    {
        return DB::transaction(function () use ($servis, $servisPart, $admin): ServisPart {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Pengembalian stok hanya dapat dilakukan selama servis masih di tahap Persetujuan.');
            }

            /** @var ServisPart $lockedPart */
            $lockedPart = ServisPart::query()
                ->whereKey($servisPart->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPart->status_stok !== StatusStokPart::SudahDikeluarkan) {
                throw new DomainException('Hanya part yang sudah dikeluarkan yang dapat dikembalikan ke stok.');
            }

            /** @var Sparepart $sparepart */
            $sparepart = Sparepart::query()->whereKey($lockedPart->sparepart_id)->lockForUpdate()->firstOrFail();
            $stokSebelum = $sparepart->stok;
            $stokSesudah = $stokSebelum + $lockedPart->jumlah;

            $sparepart->update(['stok' => $stokSesudah]);
            $lockedPart->update(['status_stok' => StatusStokPart::Dikembalikan]);

            MutasiStok::create([
                'sparepart_id' => $sparepart->id,
                'servis_id' => $lockedServis->id,
                'jenis' => JenisMutasiStok::Kembali,
                'jumlah' => $lockedPart->jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'user_id' => $admin->id,
                'catatan' => "Pengembalian stok dari {$lockedServis->kode_service}",
                'created_at' => now(),
            ]);

            return $lockedPart->fresh();
        });
    }

    public function mulaiPerbaikan(Servis $servis, User $admin): Servis
    {
        return DB::transaction(function () use ($servis, $admin): Servis {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Persetujuan) {
                throw new DomainException('Servis tidak berada di tahap Persetujuan.');
            }

            if ($locked->keputusan_admin !== StatusKeputusan::Setuju || $locked->keputusan_pelanggan !== StatusKeputusan::Setuju) {
                throw new DomainException('Admin dan Pelanggan harus sama-sama menyetujui sebelum masuk Proses Perbaikan.');
            }

            if ($locked->wajib_dp && $locked->status_pembayaran !== StatusPembayaran::Dp) {
                throw new DomainException('DP wajib harus dibayarkan terlebih dahulu sebelum masuk Proses Perbaikan.');
            }

            $parts = ServisPart::query()
                ->where('servis_id', $locked->id)
                ->where('status_persetujuan', '!=', 'ditolak')
                ->lockForUpdate()
                ->get();

            if ($parts->isEmpty()) {
                throw new DomainException('Minimal satu sparepart harus tersedia.');
            }

            $belumKeluar = $parts->contains(fn (ServisPart $part) => $part->status_stok !== StatusStokPart::SudahDikeluarkan);
            if ($belumKeluar) {
                throw new DomainException('Seluruh sparepart harus berstatus Sudah Dikeluarkan sebelum masuk Proses Perbaikan.');
            }

            ServisPart::query()
                ->whereIn('id', $parts->pluck('id'))
                ->update(['status_persetujuan' => 'disetujui']);

            return $this->transitionService->transition(
                $locked,
                TahapServis::Perbaikan,
                $admin,
                'Masuk tahap Proses Perbaikan',
            );
        });
    }

    public function catatPelunasanBiayaDiagnosa(Servis $servis, MetodePembayaran $metode, User $admin, ?string $catatan = null): Pembayaran
    {
        return DB::transaction(function () use ($servis, $metode, $admin, $catatan): Pembayaran {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Batal || $locked->dibatalkan_oleh !== 'pelanggan') {
                throw new DomainException('Pelunasan biaya diagnosa hanya untuk servis yang dibatalkan oleh pelanggan.');
            }

            if (! $locked->ada_biaya_diagnosa || $locked->biaya_diagnosa <= 0) {
                throw new DomainException('Servis ini tidak memiliki tagihan biaya diagnosa.');
            }

            if ($locked->status_pembayaran !== StatusPembayaran::BelumDibayar) {
                throw new DomainException('Biaya diagnosa sudah dilunasi.');
            }

            $pembayaran = Pembayaran::create([
                'servis_id' => $locked->id,
                'jenis' => JenisPembayaran::BiayaDiagnosa,
                'nominal' => $locked->biaya_diagnosa,
                'metode' => $metode,
                'dicatat_oleh_id' => $admin->id,
                'catatan' => $catatan,
                'dibayar_at' => now(),
            ]);

            $locked->status_pembayaran = StatusPembayaran::Lunas;
            $this->komisiServisService->hitungDanBekukanBiayaDiagnosa($locked);
            $locked->save();

            return $pembayaran;
        });
    }

    private function kembalikanSemuaPartKeluarLocked(Servis $lockedServis, User $actor, string $catatan): void
    {
        $parts = ServisPart::query()
            ->where('servis_id', $lockedServis->id)
            ->where('status_stok', StatusStokPart::SudahDikeluarkan->value)
            ->lockForUpdate()
            ->get();

        foreach ($parts as $part) {
            /** @var Sparepart $sparepart */
            $sparepart = Sparepart::query()->whereKey($part->sparepart_id)->lockForUpdate()->firstOrFail();
            $stokSebelum = $sparepart->stok;
            $stokSesudah = $stokSebelum + $part->jumlah;

            $sparepart->update(['stok' => $stokSesudah]);
            $part->update(['status_stok' => StatusStokPart::Dikembalikan]);

            MutasiStok::create([
                'sparepart_id' => $sparepart->id,
                'servis_id' => $lockedServis->id,
                'jenis' => JenisMutasiStok::Kembali,
                'jumlah' => $part->jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'user_id' => $actor->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        }
    }
}
