<x-admin-layout title="Kategori HP — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Kategori HP (Platform → Merk → Tipe)</h1>
    </x-slot>

    @if (session('status'))
        <div class="rounded-lg border border-success/30 bg-success-container px-4 py-3 text-sm text-on-success-container">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-error/30 bg-error-container px-4 py-3 text-sm text-on-error-container">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <h2 class="text-base font-semibold text-on-surface">1. Platform</h2>
            <ul class="divide-y divide-outline-variant text-sm">
                @forelse ($platforms as $platform)
                    <li class="py-2.5">
                        <a href="{{ route('admin.kategori-hp.index', ['platform_id' => $platform->id]) }}" class="flex items-center justify-between font-semibold {{ $selectedPlatform?->id === $platform->id ? 'text-primary' : 'text-on-surface hover:text-primary' }}">
                            <span>{{ $platform->nama }}</span>
                            <span class="text-xs text-on-surface-variant">{{ $platform->merks->count() }} Merk</span>
                        </a>
                    </li>
                @empty
                    <li class="py-4 text-xs text-on-surface-variant">Belum ada platform.</li>
                @endforelse
            </ul>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">
                2. Merk {{ $selectedPlatform ? "({$selectedPlatform->nama})" : '' }}
            </h2>

            @if ($selectedPlatform)
                <form method="POST" action="{{ route('admin.merks.store') }}" novalidate data-kategori-form="merk" class="flex flex-col gap-1.5">
                    @csrf
                    <input type="hidden" name="platform_id" value="{{ $selectedPlatform->id }}">
                    <div class="flex gap-2">
                        <input type="text" name="nama" required placeholder="Nama merk baru" class="flex-1 rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Tambah</button>
                    </div>
                    <p class="text-xs text-error hidden" data-error-message role="alert"></p>
                </form>
            @endif

            <ul class="divide-y divide-outline-variant text-sm">
                @forelse ($merks as $merk)
                    <li class="py-2.5" x-data="{ editing: false }">
                        <div x-show="!editing" class="flex items-center justify-between gap-2">
                            <a href="{{ route('admin.kategori-hp.index', ['platform_id' => $selectedPlatform->id, 'merk_id' => $merk->id]) }}" class="font-medium {{ $selectedMerk?->id === $merk->id ? 'text-primary font-semibold' : 'text-on-surface' }} {{ ! $merk->is_active ? 'line-through text-on-surface-variant' : '' }}">
                                {{ $merk->nama }}
                            </a>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="editing = true" class="text-xs font-semibold text-primary hover:underline">
                                    Edit
                                </button>
                                <form
                                    method="POST"
                                    action="{{ route('admin.merks.toggle-status', $merk) }}"
                                    data-confirm-title="{{ $merk->is_active ? 'Konfirmasi Nonaktifkan Merk' : 'Konfirmasi Aktifkan Merk' }}"
                                    data-confirm-message="{{ $merk->is_active ? "Apakah Anda yakin ingin menonaktifkan merk {$merk->nama}?" : "Apakah Anda yakin ingin mengaktifkan kembali merk {$merk->nama}?" }}"
                                    data-confirm-button="{{ $merk->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}"
                                    data-confirm-variant="{{ $merk->is_active ? 'warning' : 'primary' }}"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold {{ $merk->is_active ? 'text-warning hover:underline' : 'text-primary hover:underline' }}">
                                        {{ $merk->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </div>

                        <form x-show="editing" x-cloak method="POST" action="{{ route('admin.merks.update', $merk) }}" novalidate data-kategori-form="merk" class="flex flex-col gap-1.5">
                            @csrf
                            @method('PUT')
                            <div class="flex items-center gap-2">
                                <input type="text" name="nama" value="{{ $merk->nama }}" data-initial-value="{{ $merk->nama }}" required class="flex-1 rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Simpan</button>
                                <button type="button" @click="editing = false" data-cancel-edit class="px-2.5 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface-variant">Batal</button>
                            </div>
                            <p class="text-xs text-error hidden" data-error-message role="alert"></p>
                        </form>
                    </li>
                @empty
                    <li class="py-4 text-xs text-on-surface-variant">Belum ada merk untuk platform ini.</li>
                @endforelse
            </ul>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">
                3. Tipe {{ $selectedMerk ? "({$selectedMerk->nama})" : '' }}
            </h2>

            @if ($selectedMerk)
                <form method="POST" action="{{ route('admin.tipe-hps.store') }}" novalidate data-kategori-form="tipe" class="flex flex-col gap-1.5">
                    @csrf
                    <input type="hidden" name="merk_id" value="{{ $selectedMerk->id }}">
                    <div class="flex gap-2">
                        <input type="text" name="nama" required placeholder="Nama tipe HP baru" class="flex-1 rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Tambah</button>
                    </div>
                    <p class="text-xs text-error hidden" data-error-message role="alert"></p>
                </form>
            @endif

            <ul class="divide-y divide-outline-variant text-sm">
                @forelse ($tipeHps as $tipe)
                    <li class="py-2.5" x-data="{ editing: false }">
                        <div x-show="!editing" class="flex items-center justify-between gap-2">
                            <span>{{ $tipe->nama }}</span>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="editing = true" class="text-xs font-semibold text-primary hover:underline">
                                    Edit
                                </button>
                                <form
                                    method="POST"
                                    action="{{ route('admin.tipe-hps.destroy', $tipe) }}"
                                    data-confirm-title="Konfirmasi Hapus Tipe HP"
                                    data-confirm-message="Apakah Anda yakin ingin menghapus tipe HP {{ $tipe->nama }}? Tautan ke sparepart (jika ada) akan ikut dilepas."
                                    data-confirm-button="Ya, Hapus"
                                    data-confirm-variant="danger"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-error hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <form x-show="editing" x-cloak method="POST" action="{{ route('admin.tipe-hps.update', $tipe) }}" novalidate data-kategori-form="tipe" class="flex flex-col gap-1.5">
                            @csrf
                            @method('PUT')
                            <div class="flex items-center gap-2">
                                <input type="text" name="nama" value="{{ $tipe->nama }}" data-initial-value="{{ $tipe->nama }}" required class="flex-1 rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Simpan</button>
                                <button type="button" @click="editing = false" data-cancel-edit class="px-2.5 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface-variant">Batal</button>
                            </div>
                            <p class="text-xs text-error hidden" data-error-message role="alert"></p>
                        </form>
                    </li>
                @empty
                    <li class="py-4 text-xs text-on-surface-variant">Belum ada tipe HP untuk merk ini.</li>
                @endforelse
            </ul>
        </article>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function validateMerk(value) {
                if (value.trim() === '') {
                    return 'Nama merk wajib diisi dan tidak boleh hanya spasi.';
                }

                const hasDigit = /\d/.test(value);
                const hasSymbol = /[^\p{L}\s\d]/u.test(value);

                if (hasDigit && hasSymbol) {
                    return 'Nama merk tidak boleh mengandung angka atau simbol.';
                }
                if (hasDigit) {
                    return 'Nama merk tidak boleh mengandung angka.';
                }
                if (hasSymbol) {
                    return 'Nama merk tidak boleh mengandung simbol.';
                }

                return '';
            }

            function validateTipe(value) {
                if (value.trim() === '') {
                    return 'Nama tipe HP wajib diisi dan tidak boleh hanya spasi.';
                }

                if (/[^\p{L}0-9\s]/u.test(value)) {
                    return 'Nama tipe HP tidak boleh mengandung simbol.';
                }

                return '';
            }

            function setError(input, errorEl, message) {
                if (message) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                    input.setAttribute('aria-invalid', 'true');
                    input.classList.remove('border-outline-variant');
                    input.classList.add('border-error');
                } else {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    input.setAttribute('aria-invalid', 'false');
                    input.classList.remove('border-error');
                    input.classList.add('border-outline-variant');
                }
            }

            document.querySelectorAll('form[data-kategori-form]').forEach(function (form) {
                const type = form.dataset.kategoriForm;
                const input = form.querySelector('input[name="nama"]');
                const errorEl = form.querySelector('[data-error-message]');
                const cancelBtn = form.querySelector('[data-cancel-edit]');

                if (!input || !errorEl) {
                    return;
                }

                const validator = type === 'merk' ? validateMerk : validateTipe;

                function runValidation() {
                    const message = validator(input.value);
                    setError(input, errorEl, message);
                    return message === '';
                }

                input.addEventListener('input', function () {
                    const spaceOnly = input.value.length > 0 && input.value.trim() === '';
                    const invalidChar = type === 'merk'
                        ? /[^\p{L}\s]/u.test(input.value)
                        : /[^\p{L}0-9\s]/u.test(input.value);

                    if (spaceOnly || invalidChar || input.dataset.touched === 'true') {
                        runValidation();
                    }
                });

                input.addEventListener('blur', function () {
                    input.dataset.touched = 'true';
                    runValidation();
                });

                if (cancelBtn) {
                    cancelBtn.addEventListener('click', function () {
                        if (input.dataset.initialValue !== undefined) {
                            input.value = input.dataset.initialValue;
                        }
                        delete input.dataset.touched;
                        setError(input, errorEl, '');
                    });
                }

                form.addEventListener('submit', function (event) {
                    input.dataset.touched = 'true';
                    if (!runValidation()) {
                        event.preventDefault();
                        input.focus();
                    }
                });
            });
        });
    </script>
</x-admin-layout>
