<?php

namespace App\Http\Controllers\Api;

use App\Enums\TahapServis;
use App\Models\ServisTahapLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ServisTahapLogController extends BaseApiController
{
    protected string $modelClass = ServisTahapLog::class;

    protected array $with = ['servis', 'user'];

    protected string $resourceLabel = 'Log Tahap Servis';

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

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'servis_id' => ['required', 'integer', 'exists:servis,id'],
            'dari_tahap' => ['nullable', Rule::enum(TahapServis::class)],
            'ke_tahap' => ['required', Rule::enum(TahapServis::class)],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
            'created_at' => ['nullable', 'date'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'servis_id' => ['sometimes', 'required', 'integer', 'exists:servis,id'],
            'dari_tahap' => ['nullable', Rule::enum(TahapServis::class)],
            'ke_tahap' => ['sometimes', 'required', Rule::enum(TahapServis::class)],
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
            'created_at' => ['sometimes', 'date'],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        $validated['user_id'] = $request->user()?->id;
        $validated['created_at'] ??= now();

        return $validated;
    }
}
