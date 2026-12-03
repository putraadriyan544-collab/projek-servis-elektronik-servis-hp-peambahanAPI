<?php

namespace App\Http\Requests\Pelanggan;

use App\Enums\StatusKeputusan;
use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KeputusanPartTambahanPelangganRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        return $servis !== null && ($this->user()?->can('keputusanPelanggan', $servis) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'keputusan' => ['required', Rule::in([StatusKeputusan::Setuju->value, StatusKeputusan::Tolak->value])],
        ];
    }
}
