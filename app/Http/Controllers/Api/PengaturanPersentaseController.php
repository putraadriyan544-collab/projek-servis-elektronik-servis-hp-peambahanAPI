<?php

namespace App\Http\Controllers\Api;

use App\Models\PengaturanPersentase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PengaturanPersentaseController extends BaseApiController
{
    protected string $modelClass = PengaturanPersentase::class;

    protected array $with = ['updatedBy'];

    protected string $resourceLabel = 'Pengaturan Persentase';

    protected function storeRules(): array
    {
        return [
            'persentase_jasa' => ['required', 'integer', 'min:0', 'max:100'],
            'komisi_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'komisi_layanan' => ['required', 'integer', 'min:0', 'max:100'],
            'kr_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'kr_layanan' => ['required', 'integer', 'min:0', 'max:100'],
            'kb_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'kb_layanan' => ['required', 'integer', 'min:0', 'max:100'],
            'kk_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'kk_layanan' => ['required', 'integer', 'min:0', 'max:100'],
            'updated_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'persentase_jasa' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'komisi_teknisi' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'komisi_layanan' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kr_teknisi' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kr_layanan' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kb_teknisi' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kb_layanan' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kk_teknisi' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'kk_layanan' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'updated_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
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
