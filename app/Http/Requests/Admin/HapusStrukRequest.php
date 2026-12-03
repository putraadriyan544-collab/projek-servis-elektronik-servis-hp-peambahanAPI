<?php

namespace App\Http\Requests\Admin;

use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;

class HapusStrukRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        return $servis !== null && ($this->user()?->can('softDeleteStruk', $servis) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alasan_hapus' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }
}
