<?php

namespace App\Http\Requests\Admin;

use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;

class BatalKhususPartTambahanRequest extends FormRequest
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
            'alasan_batal' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }
}
