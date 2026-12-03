<?php

namespace App\Http\Controllers\Api;

use App\Enums\HasilQc;
use App\Models\QcRiwayat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QcRiwayatController extends BaseApiController
{
    protected string $modelClass = QcRiwayat::class;

    protected array $with = ['servis', 'teknisi'];

    protected string $resourceLabel = 'Riwayat QC';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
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
        $validated['teknisi_id'] ??= $request->user()?->id;
        $validated['diperiksa_at'] ??= now();
        $validated['created_at'] ??= now();

        return $validated;
    }
}
