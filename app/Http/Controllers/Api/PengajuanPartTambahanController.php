<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatusKeputusan;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PengajuanPartTambahanController extends BaseApiController
{
    protected string $modelClass = PengajuanPartTambahan::class;

    protected array $with = ['servis', 'teknisi', 'parts'];

    protected string $resourceLabel = 'Pengajuan Part Tambahan';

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

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'servis_id' => ['required', 'integer', 'exists:servis,id'],
            'teknisi_id' => ['nullable', 'integer', 'exists:users,id'],
            'alasan' => ['required', 'string'],
            'keputusan_admin' => ['nullable', Rule::enum(StatusKeputusan::class)],
            'keputusan_pelanggan' => ['nullable', Rule::enum(StatusKeputusan::class)],
            'diwakilkan_admin' => ['nullable', 'boolean'],
            'status' => ['nullable', 'string', 'max:30'],
            'alasan_batal' => ['nullable', 'string'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'servis_id' => ['sometimes', 'required', 'integer', 'exists:servis,id'],
            'teknisi_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'alasan' => ['sometimes', 'required', 'string'],
            'keputusan_admin' => ['sometimes', Rule::enum(StatusKeputusan::class)],
            'keputusan_pelanggan' => ['sometimes', Rule::enum(StatusKeputusan::class)],
            'diwakilkan_admin' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'string', 'max:30'],
            'alasan_batal' => ['nullable', 'string'],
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

        return $validated;
    }
}
