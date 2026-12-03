<?php

namespace App\Http\Requests\Admin;

use App\Enums\KategoriServis;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreServisRequest extends FormRequest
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
            'tipe_hp_id' => ['required', 'integer', 'exists:tipe_hps,id'],
            'pelanggan_mode' => ['required', Rule::in(['existing', 'new'])],
            'pelanggan_id' => [
                Rule::requiredIf(fn () => $this->input('pelanggan_mode') === 'existing'),
                'nullable',
                'integer',
                'exists:users,id',
            ],
            'pelanggan_name' => [
                Rule::requiredIf(fn () => $this->input('pelanggan_mode') === 'new'),
                'nullable',
                'string',
                'max:255',
            ],
            'pelanggan_email' => [
                Rule::requiredIf(fn () => $this->input('pelanggan_mode') === 'new'),
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'pelanggan_whatsapp' => [
                Rule::requiredIf(fn () => $this->input('pelanggan_mode') === 'new'),
                'nullable',
                'string',
                'max:30',
                'regex:/^[0-9+\-\s()]{8,20}$/',
            ],
            'teknisi_id' => ['required', 'integer', 'exists:users,id'],
            'kategori' => ['required', Rule::enum(KategoriServis::class)],
            'keluhan' => ['required', 'string'],
            'kondisi_awal' => ['required', 'string'],
            'foto_awal' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan_admin' => ['nullable', 'string'],
            'estimasi_diagnosa_at' => ['required', 'date', 'after_or_equal:today'],
            'estimasi_perbaikan_at' => ['required', 'date', 'after_or_equal:today', 'after_or_equal:estimasi_diagnosa_at'],
            'estimasi_nominal' => ['nullable', 'string', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'foto_awal.image' => 'Foto kondisi awal harus berupa file gambar.',
            'foto_awal.mimes' => 'Foto kondisi awal harus berformat JPG, JPEG, PNG, atau WEBP.',
            'estimasi_diagnosa_at.after_or_equal' => 'Tanggal estimasi diagnosa tidak boleh tanggal lampau (minimal hari ini).',
            'estimasi_perbaikan_at.after_or_equal' => 'Tanggal estimasi perbaikan minimal hari ini dan tidak boleh lebih awal dari estimasi diagnosa.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('tipe_hp_id')) {
                    $tipe = TipeHp::with('merk')->find($this->integer('tipe_hp_id'));
                    if ($tipe && (! $tipe->merk || ! $tipe->merk->is_active)) {
                        $validator->errors()->add('tipe_hp_id', 'Merk HP yang dipilih sedang nonaktif.');
                    }
                }

                if ($this->input('pelanggan_mode') === 'existing' && $this->filled('pelanggan_id')) {
                    $pelanggan = User::find($this->integer('pelanggan_id'));
                    if ($pelanggan && (! $pelanggan->hasRole('pelanggan') || ! $pelanggan->is_active)) {
                        $validator->errors()->add('pelanggan_id', 'Akun pelanggan tidak valid atau sedang nonaktif.');
                    }
                }

                if ($this->filled('teknisi_id')) {
                    $teknisi = User::find($this->integer('teknisi_id'));
                    if ($teknisi && (! $teknisi->hasRole('teknisi') || ! $teknisi->is_active)) {
                        $validator->errors()->add('teknisi_id', 'Akun teknisi tidak valid atau sedang nonaktif.');
                    }
                }
            },
        ];
    }
}
