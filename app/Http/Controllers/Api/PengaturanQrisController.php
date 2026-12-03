<?php

namespace App\Http\Controllers\Api;

use App\Models\PengaturanQris;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PengaturanQrisController extends BaseApiController
{
    protected string $modelClass = PengaturanQris::class;

    protected array $with = ['updatedBy'];

    protected string $resourceLabel = 'Pengaturan QRIS';

    protected function storeRules(): array
    {
        return [
            'nama_pemilik' => ['nullable', 'string', 'max:100'],
            'qris_path' => ['nullable', 'string', 'max:255'],
            'updated_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return $this->storeRules();
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        $validated['updated_by'] ??= $request->user()?->id;

        return $validated;
    }

    protected function prepareUpdateData(array $validated, Request $request, Model $record): array
    {
        $validated['updated_by'] ??= $request->user()?->id;

        return $validated;
    }
}
