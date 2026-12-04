<x-teknisi-layout title="Perbaikan & Kerusakan — Teknisi HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('teknisi.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Tugas</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Perbaikan — {{ $servis->kode_service }} ({{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }})
            </h1>
        </div>
        <x-status-badge variant="info" icon="build" :label="$servis->tahap->label()" />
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

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Sparepart yang Disetujui & Digunakan</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Jenis</th>
                        <th class="py-2 pr-3">Jumlah</th>
                        <th class="py-2">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($servis->parts as $part)
                        <tr>
                            <td class="py-2 pr-3 font-medium">{{ $part->nama_part_snapshot }}</td>
                            <td class="py-2 pr-3">
                                @if ($part->is_tambahan)
                                    <span class="text-xs font-semibold text-primary">Part Tambahan</span>
                                @else
                                    <span class="text-xs text-on-surface-variant">Diagnosa Awal</span>
                                @endif
                            </td>
                            <td class="py-2 pr-3 tabular-nums">{{ $part->jumlah }}</td>
                            <td class="py-2 text-xs">{{ $part->status_stok->label() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Laporan Kerusakan Saya</h2>
        @if ($servis->laporanKerusakans->isEmpty())
            <p class="text-sm text-on-surface-variant">Belum ada laporan kerusakan yang Anda buat pada servis ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                        <tr>
                            <th class="py-2 pr-3">Sparepart</th>
                            <th class="py-2 pr-3">Jumlah</th>
                            <th class="py-2 pr-3">Harga Beli</th>
                            <th class="py-2 pr-3">Total Modal</th>
                            <th class="py-2 pr-3">Label</th>
                            <th class="py-2 pr-3">Stok Pengganti</th>
                            <th class="py-2 pr-3">Bukti Foto</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($servis->laporanKerusakans as $laporan)
                            <tr>
                                <td class="py-2 pr-3">
                                    <p class="font-medium">{{ $laporan->sparepart?->nama }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ $laporan->kronologi }}</p>
                                </td>
                                <td class="py-2 pr-3 tabular-nums">{{ $laporan->jumlah }}</td>
                                <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($laporan->harga_beli_snapshot, 0, ',', '.') }}</td>
                                <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($laporan->total_kerugian_modal, 0, ',', '.') }}</td>
                                <td class="py-2 pr-3">
                                    @if ($laporan->label)
                                        <x-status-badge variant="warning" icon="label" :label="$laporan->label->value" />
                                    @else
                                        <span class="text-xs text-on-surface-variant">Belum Berlabel</span>
                                    @endif
                                </td>
                                <td class="py-2 pr-3 text-xs">{{ $laporan->status_penggantian->label() }}</td>
                                <td class="py-2 pr-3">
                                    <a href="{{ route('servis.foto-kerusakan', [$servis, $laporan]) }}" target="_blank" class="text-xs font-semibold text-primary hover:underline">Lihat Foto</a>
                                </td>
                                <td class="py-2">
                                    @if ($servis->tahap === \App\Enums\TahapServis::Perbaikan && $laporan->label === null)
                                        <form
                                            method="POST"
                                            action="{{ route('teknisi.servis.perbaikan.kerusakan.destroy', [$servis, $laporan]) }}"
                                            data-confirm-message="Apakah Anda yakin ingin menghapus laporan kerusakan ini?"
                                            data-confirm-title="Hapus Laporan Kerusakan"
                                            data-confirm-button="Ya, Hapus"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-error text-on-error text-xs font-semibold hover:opacity-95">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-on-surface-variant">
                                            <span class="material-symbols-outlined text-sm" aria-hidden="true">lock</span>
                                            Terkunci
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($servis->tahap === \App\Enums\TahapServis::Perbaikan)
            <form id="laporan-kerusakan-form" method="POST" action="{{ route('teknisi.servis.perbaikan.kerusakan.store', $servis) }}" enctype="multipart/form-data" novalidate class="border-t border-outline-variant pt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div class="md:col-span-2">
                    <h3 class="text-sm font-semibold text-on-surface">Buat Laporan Kerusakan Baru (1 Jenis Sparepart per Laporan)</h3>
                </div>
                <div>
                    <label for="sparepart_id" class="block text-xs font-semibold text-on-surface">Sparepart Rusak</label>
                    <select id="sparepart_id" name="sparepart_id" required aria-describedby="error-sparepart_id" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach ($spareparts as $part)
                            <option value="{{ $part->id }}" @selected(old('sparepart_id') == $part->id)>
                                {{ $part->nama }} (Stok: {{ $part->stok }})
                            </option>
                        @endforeach
                    </select>
                    <p id="error-sparepart_id" class="mt-1 text-xs text-error hidden" role="alert"></p>
                </div>
                <div>
                    <label for="jumlah" class="block text-xs font-semibold text-on-surface">Jumlah (Minimal 1)</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" step="1" value="{{ old('jumlah', 1) }}" required aria-describedby="error-jumlah" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <p id="error-jumlah" class="mt-1 text-xs text-error hidden" role="alert"></p>
                </div>
                <div class="md:col-span-2">
                    <label for="kronologi" class="block text-xs font-semibold text-on-surface">Kronologi Kerusakan (Wajib)</label>
                    <textarea id="kronologi" name="kronologi" rows="3" required aria-describedby="error-kronologi" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('kronologi') }}</textarea>
                    <p id="error-kronologi" class="mt-1 text-xs text-error hidden" role="alert"></p>
                </div>
                <div class="md:col-span-2">
                    <label for="foto" class="block text-xs font-semibold text-on-surface">Foto Bukti Kerusakan (Wajib, Privat)</label>
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" required aria-describedby="error-foto" class="mt-1 block w-full text-sm text-on-surface-variant">
                    <p id="error-foto" class="mt-1 text-xs text-error hidden" role="alert"></p>
                </div>
                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-warning text-on-warning text-xs font-semibold">
                        Kirim Laporan Kerusakan
                    </button>
                </div>
            </form>
        @endif
    </article>

    @if ($servis->tahap === \App\Enums\TahapServis::Perbaikan)
        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-on-surface">Selesai Perbaikan → Kirim ke QC</h2>
                <p class="mt-1 text-xs text-on-surface-variant">
                    Syarat kirim ke QC: semua laporan kerusakan pada servis ini sudah diberi label oleh Admin dan semua stok pengganti sudah dikeluarkan.
                </p>
            </div>
            <form
                method="POST"
                action="{{ route('teknisi.servis.perbaikan.kirim-qc', $servis) }}"
                data-confirm-title="Kirim ke Tahap QC"
                data-confirm-message="Apakah Anda yakin perbaikan sudah selesai dan siap diperiksa pada tahap QC?"
                data-confirm-button="Ya, Kirim ke QC"
                data-confirm-variant="primary"
                class="flex justify-end shrink-0"
            >
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-success text-on-success text-sm font-semibold">
                    Kirim ke Tahap QC
                </button>
            </form>
        </article>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

            function validateTextNoSymbol(value, label, minLength = 5) {
                if (value.trim() === '') {
                    return `${label} wajib diisi dan tidak boleh hanya spasi.`;
                }
                if (/[^\p{L}0-9\s]/u.test(value)) {
                    return `${label} tidak boleh mengandung simbol.`;
                }
                if (value.trim().length < minLength) {
                    return `${label} minimal ${minLength} karakter.`;
                }
                return '';
            }

            // 1. Form Laporan Kerusakan
            const kerusakanForm = document.getElementById('laporan-kerusakan-form');
            if (kerusakanForm) {
                const sparepartInput = document.getElementById('sparepart_id');
                const sparepartError = document.getElementById('error-sparepart_id');
                const jumlahInput = document.getElementById('jumlah');
                const jumlahError = document.getElementById('error-jumlah');
                const kronologiInput = document.getElementById('kronologi');
                const kronologiError = document.getElementById('error-kronologi');
                const fotoInput = document.getElementById('foto');
                const fotoError = document.getElementById('error-foto');

                function validateSparepart() {
                    if (!sparepartInput) return true;
                    const msg = sparepartInput.value.trim() === '' ? 'Sparepart rusak wajib dipilih.' : '';
                    setFieldError(sparepartInput, sparepartError, msg);
                    return msg === '';
                }

                function validateJumlah() {
                    if (!jumlahInput) return true;
                    const val = jumlahInput.value;
                    let msg = '';
                    if (jumlahInput.validity && jumlahInput.validity.badInput) {
                        msg = 'Jumlah sparepart harus berupa angka bulat minimal 1 dan tidak boleh mengandung simbol.';
                    } else if (val.trim() === '') {
                        msg = 'Jumlah sparepart wajib diisi.';
                    } else if (/[^0-9]/.test(val)) {
                        msg = 'Jumlah sparepart tidak boleh mengandung simbol.';
                    } else if (Number(val) < 1) {
                        msg = 'Jumlah sparepart minimal 1.';
                    }
                    setFieldError(jumlahInput, jumlahError, msg);
                    return msg === '';
                }

                function validateKronologi() {
                    if (!kronologiInput) return true;
                    const msg = validateTextNoSymbol(kronologiInput.value, 'Kronologi kerusakan', 5);
                    setFieldError(kronologiInput, kronologiError, msg);
                    return msg === '';
                }

                function validateFoto() {
                    if (!fotoInput) return true;
                    if (!fotoInput.files || fotoInput.files.length === 0) {
                        setFieldError(fotoInput, fotoError, 'Foto bukti kerusakan wajib diunggah.', true);
                        return false;
                    }

                    const file = fotoInput.files[0];
                    const fileName = (file.name || '').toLowerCase();
                    const ext = fileName.includes('.') ? fileName.split('.').pop() : '';
                    const fileType = (file.type || '').toLowerCase();
                    const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                    const allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

                    if (!allowedExtensions.includes(ext) || (fileType !== '' && !allowedMimeTypes.includes(fileType))) {
                        setFieldError(
                            fotoInput,
                            fotoError,
                            'Foto bukti kerusakan hanya boleh berformat foto (JPG, JPEG, PNG, atau WEBP), tidak boleh format lain.',
                            true
                        );
                        return false;
                    }

                    setFieldError(fotoInput, fotoError, '', true);
                    return true;
                }

                if (sparepartInput) {
                    sparepartInput.addEventListener('change', validateSparepart);
                }

                if (jumlahInput) {
                    jumlahInput.addEventListener('blur', function () {
                        jumlahInput.dataset.touched = 'true';
                        validateJumlah();
                    });
                    jumlahInput.addEventListener('input', function () {
                        const bad = (jumlahInput.validity && jumlahInput.validity.badInput) || /[^0-9]/.test(jumlahInput.value);
                        if (bad || jumlahInput.dataset.touched === 'true') {
                            validateJumlah();
                        }
                    });
                }

                if (kronologiInput) {
                    kronologiInput.addEventListener('blur', function () {
                        kronologiInput.dataset.touched = 'true';
                        validateKronologi();
                    });
                    kronologiInput.addEventListener('input', function () {
                        const spaceOnly = kronologiInput.value.length > 0 && kronologiInput.value.trim() === '';
                        const hasSymbol = /[^\p{L}0-9\s]/u.test(kronologiInput.value);
                        if (spaceOnly || hasSymbol || kronologiInput.dataset.touched === 'true') {
                            validateKronologi();
                        }
                    });
                }

                if (fotoInput) {
                    fotoInput.addEventListener('change', validateFoto);
                }

                kerusakanForm.addEventListener('submit', function (event) {
                    if (jumlahInput) jumlahInput.dataset.touched = 'true';
                    if (kronologiInput) kronologiInput.dataset.touched = 'true';

                    const ok1 = validateSparepart();
                    const ok2 = validateJumlah();
                    const ok3 = validateKronologi();
                    const ok4 = validateFoto();

                    if (!ok1 || !ok2 || !ok3 || !ok4) {
                        event.preventDefault();
                        const firstInvalid = kerusakanForm.querySelector('[aria-invalid="true"]');
                        if (firstInvalid && typeof firstInvalid.focus === 'function') {
                            firstInvalid.focus();
                        }
                    }
                });
            }
        });
    </script>
</x-teknisi-layout>
