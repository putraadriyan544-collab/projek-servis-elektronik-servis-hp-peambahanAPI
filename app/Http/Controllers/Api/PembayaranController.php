<?php

namespace App\Http\Controllers\Api;

use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PembayaranController extends BaseApiController
{
    protected string $modelClass = Pembayaran::class;

    protected array $with = ['servis', 'dicatatOleh'];

    protected string $resourceLabel = 'Pembayaran';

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

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->string('jenis')->toString());
        }

        if ($request->filled('metode')) {
            $query->where('metode', $request->string('metode')->toString());
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'servis_id' => ['required', 'integer', 'exists:servis,id'],
            'jenis' => ['required', Rule::enum(JenisPembayaran::class)],
            'nominal' => ['required', 'integer', 'min:0'],
            'metode' => ['required', Rule::enum(MetodePembayaran::class)],
            'dicatat_oleh_id' => ['nullable', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
            'dibayar_at' => ['nullable', 'date'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'servis_id' => ['sometimes', 'required', 'integer', 'exists:servis,id'],
            'jenis' => ['sometimes', 'required', Rule::enum(JenisPembayaran::class)],
            'nominal' => ['sometimes', 'required', 'integer', 'min:0'],
            'metode' => ['sometimes', 'required', Rule::enum(MetodePembayaran::class)],
            'dicatat_oleh_id' => ['sometimes', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
            'dibayar_at' => ['sometimes', 'date'],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        $validated['dicatat_oleh_id'] = $request->user()?->id;
        $validated['dibayar_at'] ??= now();

        return $validated;
    }
}
