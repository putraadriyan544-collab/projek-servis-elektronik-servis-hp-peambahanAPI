<?php

namespace App\Http\Controllers\Api;

use App\Models\TipeHp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipeHpController extends BaseApiController
{
    protected string $modelClass = TipeHp::class;

    protected array $with = ['merk.platform'];

    protected string $resourceLabel = 'Tipe HP';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('merk_id')) {
            $query->where('merk_id', $request->integer('merk_id'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('nama', 'like', "%{$search}%");
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'merk_id' => ['required', 'integer', 'exists:merks,id'],
            'nama' => [
                'required',
                'string',
                'max:120',
                Rule::unique('tipe_hps', 'nama')->where('merk_id', request('merk_id')),
            ],
        ];
    }

    protected function updateRules(Model $record): array
    {
        /** @var TipeHp $record */
        $merkId = request('merk_id', $record->merk_id);

        return [
            'merk_id' => ['sometimes', 'required', 'integer', 'exists:merks,id'],
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:120',
                Rule::unique('tipe_hps', 'nama')
                    ->where('merk_id', $merkId)
                    ->ignore($record->getKey()),
            ],
        ];
    }
}
