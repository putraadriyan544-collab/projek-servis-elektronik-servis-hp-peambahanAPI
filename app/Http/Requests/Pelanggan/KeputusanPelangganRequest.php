<?php

namespace App\Http\Requests\Pelanggan;

use App\Enums\StatusKeputusan;
use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KeputusanPelangganRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        if ($servis === null || ! $this->user()) {
            return false;
        }

        if ($this->input('keputusan') === StatusKeputusan::Tolak->value) {
            return $this->user()->can('batalPelanggan', $servis);
        }

        return $this->user()->can('keputusanPelanggan', $servis);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'keputusan' => ['required', Rule::in([StatusKeputusan::Setuju->value, StatusKeputusan::Tolak->value])],
            'alasan_batal' => ['nullable', 'string', 'max:500'],
        ];
    }
}
