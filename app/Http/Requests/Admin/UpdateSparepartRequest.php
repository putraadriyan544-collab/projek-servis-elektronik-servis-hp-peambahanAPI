<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSparepartRequest extends FormRequest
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
            'nama' => ['sometimes', 'required', 'string', 'max:150', 'regex:/^[\p{L}0-9\s]+$/u'],
            'harga_beli' => ['required', 'integer', 'min:0'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['sometimes', 'required', 'integer', 'min:0'],
            'tipe_hp_ids' => ['sometimes', 'required', 'array', 'min:1'],
            'tipe_hp_ids.*' => ['integer', 'exists:tipe_hps,id'],
            'catatan_harga' => ['nullable', 'string', 'max:255', 'regex:/^[\p{L}0-9\s]+$/u'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama sparepart wajib diisi dan tidak boleh hanya spasi.',
            'nama.regex' => 'Nama sparepart tidak boleh mengandung simbol.',
            'catatan_harga.regex' => 'Catatan ubah harga tidak boleh mengandung simbol.',
        ];
    }
}
