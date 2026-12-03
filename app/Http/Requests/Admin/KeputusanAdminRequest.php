<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusKeputusan;
use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KeputusanAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        return $servis !== null && ($this->user()?->can('kelolaAdmin', $servis) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'keputusan' => ['required', Rule::in([StatusKeputusan::Setuju->value, StatusKeputusan::Tolak->value])],
            'alasan_batal' => ['nullable', 'string', 'max:500', 'regex:/^[\p{L}0-9\s]+$/u'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'alasan_batal.regex' => 'Alasan pembatalan tidak boleh mengandung simbol.',
        ];
    }
}
