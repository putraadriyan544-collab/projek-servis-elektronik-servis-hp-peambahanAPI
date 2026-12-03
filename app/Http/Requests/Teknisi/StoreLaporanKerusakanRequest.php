<?php

namespace App\Http\Requests\Teknisi;

use App\Models\Servis;
use Illuminate\Foundation\Http\FormRequest;

class StoreLaporanKerusakanRequest extends FormRequest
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
            'sparepart_id' => ['required', 'integer', 'exists:spareparts,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kronologi' => ['required', 'string', 'min:5'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jumlah.integer' => 'Jumlah sparepart harus berupa angka bulat tanpa simbol.',
            'jumlah.min' => 'Jumlah sparepart minimal 1.',
            'kronologi.required' => 'Kronologi kerusakan wajib diisi dan tidak boleh hanya spasi.',
            'kronologi.min' => 'Kronologi kerusakan minimal 5 karakter.',
            'foto.required' => 'Foto bukti kerusakan wajib diunggah.',
            'foto.image' => 'Foto bukti kerusakan harus berupa file gambar.',
            'foto.mimes' => 'Foto bukti kerusakan harus berformat JPG, JPEG, PNG, atau WEBP.',
        ];
    }
}
