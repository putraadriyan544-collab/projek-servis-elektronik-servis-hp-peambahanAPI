<?php

namespace App\Http\Requests\Teknisi;

use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;

class StorePartTambahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        return $servis !== null && ($this->user()?->can('perbaikan', $servis) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan kebutuhan part tambahan wajib diisi dan tidak boleh hanya spasi.',
            'alasan.min' => 'Alasan kebutuhan part tambahan minimal 5 karakter.',
        ];
    }
}
