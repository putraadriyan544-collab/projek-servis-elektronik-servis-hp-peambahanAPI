<?php

namespace App\Http\Controllers\Api;

use App\Models\Platform;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlatformController extends BaseApiController
{
    protected string $modelClass = Platform::class;

    protected string $resourceLabel = 'Platform';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('nama', 'like', "%{$search}%");
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:50', 'unique:platforms,nama'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'nama' => ['required', 'string', 'max:50', Rule::unique('platforms', 'nama')->ignore($record->getKey())],
        ];
    }
}
