<?php

namespace App\Services;

use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\PengaturanPersentase;
use App\Models\Servis;
use App\Models\ServisTahapLog;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class PenerimaanServisService
{
    public function __construct(
        private readonly KodeServiceGenerator $kodeGenerator,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array{servis: Servis, temporary_password: string|null}
     */
    public function create(array $data, User $admin, ?UploadedFile $fotoAwal = null): array
    {
        $fotoPath = null;

        if ($fotoAwal !== null) {
            $fotoPath = Storage::disk('local')->putFile('servis/awal', $fotoAwal);
        }

        return DB::transaction(function () use ($data, $admin, $fotoPath): array {
            $temporaryPassword = null;

            if ($data['pelanggan_mode'] === 'new') {
                Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);
                $temporaryPassword = $this->generateTemporaryPassword();

                $pelanggan = User::create([
                    'name' => $data['pelanggan_name'],
                    'email' => $data['pelanggan_email'],
                    'whatsapp' => $data['pelanggan_whatsapp'],
                    'password' => Hash::make($temporaryPassword),
                    'must_change_password' => true,
                ]);
                $pelanggan->assignRole('pelanggan');
                $pelangganId = $pelanggan->id;
            } else {
                $pelangganId = (int) $data['pelanggan_id'];
            }

            $pengaturan = PengaturanPersentase::query()->firstOrCreate([], [
                'persentase_jasa' => 35,
                'komisi_teknisi' => 75,
                'komisi_layanan' => 25,
                'kr_teknisi' => 20,
                'kr_layanan' => 80,
                'kb_teknisi' => 50,
                'kb_layanan' => 50,
                'kk_teknisi' => 0,
                'kk_layanan' => 100,
            ]);

            $servis = Servis::create([
                'kode_service' => $this->kodeGenerator->generate(),
                'pelanggan_id' => $pelangganId,
                'teknisi_id' => (int) $data['teknisi_id'],
                'admin_penerima_id' => $admin->id,
                'tipe_hp_id' => (int) $data['tipe_hp_id'],
                'kategori' => $data['kategori'],
                'keluhan' => $data['keluhan'],
                'kondisi_awal' => $data['kondisi_awal'],
                'foto_awal_path' => $fotoPath,
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'estimasi_diagnosa_at' => $data['estimasi_diagnosa_at'],
                'estimasi_perbaikan_at' => $data['estimasi_perbaikan_at'],
                'estimasi_nominal' => $data['estimasi_nominal'] ?? null,
                'tahap' => TahapServis::Diagnosa,
                'status_pembayaran' => StatusPembayaran::BelumDibayar,
                'sedang_part_tambahan' => false,
                'keputusan_admin' => StatusKeputusan::Menunggu,
                'keputusan_pelanggan' => StatusKeputusan::Menunggu,
                'diwakilkan_admin' => false,
                'persentase_jasa_snapshot' => $pengaturan->persentase_jasa,
                'komisi_teknisi_snapshot' => $pengaturan->komisi_teknisi,
                'komisi_layanan_snapshot' => $pengaturan->komisi_layanan,
                'kr_teknisi_snapshot' => $pengaturan->kr_teknisi,
                'kr_layanan_snapshot' => $pengaturan->kr_layanan,
                'kb_teknisi_snapshot' => $pengaturan->kb_teknisi,
                'kb_layanan_snapshot' => $pengaturan->kb_layanan,
                'kk_teknisi_snapshot' => $pengaturan->kk_teknisi,
                'kk_layanan_snapshot' => $pengaturan->kk_layanan,
            ]);

            ServisTahapLog::create([
                'servis_id' => $servis->id,
                'dari_tahap' => null,
                'ke_tahap' => TahapServis::Diagnosa,
                'user_id' => $admin->id,
                'catatan' => 'Penerimaan unit servis',
                'created_at' => now(),
            ]);

            return [
                'servis' => $servis,
                'temporary_password' => $temporaryPassword,
            ];
        });
    }

    public function resetPelangganTemporaryPassword(Servis $servis): string
    {
        $temporaryPassword = $this->generateTemporaryPassword();

        $servis->pelanggan->forceFill([
            'password' => Hash::make($temporaryPassword),
            'must_change_password' => true,
        ])->save();

        return $temporaryPassword;
    }

    private function generateTemporaryPassword(): string
    {
        return Str::password(10, letters: true, numbers: true, symbols: false);
    }
}
