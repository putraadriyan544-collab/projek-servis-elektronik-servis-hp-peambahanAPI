<?php

namespace App\Http\Requests\Teknisi;

use App\Models\Servis;
use App\Models\Sparepart;
use App\Services\DiagnosaServisService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDiagnosaRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');

        return $servis !== null && ($this->user()?->can('diagnosa', $servis) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Servis|null $servis */
        $servis = $this->route('servis');
        $isTambahan = $servis?->sedang_part_tambahan ?? false;

        return [
            'parts' => ['required', 'array', 'min:1'],
            'parts.*.sparepart_id' => ['required', 'integer', 'distinct', 'exists:spareparts,id'],
            'parts.*.jumlah' => ['required', 'integer', 'min:1'],
            'deskripsi_diagnosa' => ['required', 'string'],
            'fotos' => ['nullable', 'array', 'max:5'],
            'fotos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'wajib_dp' => [$isTambahan ? 'nullable' : 'required', 'boolean'],
            'nominal_dp' => ['nullable', 'integer', 'min:0'],
            'ada_biaya_diagnosa' => [$isTambahan ? 'nullable' : 'required', 'boolean'],
            'biaya_diagnosa' => ['nullable', 'integer', 'min:0'],
            'garansi_nilai' => [$isTambahan ? 'nullable' : 'required', 'integer', 'min:0'],
            'garansi_satuan' => [$isTambahan ? 'nullable' : 'required', Rule::in(['hari', 'bulan'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'deskripsi_diagnosa.required' => 'Deskripsi jujur & kebutuhan penggantian wajib diisi dan tidak boleh hanya spasi.',
            'fotos.max' => 'Maksimal 5 foto hasil diagnosa yang dapat diunggah.',
            'fotos.*.image' => 'Foto hasil diagnosa harus berupa file gambar.',
            'fotos.*.mimes' => 'Foto hasil diagnosa harus berformat JPG, JPEG, PNG, atau WEBP.',
            'garansi_nilai.required' => 'Masa garansi wajib diisi.',
            'garansi_nilai.integer' => 'Masa garansi harus berupa angka bulat tanpa simbol.',
            'garansi_nilai.min' => 'Masa garansi tidak boleh bernilai di bawah 0.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var Servis|null $servis */
                $servis = $this->route('servis');
                if ($servis === null || $servis->sedang_part_tambahan) {
                    return;
                }

                $wajibDp = $this->boolean('wajib_dp');
                $nominalDp = $this->integer('nominal_dp');

                if ($wajibDp) {
                    if ($nominalDp <= 0) {
                        $validator->errors()->add('nominal_dp', 'Nominal DP wajib lebih dari 0.');
                    } else {
                        $totalPartJual = $this->hitungTotalPartJual();
                        $jasa = DiagnosaServisService::hitungPersentaseBulat($totalPartJual, $servis->persentase_jasa_snapshot);
                        $totalTagihan = $totalPartJual + $jasa;

                        if ($totalTagihan > 0 && $nominalDp > $totalTagihan) {
                            $validator->errors()->add('nominal_dp', "Nominal DP tidak boleh melebihi total tagihan (Rp {$totalTagihan}).");
                        }
                    }
                }

                if ($this->boolean('ada_biaya_diagnosa') && $this->integer('biaya_diagnosa') <= 0) {
                    $validator->errors()->add('biaya_diagnosa', 'Nominal biaya diagnosa wajib lebih dari 0.');
                }
            },
        ];
    }

    private function hitungTotalPartJual(): int
    {
        $partsInput = $this->input('parts', []);
        if (! is_array($partsInput) || $partsInput === []) {
            return 0;
        }

        $ids = collect($partsInput)->pluck('sparepart_id')->filter()->all();
        $spareparts = Sparepart::query()->whereIn('id', $ids)->get()->keyBy('id');

        $total = 0;
        foreach ($partsInput as $item) {
            $id = (int) ($item['sparepart_id'] ?? 0);
            $qty = max(0, (int) ($item['jumlah'] ?? 0));
            $sparepart = $spareparts->get($id);
            if ($sparepart) {
                $total += $sparepart->harga_jual * $qty;
            }
        }

        return $total;
    }
}
