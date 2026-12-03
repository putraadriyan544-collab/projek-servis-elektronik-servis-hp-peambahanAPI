<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpsertOperasionalLandingRequest extends FormRequest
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
        $hariRules = ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'];

        return [
            'hari_buka' => $hariRules,
            'jam_buka' => ['required', 'date_format:H:i'],
            'hari_tutup' => $hariRules,
            'jam_tutup' => ['required', 'date_format:H:i'],
        ];
    }
}
