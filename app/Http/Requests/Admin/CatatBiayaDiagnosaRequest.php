<?php

namespace App\Http\Requests\Admin;

use App\Enums\MetodePembayaran;
use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatatBiayaDiagnosaRequest extends FormRequest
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
            'metode' => ['required', Rule::enum(MetodePembayaran::class)],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }
}
