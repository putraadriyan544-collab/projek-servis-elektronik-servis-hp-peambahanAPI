<?php

namespace App\Http\Requests\Admin;

use App\Models\PengaturanQris;
use Illuminate\Foundation\Http\FormRequest;

class UpsertQrisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $hasExistingImage = PengaturanQris::query()->whereNotNull('qris_path')->exists();

        return [
            'nama_pemilik' => ['required', 'string', 'max:100'],
            'qris_image' => [
                $hasExistingImage ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }
}
