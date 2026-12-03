<x-admin-layout title="Detail Proses Diagnosa — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Detail Servis — {{ $servis->tahap->label() }}</h1>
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

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-4">
            <div>
                <span class="font-mono text-lg font-bold text-on-surface">{{ $servis->kode_service }}</span>
                <p class="text-sm text-on-surface-variant">
                    {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} • {{ $servis->pelanggan?->name }} • Teknisi: {{ $servis->teknisi?->name }}
                </p>
            </div>
            <x-status-badge variant="info" icon="troubleshoot" :label="$servis->tahap->label()" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <h2 class="font-semibold text-on-surface">Status Pembayaran</h2>
                <p class="mt-1 text-on-surface-variant">{{ $servis->status_pembayaran->label() }}</p>
            </div>
            <div>
                <h2 class="font-semibold text-on-surface">Keluhan & Kondisi Awal</h2>
                <p class="mt-1 text-on-surface-variant">{{ $servis->keluhan }} — {{ $servis->kondisi_awal }}</p>
            </div>
        </div>
    </article>

    @if ($canSoftDelete)
        <article class="rounded-xl bg-white border border-error/30 p-6 flex flex-col gap-3" x-data="{ confirmOpen: false }">
            <h2 class="text-base font-semibold text-error">Hapus Struk Servis (Soft Delete)</h2>
            <p class="text-xs text-on-surface-variant">
                Hanya berlaku pada Diagnosa pertama sebelum pernah sampai Persetujuan (termasuk jika pelanggan batal pada masa ini). Tidak masuk laporan keuangan/batal, akun pelanggan tidak dihapus, dan kode service tidak dipakai ulang.
            </p>
            <form method="POST" action="{{ route('admin.servis.hapus-struk', $servis) }}" class="flex flex-col gap-3">
                @csrf
                @method('DELETE')

                <div>
                    <label for="alasan_hapus" class="block text-xs font-semibold text-on-surface">Alasan Penghapusan (Wajib)</label>
                    <textarea id="alasan_hapus" name="alasan_hapus" rows="2" required placeholder="Contoh: Salah input data unit pelanggan / pelanggan membatalkan sebelum dicek" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">{{ old('alasan_hapus') }}</textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" x-show="!confirmOpen" @click="confirmOpen = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-error text-on-error text-sm font-semibold">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">delete</span>
                        <span>Hapus Struk</span>
                    </button>
                    <div x-show="confirmOpen" class="flex items-center gap-2" style="display: none;">
                        <span class="text-xs font-semibold text-error">Yakin ingin menghapus struk ini?</span>
                        <button type="button" @click="confirmOpen = false" class="px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-error text-on-error text-xs font-semibold">Ya, Hapus Struk</button>
                    </div>
                </div>
            </form>
        </article>
    @endif
</x-admin-layout>
