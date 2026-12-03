<?php

namespace App\Http\Controllers\Api;

use App\Models\Merk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MerkController extends BaseApiController
{
    protected string $modelClass = Merk::class;

    protected array $with = ['platform'];

    protected string $resourceLabel = 'Merk';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('platform_id')) {
            $query->where('platform_id', $request->integer('platform_id'));
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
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
            'platform_id' => ['required', 'integer', 'exists:platforms,id'],
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('merks', 'nama')->where('platform_id', request('platform_id')),
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        /** @var Merk $record */
        $platformId = request('platform_id', $record->platform_id);

        return [
            'platform_id' => ['sometimes', 'required', 'integer', 'exists:platforms,id'],
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('merks', 'nama')
                    ->where('platform_id', $platformId)
                    ->ignore($record->getKey()),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
