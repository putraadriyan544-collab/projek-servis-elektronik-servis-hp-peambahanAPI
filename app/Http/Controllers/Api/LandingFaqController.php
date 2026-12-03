<?php

namespace App\Http\Controllers\Api;

use App\Models\LandingFaq;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LandingFaqController extends BaseApiController
{
    protected string $modelClass = LandingFaq::class;

    protected array $with = ['updatedBy'];

    protected string $resourceLabel = 'FAQ Landing Page';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function (Builder $q) use ($search): void {
                $q->where('pertanyaan', 'like', "%{$search}%")
                    ->orWhere('jawaban', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'pertanyaan' => ['required', 'string', 'max:255'],
            'jawaban' => ['required', 'string'],
            'updated_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'pertanyaan' => ['sometimes', 'required', 'string', 'max:255'],
            'jawaban' => ['sometimes', 'required', 'string'],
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
