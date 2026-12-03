<x-pelanggan-layout title="Detail Diagnosa — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Detail Servis — {{ $servis->kode_service }}</h1>
        </div>
        <x-status-badge variant="info" icon="troubleshoot" :label="$servis->tahap->label()" />
    </x-slot>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4 text-sm">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <span class="text-xs text-on-surface-variant">Platform</span>
                <p class="font-semibold">{{ $servis->tipeHp?->merk?->platform?->nama }}</p>
            </div>
            <div>
                <span class="text-xs text-on-surface-variant">Merk</span>
                <p class="font-semibold">{{ $servis->tipeHp?->merk?->nama }}</p>
            </div>
            <div>
                <span class="text-xs text-on-surface-variant">Tipe</span>
                <p class="font-semibold">{{ $servis->tipeHp?->nama }}</p>
            </div>
        </div>

        <div class="border-t border-outline-variant pt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <span class="text-xs text-on-surface-variant">Status Pembayaran</span>
                <p class="font-semibold">{{ $servis->status_pembayaran->label() }}</p>
            </div>
            <div>
                <span class="text-xs text-on-surface-variant">Estimasi Selesai Diagnosa</span>
                <p class="font-semibold">{{ $servis->estimasi_diagnosa_at?->format('d M Y') }}</p>
            </div>
            <div>
                <span class="text-xs text-on-surface-variant">Estimasi Selesai Perbaikan</span>
                <p class="font-semibold">{{ $servis->estimasi_perbaikan_at?->format('d M Y') }}</p>
            </div>
        </div>
    </article>
</x-pelanggan-layout>
