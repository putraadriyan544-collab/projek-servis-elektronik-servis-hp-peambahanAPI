<x-teknisi-layout title="Diagnosa Teknisi — HidayahService">
    <x-slot name="header">
        <div>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">{{ $servis->kode_service }}</span>
            <h1 class="text-xl font-bold text-on-surface">
                Diagnosa Unit — {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }}
            </h1>
        </div>
        <x-status-badge variant="info" icon="troubleshoot" :label="$servis->tahap->label()" />
    </x-slot>

    @if ($errors->any())
        <div class="rounded-lg border border-error/30 bg-error-container px-4 py-3 text-sm text-on-error-container">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3 text-sm">
        <h2 class="text-base font-semibold text-on-surface">Informasi Penerimaan Unit</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Keluhan Pelanggan</span>
                <p class="mt-1 text-on-surface">{{ $servis->keluhan }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Kondisi Fisik Unit</span>
                <p class="mt-1 text-on-surface">{{ $servis->kondisi_awal }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Catatan Admin</span>
                <p class="mt-1 text-on-surface">{{ $servis->catatan_admin ?: '—' }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Foto Kondisi Awal</span>
                @if ($servis->foto_awal_path)
                    <p class="mt-1">
                        <a href="{{ route('servis.foto-awal', $servis) }}" target="_blank" class="text-xs font-semibold text-primary hover:underline">
                            Lihat Foto Kondisi Awal (Privat)
                        </a>
                    </p>
                @else
                    <p class="mt-1 text-xs text-on-surface-variant">Tidak ada foto awal</p>
                @endif
            </div>
        </div>
    </article>

    <form
        id="diagnosa-form"
        method="POST"
        action="{{ route('teknisi.servis.diagnosa.store', $servis) }}"
        enctype="multipart/form-data"
        novalidate
        data-confirm-title="Konfirmasi Hasil Diagnosa"
        data-confirm-message="Apakah Anda yakin hasil diagnosa, daftar sparepart, dan estimasi sudah benar? Data akan dikirim ke tahap berikutnya."
        data-confirm-button="Ya, Simpan Diagnosa"
        data-confirm-variant="primary"
        class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5"
        x-data="{
            rows: [{ sparepart_id: '', jumlah: 1 }],
            wajibDp: '{{ old('wajib_dp', '0') }}',
            adaBiayaDiagnosa: '{{ old('ada_biaya_diagnosa', '0') }}'
        }"
    >
        @csrf

        @if ($servis->sedang_part_tambahan)
            <div class="rounded-lg border border-warning/30 bg-warning-container px-4 py-3 text-xs text-on-warning-container">
                <strong>Mode Diagnosa Part Tambahan:</strong> Isi hanya sparepart tambahan yang diperlukan. Persetujuan awal, DP, biaya diagnosa awal, dan garansi awal tetap dipertahankan.
            </div>
        @endif

        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-on-surface">
                {{ $servis->sedang_part_tambahan ? 'Form Diagnosa Part Tambahan (Wajib Minimal 1 Sparepart)' : 'Form Hasil Diagnosa (Wajib Minimal 1 Sparepart)' }}
            </h2>
            <button
                type="button"
                @click="rows.push({ sparepart_id: '', jumlah: 1 })"
                class="px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-primary hover:bg-surface-low"
            >
                + Tambah Sparepart
            </button>
        </div>

        <div class="space-y-3" id="parts-rows-container">
            <template x-for="(row, idx) in rows" :key="idx">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end" data-part-row>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-on-surface">Sparepart (Harga Jual)</label>
                        <select :name="`parts[${idx}][sparepart_id]`" x-model="row.sparepart_id" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                            <option value="">-- Pilih Sparepart --</option>
                            @foreach ($spareparts as $part)
                                <option value="{{ $part->id }}">
                                    {{ $part->nama }} — Rp {{ number_format($part->harga_jual, 0, ',', '.') }} (Stok: {{ $part->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-on-surface">Jumlah</label>
                        <input :name="`parts[${idx}][jumlah]`" x-model="row.jumlah" type="number" min="1" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    </div>
                    <div>
                        <button
                            type="button"
                            x-show="rows.length > 1"
                            @click="rows.splice(idx, 1)"
                            class="px-3 py-2 rounded-lg border border-error/30 text-xs font-semibold text-error hover:bg-error-container"
                        >
                            Hapus Baris
                        </button>
                    </div>
                </div>
            </template>
            <p id="error-parts" class="text-xs text-error hidden" role="alert"></p>
        </div>

        <div>
            <label for="deskripsi_diagnosa" class="block text-xs font-semibold text-on-surface">Deskripsi Jujur & Kebutuhan Penggantian</label>
            <textarea id="deskripsi_diagnosa" name="deskripsi_diagnosa" rows="3" required aria-describedby="error-deskripsi_diagnosa" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('deskripsi_diagnosa') }}</textarea>
            <p id="error-deskripsi_diagnosa" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
        </div>

        <div>
            <label for="fotos" class="block text-xs font-semibold text-on-surface">Foto Hasil Diagnosa (Boleh Lebih dari 1, Opsional)</label>
            <input id="fotos" name="fotos[]" type="file" multiple accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" aria-describedby="error-fotos" class="mt-1 block w-full text-sm text-on-surface-variant">
            <p id="error-fotos" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
        </div>

        @unless ($servis->sedang_part_tambahan)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-on-surface">DP Wajib?</label>
                    <div class="flex gap-4 text-sm">
                        <label class="inline-flex items-center gap-2"><input type="radio" name="wajib_dp" value="1" x-model="wajibDp"> Ya</label>
                        <label class="inline-flex items-center gap-2"><input type="radio" name="wajib_dp" value="0" x-model="wajibDp"> Tidak</label>
                    </div>
                    <div x-show="wajibDp === '1'">
                        <label for="nominal_dp" class="block text-xs font-semibold text-on-surface">Nominal DP (Rp)</label>
                        <input id="nominal_dp" name="nominal_dp" type="number" min="1" value="{{ old('nominal_dp') }}" aria-describedby="error-nominal_dp" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                        <p id="error-nominal_dp" class="mt-1 text-xs text-error hidden" role="alert"></p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-on-surface">Ada Biaya Diagnosa (jika batal)?</label>
                    <div class="flex gap-4 text-sm">
                        <label class="inline-flex items-center gap-2"><input type="radio" name="ada_biaya_diagnosa" value="1" x-model="adaBiayaDiagnosa"> Ya</label>
                        <label class="inline-flex items-center gap-2"><input type="radio" name="ada_biaya_diagnosa" value="0" x-model="adaBiayaDiagnosa"> Tidak</label>
                    </div>
                    <div x-show="adaBiayaDiagnosa === '1'">
                        <label for="biaya_diagnosa" class="block text-xs font-semibold text-on-surface">Nominal Biaya Diagnosa (Rp)</label>
                        <input id="biaya_diagnosa" name="biaya_diagnosa" type="number" min="1" value="{{ old('biaya_diagnosa') }}" aria-describedby="error-biaya_diagnosa" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                        <p id="error-biaya_diagnosa" class="mt-1 text-xs text-error hidden" role="alert"></p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="garansi_nilai" class="block text-xs font-semibold text-on-surface">Masa Garansi</label>
                    <input id="garansi_nilai" name="garansi_nilai" type="number" min="0" step="1" value="{{ old('garansi_nilai', 30) }}" required aria-describedby="error-garansi_nilai" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <p id="error-garansi_nilai" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
                <div>
                    <label for="garansi_satuan" class="block text-xs font-semibold text-on-surface">Satuan Garansi</label>
                    <select id="garansi_satuan" name="garansi_satuan" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        <option value="hari" @selected(old('garansi_satuan') === 'hari')>Hari</option>
                        <option value="bulan" @selected(old('garansi_satuan') === 'bulan')>Bulan</option>
                    </select>
                </div>
            </div>
        @endunless

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                Konfirmasi Diagnosa
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('diagnosa-form');
            if (!form) {
                return;
            }

            const deskripsiInput = document.getElementById('deskripsi_diagnosa');
            const deskripsiError = document.getElementById('error-deskripsi_diagnosa');
            const fotosInput = document.getElementById('fotos');
            const fotosError = document.getElementById('error-fotos');
            const garansiInput = document.getElementById('garansi_nilai');
            const garansiError = document.getElementById('error-garansi_nilai');
            const nominalDpInput = document.getElementById('nominal_dp');
            const nominalDpError = document.getElementById('error-nominal_dp');
            const biayaDiagnosaInput = document.getElementById('biaya_diagnosa');
            const biayaDiagnosaError = document.getElementById('error-biaya_diagnosa');
            const partsError = document.getElementById('error-parts');

            function setFieldError(input, errorEl, message, isFile = false) {
                if (!errorEl) {
                    return;
                }
                if (message) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                    if (input) {
                        input.setAttribute('aria-invalid', 'true');
                        if (!isFile) {
                            input.classList.remove('border-outline-variant');
                            input.classList.add('border-error');
                        }
                    }
                } else {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    if (input) {
                        input.setAttribute('aria-invalid', 'false');
                        if (!isFile) {
                            input.classList.remove('border-error');
                            input.classList.add('border-outline-variant');
                        }
                    }
                }
            }

            function validateDeskripsi() {
                if (!deskripsiInput) {
                    return true;
                }
                const value = deskripsiInput.value;
                let msg = '';
                if (value.trim() === '') {
                    msg = 'Deskripsi jujur & kebutuhan penggantian wajib diisi dan tidak boleh hanya spasi.';
                } else if (/[^\p{L}0-9\s]/u.test(value)) {
                    msg = 'Deskripsi jujur & kebutuhan penggantian tidak boleh mengandung simbol.';
                }
                setFieldError(deskripsiInput, deskripsiError, msg);
                return msg === '';
            }

            function validateFotos() {
                if (!fotosInput || !fotosInput.files || fotosInput.files.length === 0) {
                    setFieldError(fotosInput, fotosError, '', true);
                    return true;
                }

                const files = Array.from(fotosInput.files);
                if (files.length > 5) {
                    setFieldError(fotosInput, fotosError, 'Maksimal 5 foto hasil diagnosa yang dapat diunggah.', true);
                    return false;
                }

                const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                const allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

                for (const file of files) {
                    const fileName = (file.name || '').toLowerCase();
                    const ext = fileName.includes('.') ? fileName.split('.').pop() : '';
                    const fileType = (file.type || '').toLowerCase();

                    if (!allowedExtensions.includes(ext) || (fileType !== '' && !allowedMimeTypes.includes(fileType))) {
                        setFieldError(
                            fotosInput,
                            fotosError,
                            'Foto hasil diagnosa hanya boleh berformat foto (JPG, JPEG, PNG, atau WEBP), tidak boleh format lain.',
                            true
                        );
                        return false;
                    }
                }

                setFieldError(fotosInput, fotosError, '', true);
                return true;
            }

            function validateGaransi() {
                if (!garansiInput) {
                    return true;
                }
                const value = garansiInput.value;
                let msg = '';
                if (garansiInput.validity && garansiInput.validity.badInput) {
                    msg = 'Masa garansi hanya boleh berisi angka bulat minimal 0 dan tidak boleh mengandung simbol.';
                } else if (value.trim() === '') {
                    msg = 'Masa garansi wajib diisi.';
                } else if (/[^0-9]/.test(value)) {
                    msg = 'Masa garansi tidak boleh bernilai di bawah 0 atau mengandung simbol.';
                } else if (Number(value) < 0) {
                    msg = 'Masa garansi tidak boleh bernilai di bawah 0.';
                }
                setFieldError(garansiInput, garansiError, msg);
                return msg === '';
            }

            function validateParts() {
                const selects = Array.from(form.querySelectorAll('select[name^="parts["]'));
                const qtyInputs = Array.from(form.querySelectorAll('input[name^="parts["][name$="[jumlah]"]'));
                let valid = selects.length > 0;
                let msg = '';

                selects.forEach(function (sel, i) {
                    const qtyInput = qtyInputs[i];
                    if (sel.value.trim() === '') {
                        valid = false;
                        msg = 'Semua baris sparepart wajib dipilih.';
                        sel.classList.remove('border-outline-variant');
                        sel.classList.add('border-error');
                    } else {
                        sel.classList.remove('border-error');
                        sel.classList.add('border-outline-variant');
                    }

                    if (qtyInput) {
                        const qty = Number(qtyInput.value);
                        if (qtyInput.value.trim() === '' || !Number.isInteger(qty) || qty < 1) {
                            valid = false;
                            if (!msg) {
                                msg = 'Jumlah setiap sparepart minimal 1.';
                            }
                            qtyInput.classList.remove('border-outline-variant');
                            qtyInput.classList.add('border-error');
                        } else {
                            qtyInput.classList.remove('border-error');
                            qtyInput.classList.add('border-outline-variant');
                        }
                    }
                });

                setFieldError(null, partsError, valid ? '' : msg);
                return valid;
            }

            function validateConditionalAmount(radioName, input, errorEl, label) {
                const checked = form.querySelector(`input[name="${radioName}"]:checked`);
                if (!checked || checked.value !== '1' || !input) {
                    setFieldError(input, errorEl, '');
                    return true;
                }
                const val = Number(input.value);
                if (input.value.trim() === '' || !Number.isInteger(val) || val < 1) {
                    setFieldError(input, errorEl, `${label} wajib diisi dengan angka lebih dari 0.`);
                    return false;
                }
                setFieldError(input, errorEl, '');
                return true;
            }

            if (deskripsiInput) {
                deskripsiInput.addEventListener('blur', function () {
                    deskripsiInput.dataset.touched = 'true';
                    validateDeskripsi();
                });
                deskripsiInput.addEventListener('input', function () {
                    const spaceOnly = deskripsiInput.value.length > 0 && deskripsiInput.value.trim() === '';
                    const hasSymbol = /[^\p{L}0-9\s]/u.test(deskripsiInput.value);
                    if (spaceOnly || hasSymbol || deskripsiInput.dataset.touched === 'true') {
                        validateDeskripsi();
                    }
                });
            }

            if (fotosInput) {
                fotosInput.addEventListener('change', validateFotos);
            }

            if (garansiInput) {
                garansiInput.addEventListener('blur', function () {
                    garansiInput.dataset.touched = 'true';
                    validateGaransi();
                });
                garansiInput.addEventListener('input', function () {
                    const bad = (garansiInput.validity && garansiInput.validity.badInput) || /[^0-9]/.test(garansiInput.value) || Number(garansiInput.value) < 0;
                    if (bad || garansiInput.dataset.touched === 'true') {
                        validateGaransi();
                    }
                });
            }

            form.addEventListener('submit', function (event) {
                if (deskripsiInput) deskripsiInput.dataset.touched = 'true';
                if (garansiInput) garansiInput.dataset.touched = 'true';

                const partsOk = validateParts();
                const deskripsiOk = validateDeskripsi();
                const fotosOk = validateFotos();
                const garansiOk = validateGaransi();
                const dpOk = validateConditionalAmount('wajib_dp', nominalDpInput, nominalDpError, 'Nominal DP');
                const biayaOk = validateConditionalAmount('ada_biaya_diagnosa', biayaDiagnosaInput, biayaDiagnosaError, 'Nominal biaya diagnosa');

                if (!partsOk || !deskripsiOk || !fotosOk || !garansiOk || !dpOk || !biayaOk) {
                    event.preventDefault();
                    event.stopPropagation();
                    const firstInvalid = form.querySelector('[aria-invalid="true"], .border-error');
                    if (firstInvalid && typeof firstInvalid.focus === 'function') {
                        firstInvalid.focus();
                    }
                }
            });
        });
    </script>
</x-teknisi-layout>
