<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdatePengaturanPersentaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'persentase_jasa' => ['required', 'integer', 'min:0', 'max:100'],
            'komisi_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'komisi_layanan' => ['required', 'integer', 'min:0', 'max:100'],
            'kr_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'kr_layanan' => ['required', 'integer', 'min:0', 'max:100'],
            'kb_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'kb_layanan' => ['required', 'integer', 'min:0', 'max:100'],
            'kk_teknisi' => ['required', 'integer', 'min:0', 'max:100'],
            'kk_layanan' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $pairs = [
                    'komisi_teknisi' => [(int) $this->input('komisi_teknisi'), (int) $this->input('komisi_layanan'), 'Komisi teknisi + layanan harus berjumlah 100%.'],
                    'kr_teknisi' => [(int) $this->input('kr_teknisi'), (int) $this->input('kr_layanan'), 'Persentase KR teknisi + layanan harus berjumlah 100%.'],
                    'kb_teknisi' => [(int) $this->input('kb_teknisi'), (int) $this->input('kb_layanan'), 'Persentase KB teknisi + layanan harus berjumlah 100%.'],
                    'kk_teknisi' => [(int) $this->input('kk_teknisi'), (int) $this->input('kk_layanan'), 'Persentase KK teknisi + layanan harus berjumlah 100%.'],
                ];

                foreach ($pairs as $field => [$a, $b, $message]) {
                    if ($a + $b !== 100) {
                        $validator->errors()->add($field, $message);
                    }
                }
            },
        ];
    }
}
