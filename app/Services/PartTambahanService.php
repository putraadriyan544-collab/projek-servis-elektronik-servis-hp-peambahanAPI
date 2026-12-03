<?php

namespace App\Services;

use App\Enums\JenisMutasiStok;
use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\LaporanKerusakan;
use App\Models\MutasiStok;
use App\Models\Pembayaran;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class PartTambahanService
{
    public function __construct(
        private readonly ServisTransitionService $transitionService,
    ) {}

    public function ajukanDariPerbaikan(Servis $servis, string $alasan, User $teknisi): PengajuanPartTambahan
    {
        return DB::transaction(function () use ($servis, $alasan, $teknisi): PengajuanPartTambahan {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if ($locked->tahap !== TahapServis::Perbaikan || $locked->teknisi_id !== $teknisi->id) {
                throw new DomainException('Part tambahan hanya dapat diajukan teknisi tugas pada tahap Perbaikan.');
            }

            if ($locked->sedang_part_tambahan) {
                throw new DomainException('Pengajuan part tambahan sedang berlangsung.');
            }

            $pengajuan = PengajuanPartTambahan::create([
                'servis_id' => $locked->id,
                'teknisi_id' => $teknisi->id,
                'alasan' => $alasan,
                'keputusan_admin' => StatusKeputusan::Menunggu,
                'keputusan_pelanggan' => StatusKeputusan::Menunggu,
                'diwakilkan_admin' => false,
                'status' => 'diagnosa',
            ]);

            $this->transitionService->transition(
                $locked,
                TahapServis::Diagnosa,
                $teknisi,
                "Pengajuan part tambahan: {$alasan}",
                function (Servis $s): void {
                    $s->sedang_part_tambahan = true;
                },
            );

            return $pengajuan;
        });
    }

    public function keputusanAdmin(Servis $servis, PengajuanPartTambahan $pengajuan, StatusKeputusan $keputusan): PengajuanPartTambahan
    {
        return DB::transaction(function () use ($servis, $pengajuan, $keputusan): PengajuanPartTambahan {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();
            /** @var PengajuanPartTambahan $lockedPengajuan */
            $lockedPengajuan = PengajuanPartTambahan::query()
                ->whereKey($pengajuan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Persetujuan || ! $lockedServis->sedang_part_tambahan || $lockedPengajuan->status !== 'persetujuan') {
                throw new DomainException('Pengajuan part tambahan tidak berada pada tahap Persetujuan.');
            }

            $lockedPengajuan->update(['keputusan_admin' => $keputusan]);

            return $lockedPengajuan->fresh();
        });
    }

    public function wakiliPelanggan(Servis $servis, PengajuanPartTambahan $pengajuan): PengajuanPartTambahan
    {
        return DB::transaction(function () use ($servis, $pengajuan): PengajuanPartTambahan {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();
            /** @var PengajuanPartTambahan $lockedPengajuan */
            $lockedPengajuan = PengajuanPartTambahan::query()
                ->whereKey($pengajuan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPengajuan->keputusan_admin !== StatusKeputusan::Setuju) {
                throw new DomainException('Admin harus menyetujui part tambahan sebelum mewakili pelanggan.');
            }

            if ($lockedPengajuan->keputusan_pelanggan !== StatusKeputusan::Menunggu) {
                throw new DomainException('Keputusan pelanggan untuk part tambahan sudah dicatat.');
            }

            $lockedPengajuan->update([
                'keputusan_pelanggan' => StatusKeputusan::Setuju,
                'diwakilkan_admin' => true,
            ]);

            return $lockedPengajuan->fresh();
        });
    }

    public function keputusanPelanggan(Servis $servis, PengajuanPartTambahan $pengajuan, StatusKeputusan $keputusan, User $pelanggan): PengajuanPartTambahan
    {
        return DB::transaction(function () use ($servis, $pengajuan, $keputusan, $pelanggan): PengajuanPartTambahan {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();
            if ($lockedServis->pelanggan_id !== $pelanggan->id) {
                throw new DomainException('Anda bukan pemilik servis ini.');
            }

            /** @var PengajuanPartTambahan $lockedPengajuan */
            $lockedPengajuan = PengajuanPartTambahan::query()
                ->whereKey($pengajuan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Persetujuan || ! $lockedServis->sedang_part_tambahan || $lockedPengajuan->status !== 'persetujuan') {
                throw new DomainException('Pengajuan part tambahan tidak berada pada tahap Persetujuan.');
            }

            if ($lockedPengajuan->keputusan_pelanggan !== StatusKeputusan::Menunggu) {
                throw new DomainException('Keputusan Anda untuk part tambahan sudah dicatat.');
            }

            $lockedPengajuan->update(['keputusan_pelanggan' => $keputusan]);

            return $lockedPengajuan->fresh();
        });
    }

    public function keluarkanStokPartTambahan(Servis $servis, ServisPart $part, User $admin): ServisPart
    {
        return DB::transaction(function () use ($servis, $part, $admin): ServisPart {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();
            /** @var ServisPart $lockedPart */
            $lockedPart = ServisPart::query()
                ->whereKey($part->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedPart->is_tambahan || ! $lockedPart->pengajuan_part_tambahan_id) {
                throw new DomainException('Part ini bukan part tambahan.');
            }

            $pengajuan = PengajuanPartTambahan::query()->whereKey($lockedPart->pengajuan_part_tambahan_id)->lockForUpdate()->firstOrFail();
            if ($pengajuan->keputusan_admin !== StatusKeputusan::Setuju || $pengajuan->keputusan_pelanggan !== StatusKeputusan::Setuju) {
                throw new DomainException('Part tambahan harus disetujui Admin dan Pelanggan sebelum stok dikeluarkan.');
            }

            if ($lockedPart->status_stok !== StatusStokPart::BelumDikeluarkan) {
                throw new DomainException('Stok part tambahan ini sudah dikeluarkan.');
            }

            /** @var Sparepart $sparepart */
            $sparepart = Sparepart::query()->whereKey($lockedPart->sparepart_id)->lockForUpdate()->firstOrFail();
            if ($sparepart->stok < $lockedPart->jumlah) {
                throw new DomainException("Stok {$sparepart->nama} tidak mencukupi.");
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
                'catatan' => "Pengeluaran stok part tambahan {$lockedServis->kode_service}",
                'created_at' => now(),
            ]);

            return $lockedPart->fresh();
        });
    }

    public function lanjutPerbaikan(Servis $servis, PengajuanPartTambahan $pengajuan, User $admin): Servis
    {
        return DB::transaction(function () use ($servis, $pengajuan, $admin): Servis {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();
            /** @var PengajuanPartTambahan $lockedPengajuan */
            $lockedPengajuan = PengajuanPartTambahan::query()
                ->whereKey($pengajuan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Persetujuan || ! $lockedServis->sedang_part_tambahan || $lockedPengajuan->status !== 'persetujuan') {
                throw new DomainException('Pengajuan part tambahan tidak siap dilanjutkan.');
            }

            $parts = ServisPart::query()
                ->where('pengajuan_part_tambahan_id', $lockedPengajuan->id)
                ->lockForUpdate()
                ->get();

            $keduanyaSetuju = $lockedPengajuan->keputusan_admin === StatusKeputusan::Setuju
                && $lockedPengajuan->keputusan_pelanggan === StatusKeputusan::Setuju;

            $adaPenolakan = $lockedPengajuan->keputusan_admin === StatusKeputusan::Tolak
                || $lockedPengajuan->keputusan_pelanggan === StatusKeputusan::Tolak;

            if (! $keduanyaSetuju && ! $adaPenolakan) {
                throw new DomainException('Keputusan Admin dan Pelanggan untuk part tambahan belum lengkap.');
            }

            if ($keduanyaSetuju) {
                $belumKeluar = $parts->contains(fn (ServisPart $p) => $p->status_stok !== StatusStokPart::SudahDikeluarkan);
                if ($belumKeluar) {
                    throw new DomainException('Semua stok part tambahan yang disetujui harus dikeluarkan terlebih dahulu.');
                }

                ServisPart::query()->whereIn('id', $parts->pluck('id'))->update(['status_persetujuan' => 'disetujui']);
                $lockedPengajuan->update(['status' => 'disetujui']);
                $catatan = 'Part tambahan disetujui dan kembali ke Proses Perbaikan';
            } else {
                ServisPart::query()->whereIn('id', $parts->pluck('id'))->update(['status_persetujuan' => 'ditolak']);
                $lockedPengajuan->update(['status' => 'ditolak_lanjut']);
                $catatan = 'Part tambahan ditolak, perbaikan dilanjutkan sesuai persetujuan awal';
            }

            return $this->transitionService->transition(
                $lockedServis,
                TahapServis::Perbaikan,
                $admin,
                $catatan,
                function (Servis $s): void {
                    $s->sedang_part_tambahan = false;
                },
            );
        });
    }

    public function batalkanKhusus(Servis $servis, PengajuanPartTambahan $pengajuan, User $admin, string $alasanBatal): Servis
    {
        return DB::transaction(function () use ($servis, $pengajuan, $admin, $alasanBatal): Servis {
            /** @var Servis $lockedServis */
            $lockedServis = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();
            /** @var PengajuanPartTambahan $lockedPengajuan */
            $lockedPengajuan = PengajuanPartTambahan::query()
                ->whereKey($pengajuan->id)
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedServis->tahap !== TahapServis::Persetujuan || ! $lockedServis->sedang_part_tambahan || $lockedPengajuan->status !== 'persetujuan') {
                throw new DomainException('Pembatalan khusus hanya berlaku saat persetujuan part tambahan.');
            }

            $adaPenolakan = $lockedPengajuan->keputusan_admin === StatusKeputusan::Tolak
                || $lockedPengajuan->keputusan_pelanggan === StatusKeputusan::Tolak;

            if (! $adaPenolakan) {
                throw new DomainException('Pembatalan khusus hanya dapat dilakukan jika part tambahan ditolak.');
            }

            // Cek semua laporan kerusakan sudah berlabel agar kerugian terhitung akurat
            $laporans = LaporanKerusakan::query()
                ->where('servis_id', $lockedServis->id)
                ->lockForUpdate()
                ->get();

            if ($laporans->contains(fn (LaporanKerusakan $l) => $l->label === null)) {
                throw new DomainException('Semua laporan kerusakan harus diberi label terlebih dahulu sebelum pembatalan khusus.');
            }

            // Refund DP penuh jika ada
            $totalDp = (int) Pembayaran::query()
                ->where('servis_id', $lockedServis->id)
                ->where('jenis', JenisPembayaran::Dp->value)
                ->sum('nominal');

            if ($totalDp > 0) {
                Pembayaran::create([
                    'servis_id' => $lockedServis->id,
                    'jenis' => JenisPembayaran::Refund,
                    'nominal' => $totalDp,
                    'metode' => MetodePembayaran::Tunai,
                    'dicatat_oleh_id' => $admin->id,
                    'catatan' => 'Pengembalian DP karena pembatalan khusus part tambahan',
                    'dibayar_at' => now(),
                ]);
            }

            // Kembalikan part yang sudah keluar dan masih layak ke stok
            $partsKeluar = ServisPart::query()
                ->where('servis_id', $lockedServis->id)
                ->where('status_stok', StatusStokPart::SudahDikeluarkan->value)
                ->lockForUpdate()
                ->get();

            foreach ($partsKeluar as $part) {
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
                    'user_id' => $admin->id,
                    'catatan' => "Pengembalian part pembatalan khusus {$lockedServis->kode_service}",
                    'created_at' => now(),
                ]);
            }

            // Catat kerugian teknisi ke sisa_potongan (tidak ada pendapatan/komisi)
            $tanggunganTeknisi = (int) $laporans->sum('nominal_teknisi');
            $tanggunganLayanan = (int) $laporans->sum('nominal_layanan');

            if ($tanggunganTeknisi > 0) {
                /** @var User $teknisi */
                $teknisi = User::query()->whereKey($lockedServis->teknisi_id)->lockForUpdate()->firstOrFail();
                $teknisi->increment('sisa_potongan', $tanggunganTeknisi);
            }

            $lockedPengajuan->update([
                'status' => 'dibatalkan_khusus',
                'alasan_batal' => $alasanBatal,
            ]);

            return $this->transitionService->transition(
                $lockedServis,
                TahapServis::Batal,
                $admin,
                "Pembatalan khusus part tambahan: {$alasanBatal}",
                function (Servis $s) use ($alasanBatal, $tanggunganTeknisi, $tanggunganLayanan): void {
                    $s->sedang_part_tambahan = false;
                    $s->dibatalkan_oleh = 'admin';
                    $s->alasan_batal = $alasanBatal;
                    $s->status_pembayaran = StatusPembayaran::Lunas;
                    $s->komisi_teknisi_bruto = 0;
                    $s->komisi_teknisi_diterima = 0;
                    $s->tanggungan_kerusakan_teknisi = $tanggunganTeknisi;
                    $s->tanggungan_kerusakan_layanan = $tanggunganLayanan;
                    $s->sisa_potongan_baru = $tanggunganTeknisi;
                    $s->hasil_layanan = -$tanggunganLayanan;
                    $s->keuangan_dibekukan_at = now();
                },
            );
        });
    }
}
