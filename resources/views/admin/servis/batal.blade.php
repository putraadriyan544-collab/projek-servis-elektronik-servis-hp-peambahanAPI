<x-admin-layout title="Perbaikan Batal & Struk Batal — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Perbaikan Batal &amp; Struk Batal</h1>
    </x-slot>

    <x-slot name="headerActions">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold">
            <span class="material-symbols-outlined text-base" aria-hidden="true">print</span>
            <span>Cetak Struk Batal</span>
        </button>
    </x-slot>

    <x-struk-styles />

    @if (session('status'))
        <div class="max-w-[560px] mx-auto w-full rounded-lg border border-success/30 bg-success-container px-4 py-3 text-sm text-on-success-container print:hidden">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="max-w-[560px] mx-auto w-full rounded-lg border border-error/30 bg-error-container px-4 py-3 text-sm text-on-error-container print:hidden">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <article class="receipt">
        <header class="receipt-header">
            <h2>HidayahService</h2>
            <p>STRUK PEMBATALAN SERVIS</p>
            <p class="mono">{{ $servis->kode_service }}</p>
        </header>

        <section class="section">
            <h3 class="section-title">Informasi Servis &amp; Pembatalan</h3>
            <table class="kv-table">
                <tr>
                    <td>Pelanggan</td>
                    <td>{{ $servis->pelanggan?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Unit HP</td>
                    <td>{{ trim(($servis->tipeHp?->merk?->nama ?? '') . ' ' . ($servis->tipeHp?->nama ?? '')) ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Keluhan</td>
                    <td>{{ $servis->keluhan }}</td>
                </tr>
                <tr>
                    <td>Kondisi Unit</td>
                    <td>{{ $servis->kondisi_awal }}</td>
                </tr>
                <tr>
                    <td>Dibatalkan Oleh</td>
                    <td style="text-transform: capitalize;">{{ $servis->dibatalkan_oleh ?? '—' }}</td>
                </tr>
                <tr>
                    <td>Alasan Batal</td>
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

        @if ($servis->parts->isNotEmpty())
            <section class="section">
                <h3 class="section-title">Sparepart Saat Diagnosa</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="qty">Qty</th>
                            <th class="num">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($servis->parts as $part)
                            <tr>
                                <td>{{ $part->nama_part_snapshot }}</td>
                                <td class="qty">{{ $part->jumlah }}x</td>
                                <td class="num">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif

        @if ($servis->pembayarans->isNotEmpty())
            <section class="section">
                <h3 class="section-title">Catatan Uang Masuk / Keluar</h3>
                <table class="items-table">
                    <tbody>
                        @foreach ($servis->pembayarans as $bayar)
                            <tr>
                                <td>{{ $bayar->jenis->label() }} ({{ $bayar->metode->label() }})</td>
                                <td class="num">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif

        <footer class="section footer-note">
            <div>Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
            <div>Struk ini adalah bukti pembatalan unit servis HidayahService.</div>
        </footer>
    </article>

    @if ($servis->dibatalkan_oleh === 'pelanggan' && $servis->ada_biaya_diagnosa && $servis->biaya_diagnosa > 0 && $servis->status_pembayaran === \App\Enums\StatusPembayaran::BelumDibayar)
        <div class="max-w-[560px] mx-auto w-full print:hidden">
            <form
                method="POST"
                action="{{ route('admin.servis.batal.bayar-diagnosa', $servis) }}"
                data-confirm-title="Konfirmasi Pembayaran Biaya Diagnosa"
                data-confirm-message="Pastikan biaya diagnosa sudah diterima. Catat sebagai Lunas?"
                data-confirm-button="Ya, Catat Lunas"
                data-confirm-variant="warning"
                class="rounded-lg border border-outline-variant bg-white p-4 flex flex-wrap gap-2 items-center justify-end"
            >
                @csrf
                <select name="metode" required class="rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                    @foreach ($metodes as $metode)
                        <option value="{{ $metode->value }}">{{ $metode->label() }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold">
                    Catat Lunas Biaya Diagnosa
                </button>
            </form>
        </div>
    @endif
</x-admin-layout>
