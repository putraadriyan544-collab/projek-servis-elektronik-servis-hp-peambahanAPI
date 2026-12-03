<?php

namespace App\Http\Controllers\Api;

use App\Models\PengaturanLandingPage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PengaturanLandingPageController extends BaseApiController
{
    protected string $modelClass = PengaturanLandingPage::class;

    protected array $with = ['updatedBy'];

    protected string $resourceLabel = 'Pengaturan Landing Page';

    protected function storeRules(): array
    {
        return [
            'instagram_url' => ['nullable', 'url:http,https', 'max:255'],
            'tiktok_url' => ['nullable', 'url:http,https', 'max:255'],
            'whatsapp_url' => ['nullable', 'url:http,https', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'alamat_workshop' => ['nullable', 'string'],
            'hari_buka' => ['nullable', 'string', 'max:20'],
            'jam_buka' => ['nullable', 'string', 'max:10'],
            'hari_tutup' => ['nullable', 'string', 'max:20'],
            'jam_tutup' => ['nullable', 'string', 'max:10'],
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
