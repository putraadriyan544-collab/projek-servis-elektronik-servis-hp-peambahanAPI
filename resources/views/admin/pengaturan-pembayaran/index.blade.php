<x-admin-layout title="Pengaturan Metode Pembayaran — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Pengaturan Metode Pembayaran</h1>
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

    {{-- Bagian 1: Pengaturan QRIS (Tunggal) --}}
    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">Foto QRIS Toko</h2>
                <p class="text-xs text-on-surface-variant">Hanya menyimpan 1 gambar QRIS aktif untuk ditampilkan kepada pelanggan saat penyerahan unit.</p>
            </div>
            @if ($qris?->qris_path)
                <form
                    method="POST"
                    action="{{ route('admin.pengaturan-pembayaran.qris.destroy') }}"
                    data-confirm-title="Hapus QRIS Toko"
                    data-confirm-message="Apakah Anda yakin ingin menghapus foto QRIS toko?"
                    data-confirm-button="Ya, Hapus"
                    data-confirm-variant="danger"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-error/30 text-xs font-semibold text-error hover:bg-error-container">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                        <span>Hapus QRIS</span>
                    </button>
                </form>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            <div class="rounded-xl border border-outline-variant bg-surface-low p-4 flex flex-col items-center justify-center gap-2 min-h-[200px]">
                @if ($qris?->qris_path)
                    <img
                        src="{{ route('metode-pembayaran.qris', ['v' => $qris->updated_at?->timestamp]) }}"
                        alt="QRIS Toko {{ $qris->nama_pemilik }}"
                        class="max-h-52 w-auto rounded-lg border border-outline-variant object-contain bg-white p-2"
                    >
                    <span class="text-xs font-semibold text-on-surface">Pemilik: {{ $qris->nama_pemilik }}</span>
                @else
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant" aria-hidden="true">qr_code_2</span>
                    <span class="text-xs text-on-surface-variant text-center">Belum ada foto QRIS yang diunggah.</span>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.pengaturan-pembayaran.qris.upsert') }}" enctype="multipart/form-data" class="md:col-span-2 flex flex-col gap-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="qris_nama_pemilik" class="block text-xs font-semibold text-on-surface">Nama Pemilik QRIS</label>
                    <input
                        id="qris_nama_pemilik"
                        name="nama_pemilik"
                        type="text"
                        maxlength="100"
                        value="{{ old('nama_pemilik', $qris?->nama_pemilik) }}"
                        required
                        placeholder="Contoh: HidayahService Official"
                        class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                    >
                </div>

                <div>
                    <label for="qris_image" class="block text-xs font-semibold text-on-surface">
                        {{ $qris?->qris_path ? 'Ganti Gambar QRIS (Opsional)' : 'Upload Gambar QRIS' }}
                    </label>
                    <input
                        id="qris_image"
                        name="qris_image"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        @if (! $qris?->qris_path) required @endif
                        class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-secondary-container file:px-3 file:py-1 file:text-xs file:font-semibold file:text-on-secondary-container"
                    >
                    <span class="mt-1 block text-xs text-on-surface-variant">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                        <span>{{ $qris?->qris_path ? 'Perbarui QRIS' : 'Simpan QRIS' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </article>

    {{-- Bagian 2: Pengaturan Rekening Bank (Bisa > 1) --}}
    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5">
        <div>
            <h2 class="text-base font-semibold text-on-surface">Rekening Bank</h2>
            <p class="text-xs text-on-surface-variant">Tambahkan satu atau lebih rekening bank tujuan transfer untuk pelanggan.</p>
        </div>

        <form method="POST" action="{{ route('admin.pengaturan-pembayaran.rekening.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end border-b border-outline-variant pb-5">
            @csrf

            <div>
                <label for="nama_bank" class="block text-xs font-semibold text-on-surface">Nama Bank</label>
                <input
                    id="nama_bank"
                    name="nama_bank"
                    type="text"
                    maxlength="100"
                    value="{{ old('nama_bank') }}"
                    required
                    placeholder="Contoh: BCA / BRI / Mandiri"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="nomor_rekening" class="block text-xs font-semibold text-on-surface">Nomor Rekening</label>
                <input
                    id="nomor_rekening"
                    name="nomor_rekening"
                    type="text"
                    maxlength="50"
                    value="{{ old('nomor_rekening') }}"
                    required
                    placeholder="Contoh: 1234567890"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="rekening_nama_pemilik" class="block text-xs font-semibold text-on-surface">Nama Pemilik Rekening</label>
                <input
                    id="rekening_nama_pemilik"
                    name="nama_pemilik"
                    type="text"
                    maxlength="100"
                    value="{{ old('nama_pemilik') }}"
                    required
                    placeholder="Contoh: Ahmad Hidayah"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                    <span>Tambah Rekening</span>
                </button>
            </div>
        </form>

        @if ($rekenings->isEmpty())
            <p class="text-sm text-on-surface-variant py-4 text-center">Belum ada rekening bank yang ditambahkan.</p>
        @else
            <div class="flex flex-col divide-y divide-outline-variant">
                @foreach ($rekenings as $rekening)
                    <div class="py-3" x-data="{ editing: false }">
                        <div x-show="!editing" class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-on-surface">{{ $rekening->nama_bank }} — <span class="font-mono">{{ $rekening->nomor_rekening }}</span></span>
                                <span class="text-xs text-on-surface-variant">a.n. {{ $rekening->nama_pemilik }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="editing = true"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-low"
                                >
                                    <span class="material-symbols-outlined text-sm" aria-hidden="true">edit</span>
                                    <span>Edit</span>
                                </button>
                                <form
                                    method="POST"
                                    action="{{ route('admin.pengaturan-pembayaran.rekening.destroy', $rekening) }}"
                                    data-confirm-title="Hapus Rekening Bank"
                                    data-confirm-message="Apakah Anda yakin ingin menghapus rekening {{ $rekening->nama_bank }} ({{ $rekening->nomor_rekening }})?"
                                    data-confirm-button="Ya, Hapus"
                                    data-confirm-variant="danger"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-error/30 text-xs font-semibold text-error hover:bg-error-container">
                                        <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <form
                            x-show="editing"
                            style="display: none;"
                            method="POST"
                            action="{{ route('admin.pengaturan-pembayaran.rekening.update', $rekening) }}"
                            class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end bg-surface-low p-3 rounded-lg"
                        >
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-semibold text-on-surface">Nama Bank</label>
                                <input name="nama_bank" type="text" maxlength="100" value="{{ $rekening->nama_bank }}" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-1.5 text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-on-surface">Nomor Rekening</label>
                                <input name="nomor_rekening" type="text" maxlength="50" value="{{ $rekening->nomor_rekening }}" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-1.5 text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-on-surface">Nama Pemilik Rekening</label>
                                <input name="nama_pemilik" type="text" maxlength="100" value="{{ $rekening->nama_pemilik }}" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-1.5 text-sm">
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="submit" class="flex-1 px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Simpan</button>
                                <button type="button" @click="editing = false" class="px-3 py-1.5 rounded-lg border border-outline-variant bg-white text-xs font-semibold text-on-surface hover:bg-surface-low">Batal</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </article>
</x-admin-layout>
