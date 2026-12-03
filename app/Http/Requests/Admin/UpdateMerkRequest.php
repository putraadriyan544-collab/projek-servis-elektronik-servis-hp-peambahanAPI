<?php

namespace App\Http\Requests\Admin;

use App\Models\Merk;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMerkRequest extends FormRequest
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
        /** @var Merk $merk */
        $merk = $this->route('merk');

        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\p{L}\s]+$/u',
                Rule::unique('merks', 'nama')
                    ->where('platform_id', $merk->platform_id)
                    ->ignore($merk->id),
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
