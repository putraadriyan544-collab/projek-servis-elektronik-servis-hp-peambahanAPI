<x-admin-layout title="Pengaturan Landing Page — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Pengaturan Landing Page</h1>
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

    {{-- CRUD 1: Pertanyaan Seputar Servis (Multi-entri) --}}
    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5">
        <div>
            <h2 class="text-base font-semibold text-on-surface">Pertanyaan Seputar Servis (FAQ)</h2>
            <p class="text-xs text-on-surface-variant">Tambahkan satu atau lebih pertanyaan beserta jawabannya pada kolom terpisah.</p>
        </div>

        <form method="POST" action="{{ route('admin.pengaturan-landing.faq.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-outline-variant pb-5">
            @csrf

            <div>
                <label for="faq_pertanyaan" class="block text-xs font-semibold text-on-surface">Pertanyaan</label>
                <input
                    id="faq_pertanyaan"
                    name="pertanyaan"
                    type="text"
                    maxlength="255"
                    value="{{ old('pertanyaan') }}"
                    required
                    placeholder="Contoh: Berapa lama estimasi perbaikan HP?"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="faq_jawaban" class="block text-xs font-semibold text-on-surface">Jawaban</label>
                <textarea
                    id="faq_jawaban"
                    name="jawaban"
                    rows="3"
                    maxlength="2000"
                    required
                    placeholder="Tuliskan jawaban lengkap untuk pelanggan..."
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >{{ old('jawaban') }}</textarea>
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                    <span>Tambah Pertanyaan</span>
                </button>
            </div>
        </form>

        @if ($faqs->isEmpty())
            <p class="text-sm text-on-surface-variant py-4 text-center">Belum ada pertanyaan seputar servis yang ditambahkan.</p>
        @else
            <div class="flex flex-col divide-y divide-outline-variant">
                @foreach ($faqs as $faq)
                    <div class="py-3" x-data="{ editing: false }">
                        <div x-show="!editing" class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex-1 flex flex-col gap-1 min-w-0">
                                <span class="text-sm font-semibold text-on-surface">{{ $faq->pertanyaan }}</span>
                                <p class="text-xs text-on-surface-variant whitespace-pre-line">{{ $faq->jawaban }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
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
                                    action="{{ route('admin.pengaturan-landing.faq.destroy', $faq) }}"
                                    data-confirm-title="Hapus FAQ"
                                    data-confirm-message="Apakah Anda yakin ingin menghapus pertanyaan FAQ ini?"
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
                            action="{{ route('admin.pengaturan-landing.faq.update', $faq) }}"
                            class="grid grid-cols-1 md:grid-cols-2 gap-3 bg-surface-low p-3 rounded-lg"
                        >
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-semibold text-on-surface">Pertanyaan</label>
                                <input name="pertanyaan" type="text" maxlength="255" value="{{ $faq->pertanyaan }}" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-1.5 text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-on-surface">Jawaban</label>
                                <textarea name="jawaban" rows="3" maxlength="2000" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-1.5 text-sm">{{ $faq->jawaban }}</textarea>
                            </div>

                            <div class="md:col-span-2 flex items-center justify-end gap-2">
                                <button type="button" @click="editing = false" class="px-3 py-1.5 rounded-lg border border-outline-variant bg-white text-xs font-semibold text-on-surface hover:bg-surface-low">Batal</button>
                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </article>

    {{-- CRUD 2: Pengaturan Kontak --}}
    @php
        $hasKontak = filled($landing?->instagram_url) || filled($landing?->tiktok_url) || filled($landing?->whatsapp_url) || filled($landing?->nomor_telepon);
    @endphp
    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">Pengaturan Kontak</h2>
                <p class="text-xs text-on-surface-variant">Atur tautan Instagram, tautan WhatsApp, dan nomor telepon toko.</p>
            </div>
            @if ($hasKontak)
                <form
                    method="POST"
                    action="{{ route('admin.pengaturan-landing.kontak.destroy') }}"
                    data-confirm-title="Hapus Pengaturan Kontak"
                    data-confirm-message="Apakah Anda yakin ingin menghapus pengaturan kontak?"
                    data-confirm-button="Ya, Hapus"
                    data-confirm-variant="danger"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-error/30 text-xs font-semibold text-error hover:bg-error-container">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                        <span>Hapus Kontak</span>
                    </button>
                </form>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.pengaturan-landing.kontak.upsert') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="instagram_url" class="block text-xs font-semibold text-on-surface">Link Instagram</label>
                <input
                    id="instagram_url"
                    name="instagram_url"
                    type="url"
                    maxlength="255"
                    value="{{ old('instagram_url', $landing?->instagram_url) }}"
                    required
                    placeholder="https://instagram.com/hidayahservice"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="tiktok_url" class="block text-xs font-semibold text-on-surface">Link TikTok</label>
                <input
                    id="tiktok_url"
                    name="tiktok_url"
                    type="url"
                    maxlength="255"
                    value="{{ old('tiktok_url', $landing?->tiktok_url) }}"
                    placeholder="https://tiktok.com/@hidayahservice"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="whatsapp_url" class="block text-xs font-semibold text-on-surface">Link WhatsApp</label>
                <input
                    id="whatsapp_url"
                    name="whatsapp_url"
                    type="url"
                    maxlength="255"
                    value="{{ old('whatsapp_url', $landing?->whatsapp_url) }}"
                    required
                    placeholder="https://wa.me/6281234567890"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="nomor_telepon" class="block text-xs font-semibold text-on-surface">Nomor Telepon</label>
                <input
                    id="nomor_telepon"
                    name="nomor_telepon"
                    type="text"
                    maxlength="30"
                    value="{{ old('nomor_telepon', $landing?->nomor_telepon) }}"
                    required
                    placeholder="081234567890"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                    <span>Simpan Kontak</span>
                </button>
            </div>
        </form>
    </article>

    {{-- CRUD 3: Alamat Workshop --}}
    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">Alamat Workshop</h2>
                <p class="text-xs text-on-surface-variant">Masukkan alamat lengkap toko atau workshop service.</p>
            </div>
            @if (filled($landing?->alamat_workshop))
                <form
                    method="POST"
                    action="{{ route('admin.pengaturan-landing.alamat.destroy') }}"
                    data-confirm-title="Hapus Alamat Workshop"
                    data-confirm-message="Apakah Anda yakin ingin menghapus alamat workshop?"
                    data-confirm-button="Ya, Hapus"
                    data-confirm-variant="danger"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-error/30 text-xs font-semibold text-error hover:bg-error-container">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                        <span>Hapus Alamat</span>
                    </button>
                </form>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.pengaturan-landing.alamat.upsert') }}" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="alamat_workshop" class="block text-xs font-semibold text-on-surface">Alamat Toko</label>
                <textarea
                    id="alamat_workshop"
                    name="alamat_workshop"
                    rows="3"
                    maxlength="1000"
                    required
                    placeholder="Contoh: Jl. Merdeka No. 12, Kec. Lowokwaru, Kota Malang"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >{{ old('alamat_workshop', $landing?->alamat_workshop) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                    <span>Simpan Alamat</span>
                </button>
            </div>
        </form>
    </article>

    {{-- CRUD 4: Waktu Operasional --}}
    @php
        $hasOperasional = filled($landing?->hari_buka) || filled($landing?->jam_buka) || filled($landing?->hari_tutup) || filled($landing?->jam_tutup);
    @endphp
    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">Waktu Operasional</h2>
                <p class="text-xs text-on-surface-variant">Atur rentang hari dan jam operasional workshop dalam WIB.</p>
            </div>
            @if ($hasOperasional)
                <form
                    method="POST"
                    action="{{ route('admin.pengaturan-landing.operasional.destroy') }}"
                    data-confirm-title="Hapus Waktu Operasional"
                    data-confirm-message="Apakah Anda yakin ingin menghapus waktu operasional?"
                    data-confirm-button="Ya, Hapus"
                    data-confirm-variant="danger"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-error/30 text-xs font-semibold text-error hover:bg-error-container">
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">delete</span>
                        <span>Hapus Waktu Operasional</span>
                    </button>
                </form>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.pengaturan-landing.operasional.upsert') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="hari_buka" class="block text-xs font-semibold text-on-surface">Hari Buka</label>
                <select id="hari_buka" name="hari_buka" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="">-- Pilih Hari --</option>
                    @foreach ($hariOptions as $hari)
                        <option value="{{ $hari }}" @selected(old('hari_buka', $landing?->hari_buka) === $hari)>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jam_buka" class="block text-xs font-semibold text-on-surface">Jam Buka (WIB)</label>
                <input
                    id="jam_buka"
                    name="jam_buka"
                    type="time"
                    value="{{ old('jam_buka', $landing?->jam_buka) }}"
                    required
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="hari_tutup" class="block text-xs font-semibold text-on-surface">Sampai Hari Tutup</label>
                <select id="hari_tutup" name="hari_tutup" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="">-- Pilih Hari --</option>
                    @foreach ($hariOptions as $hari)
                        <option value="{{ $hari }}" @selected(old('hari_tutup', $landing?->hari_tutup) === $hari)>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jam_tutup" class="block text-xs font-semibold text-on-surface">Jam Tutup (WIB)</label>
                <input
                    id="jam_tutup"
                    name="jam_tutup"
                    type="time"
                    value="{{ old('jam_tutup', $landing?->jam_tutup) }}"
                    required
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm"
                >
            </div>

            <div class="md:col-span-4 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                    <span>Simpan Waktu Operasional</span>
                </button>
            </div>
        </form>
    </article>
</x-admin-layout>
