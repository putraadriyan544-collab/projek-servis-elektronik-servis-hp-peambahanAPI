<?php

namespace App\Http\Controllers\Api;

use App\Enums\JabatanTeknisi;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends BaseApiController
{
    protected string $modelClass = User::class;

    protected array $with = ['roles'];

    protected string $resourceLabel = 'User';

    protected function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('role')) {
            $role = $request->string('role')->toString();
            $query->whereHas('roles', fn (Builder $q) => $q->where('name', $role));
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function (Builder $q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    protected function storeRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', Rule::enum(JabatanTeknisi::class)],
            'sisa_potongan' => ['nullable', 'integer', 'min:0'],
            'password' => ['required', 'string', 'min:6'],
            'must_change_password' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'role' => ['nullable', 'string', 'exists:roles,name'],
        ];
    }

    protected function updateRules(Model $record): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($record->getKey())],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', Rule::enum(JabatanTeknisi::class)],
            'sisa_potongan' => ['sometimes', 'integer', 'min:0'],
            'password' => ['nullable', 'string', 'min:6'],
            'must_change_password' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'role' => ['nullable', 'string', 'exists:roles,name'],
        ];
    }

    protected function prepareStoreData(array $validated, Request $request): array
    {
        unset($validated['role']);

        return $validated;
    }

    protected function prepareUpdateData(array $validated, Request $request, Model $record): array
    {
        unset($validated['role']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        return $validated;
    }

    protected function afterSave(Model $record, array $validated, Request $request): void
    {
        /** @var User $record */
        if (! empty($validated['role']) && $request->user()?->hasRole('admin')) {
            $record->syncRoles([$validated['role']]);
        }
    }
}
