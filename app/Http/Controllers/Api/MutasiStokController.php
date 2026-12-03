<?php

namespace App\Http\Controllers\Api;

use App\Enums\JenisMutasiStok;
use App\Models\MutasiStok;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MutasiStokController extends BaseApiController
{
    protected string $modelClass = MutasiStok::class;

    protected array $with = ['sparepart', 'servis', 'user'];

    protected string $resourceLabel = 'Mutasi Stok';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('sparepart_id')) {
            $query->where('sparepart_id', $request->integer('sparepart_id'));
        }

        if ($request->filled('servis_id')) {
            $query->where('servis_id', $request->integer('servis_id'));
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->string('jenis')->toString());
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'sparepart_id' => ['required', 'integer', 'exists:spareparts,id'],
            'servis_id' => ['nullable', 'integer', 'exists:servis,id'],
            'jenis' => ['required', Rule::enum(JenisMutasiStok::class)],
            'jumlah' => ['required', 'integer'],
            'stok_sebelum' => ['required', 'integer', 'min:0'],
            'stok_sesudah' => ['required', 'integer', 'min:0'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
            'created_at' => ['nullable', 'date'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'sparepart_id' => ['sometimes', 'required', 'integer', 'exists:spareparts,id'],
            'servis_id' => ['nullable', 'integer', 'exists:servis,id'],
            'jenis' => ['sometimes', 'required', Rule::enum(JenisMutasiStok::class)],
            'jumlah' => ['sometimes', 'required', 'integer'],
            'stok_sebelum' => ['sometimes', 'required', 'integer', 'min:0'],
            'stok_sesudah' => ['sometimes', 'required', 'integer', 'min:0'],
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
            'created_at' => ['sometimes', 'date'],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        $validated['user_id'] ??= $request->user()?->id;
        $validated['created_at'] ??= now();

        return $validated;
    }
}
