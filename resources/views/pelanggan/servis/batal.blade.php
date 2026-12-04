<x-pelanggan-layout title="Detail Servis Batal — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Detail Servis Batal — {{ $servis->kode_service }}</h1>
        </div>
        <x-status-badge variant="error" icon="cancel" label="Perbaikan Batal" />
    </x-slot>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-on-surface">
                {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} ({{ $servis->tipeHp?->merk?->platform?->nama }})
            </h2>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-primary hover:bg-surface-low">
                <span class="material-symbols-outlined text-sm" aria-hidden="true">receipt_long</span>
                <span>Cetak Struk Batal</span>
            </button>
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            <dt class="text-on-surface-variant">Dibatalkan Oleh</dt>
            <dd class="text-right font-semibold capitalize">{{ $servis->dibatalkan_oleh ?? '—' }}</dd>

            <dt class="text-on-surface-variant">Alasan</dt>
            <dd class="text-right">{{ $servis->alasan_batal ?? '—' }}</dd>

            <dt class="text-on-surface-variant">Biaya Diagnosa</dt>
            <dd class="text-right font-semibold tabular-nums">
                @if ($servis->dibatalkan_oleh === 'admin')
                    Rp 0
                @else
                    Rp {{ number_format($servis->ada_biaya_diagnosa ? $servis->biaya_diagnosa : 0, 0, ',', '.') }}
                @endif
            </dd>

            <dt class="text-on-surface-variant">Status Pembayaran</dt>
            <dd class="text-right font-semibold">{{ $servis->status_pembayaran->label() }}</dd>
        </dl>

        @if (
            $servis->dibatalkan_oleh !== 'admin' &&
            $servis->ada_biaya_diagnosa &&
            $servis->biaya_diagnosa > 0 &&
            $servis->status_pembayaran === \App\Enums\StatusPembayaran::BelumDibayar
        )
            <x-metode-pembayaran-toko
                :qris="$qris"
                :rekenings="$rekenings"
                pesan="Di mohon untuk pelanggan segera membayar biaya diagnosa yang tertera dan konfirmasi pada admin apabila sudah membayar."
            />
        @endif
    </article>
</x-pelanggan-layout>
