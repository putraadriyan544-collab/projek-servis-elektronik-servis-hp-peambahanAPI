<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTipeHpRequest extends FormRequest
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
            'merk_id' => ['required', 'integer', 'exists:merks,id'],
            'nama' => [
                'required',
                'string',
                'max:120',
                'regex:/^[\p{L}0-9\s]+$/u',
                Rule::unique('tipe_hps', 'nama')->where('merk_id', $this->input('merk_id')),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tipe HP wajib diisi dan tidak boleh hanya spasi.',
            'nama.regex' => 'Nama tipe HP hanya boleh berisi huruf, angka, dan spasi (tidak boleh mengandung simbol).',
        ];
    }
}
