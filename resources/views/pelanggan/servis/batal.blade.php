<x-pelanggan-layout title="Detail Servis Batal — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Detail Servis Batal — {{ $servis->kode_service }}</h1>
        </div>
        <x-status-badge variant="error" icon="cancel" label="Perbaikan Batal" />
    </x-slot>

    <x-struk-styles />

    <div class="max-w-[560px] mx-auto w-full flex justify-end print:hidden">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant bg-white text-xs font-semibold text-primary hover:bg-surface-low">
            <span class="material-symbols-outlined text-sm" aria-hidden="true">receipt_long</span>
            <span>Cetak Struk Batal</span>
        </button>
    </div>

    <article class="receipt">
        <header class="receipt-header">
            <h2>HidayahService</h2>
            <p>STRUK PEMBATALAN SERVIS</p>
            <p class="mono">{{ $servis->kode_service }}</p>
        </header>

        <section class="section">
            <h3 class="section-title">Informasi Pembatalan</h3>
            <table class="kv-table">
                <tr>
                    <td>Unit HP</td>
                    <td>{{ trim(($servis->tipeHp?->merk?->nama ?? '') . ' ' . ($servis->tipeHp?->nama ?? '') . ($servis->tipeHp?->merk?->platform?->nama ? ' (' . $servis->tipeHp?->merk?->platform?->nama . ')' : '')) ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Dibatalkan Oleh</td>
                    <td style="text-transform: capitalize;">{{ $servis->dibatalkan_oleh ?? '—' }}</td>
                </tr>
                <tr>
                    <td>Alasan</td>
                    <td>{{ $servis->alasan_batal ?? '—' }}</td>
                </tr>
                <tr>
                    <td>Biaya Diagnosa</td>
                    <td>
                        @if ($servis->dibatalkan_oleh === 'admin')
                            Rp 0
                        @else
                            Rp {{ number_format($servis->ada_biaya_diagnosa ? $servis->biaya_diagnosa : 0, 0, ',', '.') }}
                        @endif
                    </td>
                </tr>
            </table>

            <div class="status-box">
                <span>STATUS PEMBAYARAN</span>
                <span>{{ strtoupper($servis->status_pembayaran->label()) }}</span>
            </div>
        </section>

        <footer class="section footer-note">
            <div>Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
            <div>Struk ini adalah bukti pembatalan unit servis HidayahService.</div>
        </footer>
    </article>

    @if (
        $servis->dibatalkan_oleh !== 'admin' &&
        $servis->ada_biaya_diagnosa &&
        $servis->biaya_diagnosa > 0 &&
        $servis->status_pembayaran === \App\Enums\StatusPembayaran::BelumDibayar
    )
        <div class="max-w-[560px] mx-auto w-full print:hidden">
            <x-metode-pembayaran-toko
                :qris="$qris"
                :rekenings="$rekenings"
                pesan="Di mohon untuk pelanggan segera membayar biaya diagnosa yang tertera dan konfirmasi pada admin apabila sudah membayar."
            />
        </div>
    @endif
</x-pelanggan-layout>
