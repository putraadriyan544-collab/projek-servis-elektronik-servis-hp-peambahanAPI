<?php

namespace App\Http\Requests\Admin;

use App\Enums\JabatanTeknisi;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAkunRequest extends FormRequest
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
        return [
            'role' => ['required', Rule::in(['teknisi', 'pelanggan'])],
            'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'whatsapp' => [
                Rule::requiredIf(fn () => $this->input('role') === 'pelanggan'),
                'nullable',
                'string',
                'max:13',
                'regex:/^[0-9]+$/',
            ],
            'jabatan' => [
                Rule::requiredIf(fn () => $this->input('role') === 'teknisi'),
                'nullable',
                Rule::enum(JabatanTeknisi::class),
            ],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi dan tidak boleh hanya spasi.',
            'name.regex' => 'Nama lengkap tidak boleh mengandung angka atau simbol.',
            'whatsapp.required' => 'No. WhatsApp wajib diisi untuk akun pelanggan.',
            'whatsapp.max' => 'No. WhatsApp maksimal 13 digit.',
            'whatsapp.regex' => 'No. WhatsApp hanya boleh berisi angka tanpa huruf, simbol, atau spasi.',
        ];
    }
}
