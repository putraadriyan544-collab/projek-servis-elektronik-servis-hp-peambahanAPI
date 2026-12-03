<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatusKeputusan;
use App\Enums\StatusStokPart;
use App\Models\ServisPart;
use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ServisPartController extends BaseApiController
{
    protected string $modelClass = ServisPart::class;

    protected array $with = ['servis', 'pengajuanPartTambahan', 'sparepart'];

    protected string $resourceLabel = 'Servis Part';

    protected function authorizeAction(Request $request, string $action, ?Model $record = null): void
    {
        $user = $request->user();

        if ($action === 'show') {
            Gate::forUser($user)->authorize('view', $record->servis);

            return;
        }

        if (in_array($action, ['store', 'update', 'destroy'], true)) {
            abort_unless($user?->hasRole('admin'), 403);
        }
    }

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        $this->scopeServisRelation($query, $request);
        if ($request->filled('servis_id')) {
            $query->where('servis_id', $request->integer('servis_id'));
        }

        if ($request->filled('status_stok')) {
            $query->where('status_stok', $request->string('status_stok')->toString());
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'servis_id' => ['required', 'integer', 'exists:servis,id'],
            'pengajuan_part_tambahan_id' => ['nullable', 'integer', 'exists:pengajuan_part_tambahans,id'],
            'sparepart_id' => ['required', 'integer', 'exists:spareparts,id'],
            'nama_part_snapshot' => ['nullable', 'string', 'max:150'],
            'harga_beli_snapshot' => ['nullable', 'integer', 'min:0'],
            'harga_jual_snapshot' => ['nullable', 'integer', 'min:0'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
            'is_tambahan' => ['nullable', 'boolean'],
            'status_persetujuan' => ['nullable', Rule::enum(StatusKeputusan::class)],
            'status_stok' => ['nullable', Rule::enum(StatusStokPart::class)],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'servis_id' => ['sometimes', 'required', 'integer', 'exists:servis,id'],
            'pengajuan_part_tambahan_id' => ['nullable', 'integer', 'exists:pengajuan_part_tambahans,id'],
            'sparepart_id' => ['sometimes', 'required', 'integer', 'exists:spareparts,id'],
            'nama_part_snapshot' => ['sometimes', 'required', 'string', 'max:150'],
            'harga_beli_snapshot' => ['sometimes', 'required', 'integer', 'min:0'],
            'harga_jual_snapshot' => ['sometimes', 'required', 'integer', 'min:0'],
            'jumlah' => ['sometimes', 'integer', 'min:1'],
            'is_tambahan' => ['sometimes', 'boolean'],
            'status_persetujuan' => ['sometimes', Rule::enum(StatusKeputusan::class)],
            'status_stok' => ['sometimes', Rule::enum(StatusStokPart::class)],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        $sparepart = Sparepart::findOrFail($validated['sparepart_id']);

        $validated['nama_part_snapshot'] ??= $sparepart->nama;
        $validated['harga_beli_snapshot'] ??= $sparepart->harga_beli;
        $validated['harga_jual_snapshot'] ??= $sparepart->harga_jual;

        return $validated;
    }
}
