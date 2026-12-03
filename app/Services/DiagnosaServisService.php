<?php

namespace App\Services;

use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DiagnosaServisService
{
    public function __construct(
        private readonly ServisTransitionService $transitionService,
    ) {}

    /**
     * Hitung persentase dalam integer rupiah dengan pembulatan 0,5 ke atas.
     */
    public static function hitungPersentaseBulat(int $nominal, int $persen): int
    {
        return intdiv(($nominal * $persen) + 50, 100);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $fotos
     */
    public function konfirmasiDiagnosa(Servis $servis, array $data, User $teknisi, array $fotos = []): Servis
    {
        $fotoPaths = [];
        foreach ($fotos as $foto) {
            if ($foto instanceof UploadedFile) {
                $fotoPaths[] = Storage::disk('local')->putFile('servis/diagnosa', $foto);
            }
        }

        try {
            return $this->transitionService->transition(
                $servis,
                TahapServis::Persetujuan,
                $teknisi,
                $servis->sedang_part_tambahan ? 'Konfirmasi diagnosa part tambahan' : 'Konfirmasi hasil diagnosa',
                function (Servis $locked) use ($data, $teknisi, $fotoPaths): void {
                    if ($locked->teknisi_id !== $teknisi->id) {
                        throw new DomainException('Anda bukan teknisi yang ditugaskan pada servis ini.');
                    }

                    $partsInput = $data['parts'];
                    $sparepartIds = collect($partsInput)->pluck('sparepart_id')->all();
                    $spareparts = Sparepart::query()->whereIn('id', $sparepartIds)->get()->keyBy('id');

                    if ($locked->sedang_part_tambahan) {
                        $pengajuan = PengajuanPartTambahan::query()
                            ->where('servis_id', $locked->id)
                            ->where('status', 'diagnosa')
                            ->latest('id')
                            ->lockForUpdate()
                            ->firstOrFail();

                        foreach ($partsInput as $item) {
                            $sparepart = $spareparts->get((int) $item['sparepart_id']);
                            if (! $sparepart) {
                                throw new DomainException('Sparepart tidak ditemukan atau sudah diarsipkan.');
                            }

                            ServisPart::create([
                                'servis_id' => $locked->id,
                                'pengajuan_part_tambahan_id' => $pengajuan->id,
                                'sparepart_id' => $sparepart->id,
                                'nama_part_snapshot' => $sparepart->nama,
                                'harga_beli_snapshot' => $sparepart->harga_beli,
                                'harga_jual_snapshot' => $sparepart->harga_jual,
                                'jumlah' => (int) $item['jumlah'],
                                'is_tambahan' => true,
                                'status_persetujuan' => 'menunggu',
                                'status_stok' => StatusStokPart::BelumDikeluarkan,
                            ]);
                        }

                        $pengajuan->update(['status' => 'persetujuan']);

                        if ($fotoPaths !== []) {
                            $locked->foto_diagnosa_paths = array_values(array_merge($locked->foto_diagnosa_paths ?? [], $fotoPaths));
                        }

                        return;
                    }

                    $totalPartJual = 0;
                    foreach ($partsInput as $item) {
                        $sparepart = $spareparts->get((int) $item['sparepart_id']);
                        if (! $sparepart) {
                            throw new DomainException('Sparepart tidak ditemukan atau sudah diarsipkan.');
                        }

                        $jumlah = (int) $item['jumlah'];
                        $totalPartJual += $sparepart->harga_jual * $jumlah;

                        ServisPart::create([
                            'servis_id' => $locked->id,
                            'pengajuan_part_tambahan_id' => null,
                            'sparepart_id' => $sparepart->id,
                            'nama_part_snapshot' => $sparepart->nama,
                            'harga_beli_snapshot' => $sparepart->harga_beli,
                            'harga_jual_snapshot' => $sparepart->harga_jual,
                            'jumlah' => $jumlah,
                            'is_tambahan' => false,
                            'status_persetujuan' => 'menunggu',
                            'status_stok' => StatusStokPart::BelumDikeluarkan,
                        ]);
                    }

                    $wajibDp = (bool) ($data['wajib_dp'] ?? false);
                    $nominalDp = $wajibDp ? (int) ($data['nominal_dp'] ?? 0) : 0;
                    $jasa = self::hitungPersentaseBulat($totalPartJual, $locked->persentase_jasa_snapshot);
                    $totalTagihan = $totalPartJual + $jasa;

                    if ($wajibDp && ($nominalDp <= 0 || $nominalDp > $totalTagihan)) {
                        throw new DomainException('Nominal DP harus lebih dari 0 dan tidak melebihi total tagihan.');
                    }

                    $adaBiayaDiagnosa = (bool) ($data['ada_biaya_diagnosa'] ?? false);
                    $biayaDiagnosa = $adaBiayaDiagnosa ? (int) ($data['biaya_diagnosa'] ?? 0) : 0;

                    $locked->fill([
                        'deskripsi_diagnosa' => $data['deskripsi_diagnosa'],
                        'foto_diagnosa_paths' => $fotoPaths !== [] ? $fotoPaths : $locked->foto_diagnosa_paths,
                        'wajib_dp' => $wajibDp,
                        'nominal_dp' => $nominalDp,
                        'ada_biaya_diagnosa' => $adaBiayaDiagnosa,
                        'biaya_diagnosa' => $biayaDiagnosa,
                        'garansi_nilai' => (int) $data['garansi_nilai'],
                        'garansi_satuan' => $data['garansi_satuan'],
                    ]);
                },
            );
        } catch (\Throwable $e) {
            foreach ($fotoPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        }
    }

    public function hapusStruk(Servis $servis, User $admin, string $alasan): void
    {
        DB::transaction(function () use ($servis, $admin, $alasan): void {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();

            if (
                $locked->tahap !== TahapServis::Diagnosa
                || $locked->sedang_part_tambahan
                || $locked->pengajuanPartTambahans()->exists()
                || $locked->tahapLogs()->where('ke_tahap', TahapServis::Persetujuan->value)->exists()
            ) {
                throw new DomainException('Struk hanya dapat dihapus saat Diagnosa pertama sebelum pernah sampai Persetujuan.');
            }

            $locked->forceFill([
                'alasan_hapus' => $alasan,
                'dihapus_oleh_id' => $admin->id,
            ])->save();

            $locked->delete();
        });
    }
}
