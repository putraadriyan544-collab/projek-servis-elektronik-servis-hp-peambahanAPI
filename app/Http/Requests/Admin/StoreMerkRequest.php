<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMerkRequest extends FormRequest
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
            'platform_id' => ['required', 'integer', 'exists:platforms,id'],
            'nama' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\p{L}\s]+$/u',
                Rule::unique('merks', 'nama')->where('platform_id', $this->input('platform_id')),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama merk wajib diisi dan tidak boleh hanya spasi.',
            'nama.regex' => 'Nama merk hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka atau simbol).',
        ];
    }
}
