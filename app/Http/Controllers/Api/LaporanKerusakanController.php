<?php

namespace App\Http\Controllers\Api;

use App\Enums\LabelKerusakan;
use App\Enums\StatusStokPart;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class LaporanKerusakanController extends BaseApiController
{
    protected string $modelClass = LaporanKerusakan::class;

    protected array $with = ['servis', 'servisPart', 'sparepart', 'teknisi', 'dilabeliOleh'];

    protected string $resourceLabel = 'Laporan Kerusakan';

    protected function authorizeAction(Request $request, string $action, ?Model $record = null): void
    {
        $user = $request->user();

        if ($action === 'show') {
            Gate::forUser($user)->authorize('view', $record->servis);
            abort_if($user?->hasRole('pelanggan') && ! $user?->hasRole('admin'), 403);

            return;
        }

        if ($action === 'store') {
            abort_unless($user?->hasAnyRole(['admin', 'teknisi']), 403);

            return;
        }

        if (in_array($action, ['update', 'destroy'], true)) {
            abort_unless($user?->hasRole('admin'), 403);
        }
    }

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        $user = $request->user();
        if ($user?->hasRole('pelanggan') && ! $user?->hasRole('admin')) {
            return $query->whereRaw('1 = 0');
        }

        $this->scopeServisRelation($query, $request);
        if ($request->filled('servis_id')) {
            $query->where('servis_id', $request->integer('servis_id'));
        }

        if ($request->filled('teknisi_id')) {
            $query->where('teknisi_id', $request->integer('teknisi_id'));
        }

        if ($request->filled('label')) {
            $query->where('label', $request->string('label')->toString());
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'servis_id' => ['required', 'integer', 'exists:servis,id'],
            'servis_part_id' => ['nullable', 'integer', 'exists:servis_parts,id'],
            'sparepart_id' => ['required', 'integer', 'exists:spareparts,id'],
            'teknisi_id' => ['nullable', 'integer', 'exists:users,id'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
            'harga_beli_snapshot' => ['nullable', 'integer', 'min:0'],
            'total_kerugian_modal' => ['nullable', 'integer', 'min:0'],
            'kronologi' => ['required', 'string'],
            'foto_path' => ['required', 'string', 'max:255'],
            'label' => ['nullable', Rule::enum(LabelKerusakan::class)],
            'persen_teknisi_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'persen_layanan_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'nominal_teknisi' => ['nullable', 'integer', 'min:0'],
            'nominal_layanan' => ['nullable', 'integer', 'min:0'],
            'status_penggantian' => ['nullable', Rule::enum(StatusStokPart::class)],
            'dilabeli_oleh_id' => ['nullable', 'integer', 'exists:users,id'],
            'dilabeli_at' => ['nullable', 'date'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'servis_id' => ['sometimes', 'required', 'integer', 'exists:servis,id'],
            'servis_part_id' => ['nullable', 'integer', 'exists:servis_parts,id'],
            'sparepart_id' => ['sometimes', 'required', 'integer', 'exists:spareparts,id'],
            'teknisi_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'jumlah' => ['sometimes', 'integer', 'min:1'],
            'harga_beli_snapshot' => ['sometimes', 'integer', 'min:0'],
            'total_kerugian_modal' => ['sometimes', 'integer', 'min:0'],
            'kronologi' => ['sometimes', 'required', 'string'],
            'foto_path' => ['sometimes', 'required', 'string', 'max:255'],
            'label' => ['nullable', Rule::enum(LabelKerusakan::class)],
            'persen_teknisi_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'persen_layanan_snapshot' => ['nullable', 'integer', 'min:0', 'max:100'],
            'nominal_teknisi' => ['sometimes', 'integer', 'min:0'],
            'nominal_layanan' => ['sometimes', 'integer', 'min:0'],
            'status_penggantian' => ['sometimes', Rule::enum(StatusStokPart::class)],
            'dilabeli_oleh_id' => ['nullable', 'integer', 'exists:users,id'],
            'dilabeli_at' => ['nullable', 'date'],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        $user = $request->user();
        if (! $user?->hasRole('admin')) {
            $servis = Servis::findOrFail($validated['servis_id']);
            abort_unless($servis->teknisi_id === $user?->id, 403);
            $validated['teknisi_id'] = $user?->id;
        } else {
            $validated['teknisi_id'] ??= $user?->id;
        }

        $sparepart = Sparepart::findOrFail($validated['sparepart_id']);
        $jumlah = (int) ($validated['jumlah'] ?? 1);
        $hargaBeli = (int) ($validated['harga_beli_snapshot'] ?? $sparepart->harga_beli);

        $validated['jumlah'] = $jumlah;
        $validated['harga_beli_snapshot'] = $hargaBeli;
        $validated['total_kerugian_modal'] ??= $hargaBeli * $jumlah;

        return $validated;
    }
}
