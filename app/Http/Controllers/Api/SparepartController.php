<?php

namespace App\Http\Controllers\Api;

use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SparepartController extends BaseApiController
{
    protected string $modelClass = Sparepart::class;

    protected array $with = ['tipeHps'];

    protected string $resourceLabel = 'Sparepart';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('nama', 'like', "%{$search}%");
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stok', '<=', 'stok_minimum');
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:0'],
            'tipe_hp_ids' => ['nullable', 'array'],
            'tipe_hp_ids.*' => ['integer', 'exists:tipe_hps,id'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'nama' => ['sometimes', 'required', 'string', 'max:150'],
            'harga_beli' => ['sometimes', 'required', 'integer', 'min:0'],
            'harga_jual' => ['sometimes', 'required', 'integer', 'min:0'],
            'stok' => ['sometimes', 'integer', 'min:0'],
            'stok_minimum' => ['sometimes', 'integer', 'min:0'],
            'tipe_hp_ids' => ['nullable', 'array'],
            'tipe_hp_ids.*' => ['integer', 'exists:tipe_hps,id'],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        unset($validated['tipe_hp_ids']);

        return $validated;
    }

    protected function prepareUpdateData(array $validated, Request $request, Model $record): array
    {
        unset($validated['tipe_hp_ids']);

        return $validated;
    }

    protected function afterSave(Model $record, array $validated, Request $request): void
    {
        /** @var Sparepart $record */
        if (array_key_exists('tipe_hp_ids', $validated)) {
            $record->tipeHps()->sync($validated['tipe_hp_ids'] ?? []);
        }
    }
}
