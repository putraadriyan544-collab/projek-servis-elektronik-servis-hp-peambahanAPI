<?php

namespace App\Http\Controllers\Api;

use App\Enums\HasilQc;
use App\Models\QcRiwayat;
use App\Models\Servis;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class QcRiwayatController extends BaseApiController
{
    protected string $modelClass = QcRiwayat::class;

    protected array $with = ['servis', 'teknisi'];

    protected string $resourceLabel = 'Riwayat QC';

    protected function authorizeAction(Request $request, string $action, ?Model $record = null): void
    {
        $user = $request->user();

        if ($action === 'show') {
            Gate::forUser($user)->authorize('view', $record->servis);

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
        $this->scopeServisRelation($query, $request);
        if ($request->filled('servis_id')) {
            $query->where('servis_id', $request->integer('servis_id'));
        }

        if ($request->filled('hasil')) {
            $query->where('hasil', $request->string('hasil')->toString());
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'servis_id' => ['required', 'integer', 'exists:servis,id'],
            'teknisi_id' => ['nullable', 'integer', 'exists:users,id'],
            'hasil' => ['required', Rule::enum(HasilQc::class)],
            'catatan' => ['nullable', 'string'],
            'diperiksa_at' => ['nullable', 'date'],
            'created_at' => ['nullable', 'date'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'servis_id' => ['sometimes', 'required', 'integer', 'exists:servis,id'],
            'teknisi_id' => ['sometimes', 'integer', 'exists:users,id'],
            'hasil' => ['sometimes', 'required', Rule::enum(HasilQc::class)],
            'catatan' => ['nullable', 'string'],
            'diperiksa_at' => ['sometimes', 'date'],
            'created_at' => ['sometimes', 'date'],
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

        $validated['diperiksa_at'] ??= now();
        $validated['created_at'] ??= now();

        return $validated;
    }
}
