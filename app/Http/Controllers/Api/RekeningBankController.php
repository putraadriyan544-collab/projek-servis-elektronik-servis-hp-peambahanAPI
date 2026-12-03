<?php

namespace App\Http\Controllers\Api;

use App\Models\RekeningBank;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class RekeningBankController extends BaseApiController
{
    protected string $modelClass = RekeningBank::class;

    protected array $with = ['updatedBy'];

    protected string $resourceLabel = 'Rekening Bank';

    protected function storeRules(): array
    {
        return [
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:50'],
            'nama_pemilik' => ['required', 'string', 'max:100'],
            'updated_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'nama_bank' => ['sometimes', 'required', 'string', 'max:100'],
            'nomor_rekening' => ['sometimes', 'required', 'string', 'max:50'],
            'nama_pemilik' => ['sometimes', 'required', 'string', 'max:100'],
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
