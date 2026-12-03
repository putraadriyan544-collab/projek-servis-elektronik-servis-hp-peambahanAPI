<?php

namespace App\Http\Requests\Admin;

use App\Enums\JabatanTeknisi;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAkunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User $akun */
        $akun = $this->route('akun');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore($akun->id),
            ],
            'whatsapp' => [
                Rule::requiredIf(fn () => $akun->hasRole('pelanggan')),
                'nullable',
                'string',
                'max:30',
                'regex:/^[0-9+\-\s()]{8,20}$/',
            ],
            'jabatan' => [
                Rule::requiredIf(fn () => $akun->hasRole('teknisi')),
                'nullable',
                Rule::enum(JabatanTeknisi::class),
            ],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }
}
