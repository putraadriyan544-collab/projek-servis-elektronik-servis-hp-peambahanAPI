<?php

namespace App\Http\Controllers\Api;

use App\Models\RiwayatHargaSparepart;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class RiwayatHargaSparepartController extends BaseApiController
{
    protected string $modelClass = RiwayatHargaSparepart::class;

    protected array $with = ['sparepart', 'user'];

    protected string $resourceLabel = 'Riwayat Harga Sparepart';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('sparepart_id')) {
            $query->where('sparepart_id', $request->integer('sparepart_id'));
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'sparepart_id' => ['required', 'integer', 'exists:spareparts,id'],
            'harga_beli_lama' => ['required', 'integer', 'min:0'],
            'harga_beli_baru' => ['required', 'integer', 'min:0'],
            'harga_jual_lama' => ['required', 'integer', 'min:0'],
            'harga_jual_baru' => ['required', 'integer', 'min:0'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'created_at' => ['nullable', 'date'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'sparepart_id' => ['sometimes', 'required', 'integer', 'exists:spareparts,id'],
            'harga_beli_lama' => ['sometimes', 'required', 'integer', 'min:0'],
            'harga_beli_baru' => ['sometimes', 'required', 'integer', 'min:0'],
            'harga_jual_lama' => ['sometimes', 'required', 'integer', 'min:0'],
            'harga_jual_baru' => ['sometimes', 'required', 'integer', 'min:0'],
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string', 'max:255'],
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
