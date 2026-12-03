<?php

namespace App\Http\Controllers\Api;

use App\Enums\KategoriServis;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\PengaturanPersentase;
use App\Models\Servis;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServisController extends BaseApiController
{
    protected string $modelClass = Servis::class;

    protected array $with = ['pelanggan', 'teknisi', 'adminPenerima', 'tipeHp.merk.platform'];

    protected string $resourceLabel = 'Servis';

    protected function authorizeAction(Request $request, string $action, ?Model $record = null): void
    {
        $user = $request->user();

        match ($action) {
            'store' => Gate::forUser($user)->authorize('create', Servis::class),
            'show' => Gate::forUser($user)->authorize('view', $record),
            'update', 'destroy' => Gate::forUser($user)->authorize('kelolaAdmin', $record),
            default => null,
        };
    }

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        $user = $request->user();

        if (! $user?->hasRole('admin')) {
            if ($user?->hasRole('teknisi')) {
                $query->where('teknisi_id', $user->id);
            } elseif ($user?->hasRole('pelanggan')) {
                $query->where('pelanggan_id', $user->id);
            } else {
                return $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('tahap')) {
            $query->where('tahap', $request->string('tahap')->toString());
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->string('status_pembayaran')->toString());
        }

        if ($request->filled('pelanggan_id')) {
            $query->where('pelanggan_id', $request->integer('pelanggan_id'));
        }

        if ($request->filled('teknisi_id')) {
            $query->where('teknisi_id', $request->integer('teknisi_id'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function (Builder $q) use ($search): void {
                $q->where('kode_service', 'like', "%{$search}%")
                    ->orWhere('keluhan', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'kode_service' => ['nullable', 'string', 'max:30', 'unique:servis,kode_service'],
            'pelanggan_id' => ['required', 'integer', 'exists:users,id'],
            'teknisi_id' => ['required', 'integer', 'exists:users,id'],
            'admin_penerima_id' => ['nullable', 'integer', 'exists:users,id'],
            'tipe_hp_id' => ['required', 'integer', 'exists:tipe_hps,id'],
            'kategori' => ['required', Rule::enum(KategoriServis::class)],
            'keluhan' => ['required', 'string'],
            'kondisi_awal' => ['required', 'string'],
            'foto_awal_path' => ['nullable', 'string', 'max:255'],
            'catatan_admin' => ['nullable', 'string'],
            'estimasi_diagnosa_at' => ['required', 'date'],
            'estimasi_perbaikan_at' => ['required', 'date'],
            'estimasi_nominal' => ['nullable', 'string', 'max:120'],
            'tahap' => ['nullable', Rule::enum(TahapServis::class)],
            'status_pembayaran' => ['nullable', Rule::enum(StatusPembayaran::class)],
            'sedang_part_tambahan' => ['nullable', 'boolean'],
            'deskripsi_diagnosa' => ['nullable', 'string'],
            'foto_diagnosa_paths' => ['nullable', 'array'],
            'foto_diagnosa_paths.*' => ['string', 'max:255'],
            'wajib_dp' => ['nullable', 'boolean'],
            'nominal_dp' => ['nullable', 'integer', 'min:0'],
            'ada_biaya_diagnosa' => ['nullable', 'boolean'],
            'biaya_diagnosa' => ['nullable', 'integer', 'min:0'],
            'garansi_nilai' => ['nullable', 'integer', 'min:0'],
            'garansi_satuan' => ['nullable', 'string', 'max:10'],
            'garansi_mulai_at' => ['nullable', 'date'],
            'keputusan_admin' => ['nullable', Rule::enum(StatusKeputusan::class)],
            'keputusan_pelanggan' => ['nullable', Rule::enum(StatusKeputusan::class)],
            'diwakilkan_admin' => ['nullable', 'boolean'],
            'alasan_batal' => ['nullable', 'string'],
            'dibatalkan_oleh' => ['nullable', 'string', 'max:20'],
            'persentase_jasa_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'komisi_teknisi_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'komisi_layanan_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'kr_teknisi_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'kr_layanan_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'kb_teknisi_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'kb_layanan_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'kk_teknisi_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'kk_layanan_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'total_part_jual' => ['nullable', 'integer', 'min:0'],
            'total_part_modal' => ['nullable', 'integer', 'min:0'],
            'biaya_jasa' => ['nullable', 'integer', 'min:0'],
            'total_tagihan' => ['nullable', 'integer', 'min:0'],
            'komisi_teknisi_bruto' => ['nullable', 'integer', 'min:0'],
            'tanggungan_kerusakan_teknisi' => ['nullable', 'integer', 'min:0'],
            'potongan_sisa_lama' => ['nullable', 'integer', 'min:0'],
            'komisi_teknisi_diterima' => ['nullable', 'integer', 'min:0'],
            'sisa_potongan_baru' => ['nullable', 'integer', 'min:0'],
            'tanggungan_kerusakan_layanan' => ['nullable', 'integer', 'min:0'],
            'hasil_layanan' => ['nullable', 'integer'],
            'keuangan_dibekukan_at' => ['nullable', 'date'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'kode_service' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('servis', 'kode_service')->ignore($record->getKey())],
            'pelanggan_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'teknisi_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'admin_penerima_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'tipe_hp_id' => ['sometimes', 'required', 'integer', 'exists:tipe_hps,id'],
            'kategori' => ['sometimes', 'required', Rule::enum(KategoriServis::class)],
            'keluhan' => ['sometimes', 'required', 'string'],
            'kondisi_awal' => ['sometimes', 'required', 'string'],
            'foto_awal_path' => ['nullable', 'string', 'max:255'],
            'catatan_admin' => ['nullable', 'string'],
            'estimasi_diagnosa_at' => ['sometimes', 'required', 'date'],
            'estimasi_perbaikan_at' => ['sometimes', 'required', 'date'],
            'estimasi_nominal' => ['nullable', 'string', 'max:120'],
            'tahap' => ['sometimes', Rule::enum(TahapServis::class)],
            'status_pembayaran' => ['sometimes', Rule::enum(StatusPembayaran::class)],
            'sedang_part_tambahan' => ['sometimes', 'boolean'],
            'deskripsi_diagnosa' => ['nullable', 'string'],
            'foto_diagnosa_paths' => ['nullable', 'array'],
            'foto_diagnosa_paths.*' => ['string', 'max:255'],
            'wajib_dp' => ['sometimes', 'boolean'],
            'nominal_dp' => ['sometimes', 'integer', 'min:0'],
            'ada_biaya_diagnosa' => ['sometimes', 'boolean'],
            'biaya_diagnosa' => ['sometimes', 'integer', 'min:0'],
            'garansi_nilai' => ['nullable', 'integer', 'min:0'],
            'garansi_satuan' => ['nullable', 'string', 'max:10'],
            'garansi_mulai_at' => ['nullable', 'date'],
            'keputusan_admin' => ['sometimes', Rule::enum(StatusKeputusan::class)],
            'keputusan_pelanggan' => ['sometimes', Rule::enum(StatusKeputusan::class)],
            'diwakilkan_admin' => ['sometimes', 'boolean'],
            'alasan_batal' => ['nullable', 'string'],
            'dibatalkan_oleh' => ['nullable', 'string', 'max:20'],
            'persentase_jasa_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'komisi_teknisi_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'komisi_layanan_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kr_teknisi_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kr_layanan_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kb_teknisi_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kb_layanan_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kk_teknisi_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kk_layanan_snapshot' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'total_part_jual' => ['sometimes', 'integer', 'min:0'],
            'total_part_modal' => ['sometimes', 'integer', 'min:0'],
            'biaya_jasa' => ['sometimes', 'integer', 'min:0'],
            'total_tagihan' => ['sometimes', 'integer', 'min:0'],
            'komisi_teknisi_bruto' => ['sometimes', 'integer', 'min:0'],
            'tanggungan_kerusakan_teknisi' => ['sometimes', 'integer', 'min:0'],
            'potongan_sisa_lama' => ['sometimes', 'integer', 'min:0'],
            'komisi_teknisi_diterima' => ['sometimes', 'integer', 'min:0'],
            'sisa_potongan_baru' => ['sometimes', 'integer', 'min:0'],
            'tanggungan_kerusakan_layanan' => ['sometimes', 'integer', 'min:0'],
            'hasil_layanan' => ['sometimes', 'integer'],
            'keuangan_dibekukan_at' => ['nullable', 'date'],
            'alasan_hapus' => ['nullable', 'string'],
            'dihapus_oleh_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        $validated['kode_service'] ??= 'SRV-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4));
        $validated['admin_penerima_id'] = $request->user()?->id;
        $validated['tahap'] ??= TahapServis::Diagnosa->value;

        $persentase = PengaturanPersentase::query()->latest('id')->first();

        $validated['persentase_jasa_snapshot'] ??= $persentase?->persentase_jasa ?? 35;
        $validated['komisi_teknisi_snapshot'] ??= $persentase?->komisi_teknisi ?? 75;
        $validated['komisi_layanan_snapshot'] ??= $persentase?->komisi_layanan ?? 25;
        $validated['kr_teknisi_snapshot'] ??= $persentase?->kr_teknisi ?? 20;
        $validated['kr_layanan_snapshot'] ??= $persentase?->kr_layanan ?? 80;
        $validated['kb_teknisi_snapshot'] ??= $persentase?->kb_teknisi ?? 50;
        $validated['kb_layanan_snapshot'] ??= $persentase?->kb_layanan ?? 50;
        $validated['kk_teknisi_snapshot'] ??= $persentase?->kk_teknisi ?? 0;
        $validated['kk_layanan_snapshot'] ??= $persentase?->kk_layanan ?? 100;

        return $validated;
    }
}
