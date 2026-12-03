<x-admin-layout title="Penerimaan Servis — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Penerimaan Servis Baru</h1>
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

    <form id="servis-create-form" method="POST" action="{{ route('admin.servis.store') }}" enctype="multipart/form-data" novalidate class="flex flex-col gap-6" x-data="{ pelangganMode: '{{ old('pelanggan_mode', 'existing') }}' }">
        @csrf

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">1. Identitas Perangkat HP (Hanya Merk Aktif)</h2>
            <div>
                <label for="tipe_hp_id" class="block text-xs font-semibold text-on-surface">Platform → Merk → Tipe HP</label>
                <select id="tipe_hp_id" name="tipe_hp_id" required aria-describedby="error-tipe_hp_id" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="">-- Pilih Tipe HP --</option>
                    @foreach ($platforms as $platform)
                        @foreach ($platform->merks as $merk)
                            <optgroup label="{{ $platform->nama }} — {{ $merk->nama }}">
                                @foreach ($merk->tipeHps as $tipe)
                                    <option value="{{ $tipe->id }}" @selected((string) old('tipe_hp_id') === (string) $tipe->id)>
                                        {{ $merk->nama }} {{ $tipe->nama }} ({{ $tipe->spareparts_count > 0 ? "{$tipe->spareparts_count} jenis part tersedia" : 'Belum ada part terdaftar' }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    @endforeach
                </select>
                <p id="error-tipe_hp_id" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">2. Data Pelanggan & Keluhan</h2>

            <div class="flex gap-4 text-sm">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="pelanggan_mode" value="existing" x-model="pelangganMode">
                    <span>Pilih Pelanggan Terdaftar</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="pelanggan_mode" value="new" x-model="pelangganMode">
                    <span>Tambah Pelanggan Baru (Otomatis Terpilih)</span>
                </label>
            </div>

            <div x-show="pelangganMode === 'existing'">
                <label for="pelanggan_id" class="block text-xs font-semibold text-on-surface">Pilih Pelanggan</label>
                <select id="pelanggan_id" name="pelanggan_id" aria-describedby="error-pelanggan_id" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" @selected((string) old('pelanggan_id') === (string) $pelanggan->id)>
                            {{ $pelanggan->name }} ({{ $pelanggan->email }} — {{ $pelanggan->whatsapp }})
                        </option>
                    @endforeach
                </select>
                <p id="error-pelanggan_id" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            </div>

            <div x-show="pelangganMode === 'new'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="pelanggan_name" class="block text-xs font-semibold text-on-surface">Nama Lengkap Pelanggan</label>
                    <input id="pelanggan_name" name="pelanggan_name" type="text" value="{{ old('pelanggan_name') }}" placeholder="Contoh: Dewi Lestari" aria-describedby="error-pelanggan_name" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <p id="error-pelanggan_name" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
                <div>
                    <label for="pelanggan_email" class="block text-xs font-semibold text-on-surface">Email Pelanggan</label>
                    <input id="pelanggan_email" name="pelanggan_email" type="email" value="{{ old('pelanggan_email') }}" placeholder="pelanggan@contoh.com" aria-describedby="error-pelanggan_email" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <p id="error-pelanggan_email" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
                <div>
                    <label for="pelanggan_whatsapp" class="block text-xs font-semibold text-on-surface">No. WhatsApp (Wajib)</label>
                    <input id="pelanggan_whatsapp" name="pelanggan_whatsapp" type="tel" value="{{ old('pelanggan_whatsapp') }}" placeholder="08xxxxxxxxxx" aria-describedby="error-pelanggan_whatsapp" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <p id="error-pelanggan_whatsapp" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
            </div>

            <div>
                <label for="keluhan" class="block text-xs font-semibold text-on-surface">Keluhan Pelanggan</label>
                <textarea id="keluhan" name="keluhan" rows="2" required aria-describedby="error-keluhan" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('keluhan') }}</textarea>
                <p id="error-keluhan" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            </div>
            <div>
                <label for="kondisi_awal" class="block text-xs font-semibold text-on-surface">Deskripsi Kondisi Fisik HP Saat Diterima</label>
                <textarea id="kondisi_awal" name="kondisi_awal" rows="2" required aria-describedby="error-kondisi_awal" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('kondisi_awal') }}</textarea>
                <p id="error-kondisi_awal" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            </div>
            <div>
                <label for="foto_awal" class="block text-xs font-semibold text-on-surface">Foto Kondisi Awal (Opsional, Privat)</label>
                <input id="foto_awal" name="foto_awal" type="file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" aria-describedby="error-foto_awal" class="mt-1 block w-full text-sm text-on-surface-variant">
                <p id="error-foto_awal" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">3. Penugasan Teknisi & Estimasi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="teknisi_id" class="block text-xs font-semibold text-on-surface">Pilih Teknisi (beserta Jabatan)</label>
                    <select id="teknisi_id" name="teknisi_id" required aria-describedby="error-teknisi_id" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach ($teknisis as $teknisi)
                            <option value="{{ $teknisi->id }}" @selected((string) old('teknisi_id') === (string) $teknisi->id)>
                                {{ $teknisi->name }} — {{ $teknisi->jabatan?->label() ?? 'Teknisi' }}
                            </option>
                        @endforeach
                    </select>
                    <p id="error-teknisi_id" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
                <div>
                    <label for="kategori" class="block text-xs font-semibold text-on-surface">Kategori Servis</label>
                    <select id="kategori" name="kategori" required aria-describedby="error-kategori" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->value }}" @selected(old('kategori') === $kategori->value)>{{ $kategori->label() }}</option>
                        @endforeach
                    </select>
                    <p id="error-kategori" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
                <div>
                    <label for="estimasi_diagnosa_at" class="block text-xs font-semibold text-on-surface">Tanggal Estimasi Diagnosa</label>
                    <input id="estimasi_diagnosa_at" name="estimasi_diagnosa_at" type="date" min="{{ now()->toDateString() }}" value="{{ old('estimasi_diagnosa_at', now()->addDay()->toDateString()) }}" required aria-describedby="error-estimasi_diagnosa_at" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <p id="error-estimasi_diagnosa_at" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
                <div>
                    <label for="estimasi_perbaikan_at" class="block text-xs font-semibold text-on-surface">Tanggal Estimasi Perbaikan</label>
                    <input id="estimasi_perbaikan_at" name="estimasi_perbaikan_at" type="date" min="{{ now()->toDateString() }}" value="{{ old('estimasi_perbaikan_at', now()->addDays(3)->toDateString()) }}" required aria-describedby="error-estimasi_perbaikan_at" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <p id="error-estimasi_perbaikan_at" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
                </div>
            </div>
            <div>
                <label for="estimasi_nominal" class="block text-xs font-semibold text-on-surface">Estimasi Nominal (Angka atau Rentang dengan -)</label>
                <input id="estimasi_nominal" name="estimasi_nominal" type="text" value="{{ old('estimasi_nominal') }}" placeholder="Contoh: 500000 atau 500000-900000" aria-describedby="error-estimasi_nominal" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                <p id="error-estimasi_nominal" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            </div>
            <div>
                <label for="catatan_admin" class="block text-xs font-semibold text-on-surface">Catatan untuk Teknisi</label>
                <textarea id="catatan_admin" name="catatan_admin" rows="2" aria-describedby="error-catatan_admin" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('catatan_admin') }}</textarea>
                <p id="error-catatan_admin" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            </div>
        </article>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.servis.index') }}" class="px-4 py-2.5 rounded-lg border border-outline-variant bg-white text-sm font-semibold text-on-surface hover:bg-surface-low">
                Kembali
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                Simpan Penerimaan & Buka Struk Awal
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('servis-create-form');
            if (!form) {
                return;
            }

            function getLocalTodayString() {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            const todayString = getLocalTodayString();
            const estimasiDiagnosaInput = document.getElementById('estimasi_diagnosa_at');
            const estimasiPerbaikanInput = document.getElementById('estimasi_perbaikan_at');
            if (estimasiDiagnosaInput) {
                estimasiDiagnosaInput.min = todayString;
            }
            if (estimasiPerbaikanInput) {
                estimasiPerbaikanInput.min = todayString;
            }

            function getPelangganMode() {
                const checked = form.querySelector('input[name="pelanggan_mode"]:checked');
                return checked ? checked.value : 'existing';
            }

            const fields = {
                tipe_hp_id: {
                    input: document.getElementById('tipe_hp_id'),
                    errorEl: document.getElementById('error-tipe_hp_id'),
                    validate: function (value) {
                        return value.trim() === '' ? 'Tipe HP wajib dipilih.' : '';
                    },
                },
                pelanggan_id: {
                    input: document.getElementById('pelanggan_id'),
                    errorEl: document.getElementById('error-pelanggan_id'),
                    active: function () {
                        return getPelangganMode() === 'existing';
                    },
                    validate: function (value) {
                        return value.trim() === '' ? 'Pelanggan wajib dipilih.' : '';
                    },
                },
                pelanggan_name: {
                    input: document.getElementById('pelanggan_name'),
                    errorEl: document.getElementById('error-pelanggan_name'),
                    active: function () {
                        return getPelangganMode() === 'new';
                    },
                    validate: function (value) {
                        return value.trim() === '' ? 'Nama lengkap pelanggan wajib diisi dan tidak boleh hanya spasi.' : '';
                    },
                },
                pelanggan_email: {
                    input: document.getElementById('pelanggan_email'),
                    errorEl: document.getElementById('error-pelanggan_email'),
                    active: function () {
                        return getPelangganMode() === 'new';
                    },
                    validate: function (value) {
                        if (value.trim() === '') {
                            return 'Email pelanggan wajib diisi dan tidak boleh hanya spasi.';
                        }
                        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                            return 'Format email pelanggan tidak valid.';
                        }
                        return '';
                    },
                },
                pelanggan_whatsapp: {
                    input: document.getElementById('pelanggan_whatsapp'),
                    errorEl: document.getElementById('error-pelanggan_whatsapp'),
                    active: function () {
                        return getPelangganMode() === 'new';
                    },
                    validate: function (value) {
                        if (value.trim() === '') {
                            return 'No. WhatsApp pelanggan wajib diisi dan tidak boleh hanya spasi.';
                        }
                        if (!/^[0-9+\-\s()]{8,20}$/.test(value)) {
                            return 'Format nomor WhatsApp pelanggan tidak valid.';
                        }
                        return '';
                    },
                },
                keluhan: {
                    input: document.getElementById('keluhan'),
                    errorEl: document.getElementById('error-keluhan'),
                    validateOnSpaceOnly: true,
                    validate: function (value) {
                        return value.trim() === ''
                            ? 'Keluhan pelanggan wajib diisi dan tidak boleh hanya spasi.'
                            : '';
                    },
                },
                kondisi_awal: {
                    input: document.getElementById('kondisi_awal'),
                    errorEl: document.getElementById('error-kondisi_awal'),
                    validateOnSpaceOnly: true,
                    validate: function (value) {
                        return value.trim() === ''
                            ? 'Deskripsi kondisi fisik HP wajib diisi dan tidak boleh hanya spasi.'
                            : '';
                    },
                },
                foto_awal: {
                    input: document.getElementById('foto_awal'),
                    errorEl: document.getElementById('error-foto_awal'),
                    isFile: true,
                    validate: function (_value, inputEl) {
                        if (!inputEl.files || inputEl.files.length === 0) {
                            return '';
                        }

                        const file = inputEl.files[0];
                        const fileName = (file.name || '').toLowerCase();
                        const ext = fileName.includes('.') ? fileName.split('.').pop() : '';
                        const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                        const allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                        const fileType = (file.type || '').toLowerCase();

                        if (!allowedExtensions.includes(ext) || (fileType !== '' && !allowedMimeTypes.includes(fileType))) {
                            return 'Foto kondisi awal harus berupa format foto (JPG, JPEG, PNG, atau WEBP), tidak boleh format lain.';
                        }

                        return '';
                    },
                },
                teknisi_id: {
                    input: document.getElementById('teknisi_id'),
                    errorEl: document.getElementById('error-teknisi_id'),
                    validate: function (value) {
                        return value.trim() === '' ? 'Teknisi wajib dipilih.' : '';
                    },
                },
                kategori: {
                    input: document.getElementById('kategori'),
                    errorEl: document.getElementById('error-kategori'),
                    validate: function (value) {
                        return value.trim() === '' ? 'Kategori servis wajib dipilih.' : '';
                    },
                },
                estimasi_diagnosa_at: {
                    input: estimasiDiagnosaInput,
                    errorEl: document.getElementById('error-estimasi_diagnosa_at'),
                    validate: function (value) {
                        if (value.trim() === '') {
                            return 'Tanggal estimasi diagnosa wajib diisi.';
                        }
                        if (value < getLocalTodayString()) {
                            return 'Tanggal estimasi diagnosa tidak boleh tanggal lampau (minimal hari ini).';
                        }
                        return '';
                    },
                },
                estimasi_perbaikan_at: {
                    input: estimasiPerbaikanInput,
                    errorEl: document.getElementById('error-estimasi_perbaikan_at'),
                    validate: function (value) {
                        if (value.trim() === '') {
                            return 'Tanggal estimasi perbaikan wajib diisi.';
                        }
                        if (value < getLocalTodayString()) {
                            return 'Tanggal estimasi perbaikan tidak boleh tanggal lampau (minimal hari ini).';
                        }
                        if (estimasiDiagnosaInput && estimasiDiagnosaInput.value && value < estimasiDiagnosaInput.value) {
                            return 'Tanggal estimasi perbaikan tidak boleh lebih awal dari tanggal estimasi diagnosa.';
                        }
                        return '';
                    },
                },
                estimasi_nominal: {
                    input: document.getElementById('estimasi_nominal'),
                    errorEl: document.getElementById('error-estimasi_nominal'),
                    validateOnType: true,
                    validate: function (value) {
                        if (value === '') {
                            return '';
                        }
                        if (/\s/.test(value)) {
                            return 'Estimasi nominal tidak boleh berisi spasi kosong.';
                        }
                        if (/[^0-9-]/.test(value)) {
                            return 'Estimasi nominal hanya boleh berisi angka dan simbol -.';
                        }
                        if (!/^[0-9]+(-[0-9]+)?$/.test(value)) {
                            return 'Format estimasi nominal tidak valid. Gunakan angka saja atau rentang dengan simbol - (contoh: 500000 atau 500000-900000).';
                        }
                        return '';
                    },
                },
                catatan_admin: {
                    input: document.getElementById('catatan_admin'),
                    errorEl: document.getElementById('error-catatan_admin'),
                    validateOnSpaceOnly: true,
                    validate: function (value) {
                        if (value.length > 0 && value.trim() === '') {
                            return 'Catatan untuk teknisi tidak boleh hanya berisi spasi.';
                        }
                        return '';
                    },
                },
            };

            function setFieldError(field, message) {
                const { input, errorEl, isFile } = field;
                if (!input || !errorEl) {
                    return;
                }

                if (message) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                    input.setAttribute('aria-invalid', 'true');
                    if (!isFile) {
                        input.classList.remove('border-outline-variant');
                        input.classList.add('border-error');
                    }
                } else {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    input.setAttribute('aria-invalid', 'false');
                    if (!isFile) {
                        input.classList.remove('border-error');
                        input.classList.add('border-outline-variant');
                    }
                }
            }

            function validateField(key) {
                const field = fields[key];
                if (!field || !field.input) {
                    return true;
                }

                if (typeof field.active === 'function' && !field.active()) {
                    setFieldError(field, '');
                    return true;
                }

                const message = field.validate(field.input.value, field.input);
                setFieldError(field, message);
                return message === '';
            }

            Object.keys(fields).forEach(function (key) {
                const field = fields[key];
                if (!field.input) {
                    return;
                }

                const eventName = field.input.tagName === 'SELECT' || field.isFile || field.input.type === 'date'
                    ? 'change'
                    : 'blur';

                field.input.addEventListener(eventName, function () {
                    field.input.dataset.touched = 'true';
                    validateField(key);

                    if (key === 'estimasi_diagnosa_at' && fields.estimasi_perbaikan_at.input) {
                        validateField('estimasi_perbaikan_at');
                    }
                });

                field.input.addEventListener('input', function () {
                    const value = field.input.value;
                    const spaceOnlyTyped = field.validateOnSpaceOnly && value.length > 0 && value.trim() === '';

                    if (field.validateOnType || spaceOnlyTyped || field.input.dataset.touched === 'true') {
                        validateField(key);
                    }

                    if (key === 'estimasi_diagnosa_at' && fields.estimasi_perbaikan_at.input) {
                        validateField('estimasi_perbaikan_at');
                    }
                });
            });

            form.querySelectorAll('input[name="pelanggan_mode"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    ['pelanggan_id', 'pelanggan_name', 'pelanggan_email', 'pelanggan_whatsapp'].forEach(function (key) {
                        setFieldError(fields[key], '');
                    });
                });
            });

            form.addEventListener('submit', function (event) {
                let firstInvalidInput = null;
                let allValid = true;

                Object.keys(fields).forEach(function (key) {
                    const field = fields[key];
                    if (field.input) {
                        field.input.dataset.touched = 'true';
                    }

                    const isValid = validateField(key);
                    if (!isValid) {
                        allValid = false;
                        if (!firstInvalidInput && field.input) {
                            firstInvalidInput = field.input;
                        }
                    }
                });

                if (!allValid) {
                    event.preventDefault();
                    if (firstInvalidInput) {
                        firstInvalidInput.focus();
                    }
                }
            });
        });
    </script>
</x-admin-layout>
