<x-admin-layout title="Struk Awal — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Struk Awal Penerimaan Servis</h1>
    </x-slot>

    <x-slot name="headerActions">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
            <span class="material-symbols-outlined text-base" aria-hidden="true">print</span>
            <span>Cetak Struk</span>
        </button>
    </x-slot>

    <x-struk-styles />

    @if (session('status'))
        <div class="max-w-[560px] mx-auto w-full rounded-lg border border-success/30 bg-success-container px-4 py-3 text-sm text-on-success-container print:hidden">
            {{ session('status') }}
        </div>
    @endif

    <article class="receipt">
        <header class="receipt-header">
            <h2>HidayahService</h2>
            <p>STRUK PENERIMAAN SERVIS (ADMIN)</p>
            <p class="mono">{{ $servis->kode_service }}</p>
        </header>

        <section class="section">
            <h3 class="section-title">Informasi Servis</h3>
            <table class="kv-table">
                <tr>
                    <td>Pelanggan</td>
                    <td>{{ $servis->pelanggan?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Email Pelanggan</td>
                    <td class="mono">{{ $servis->pelanggan?->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Unit HP</td>
                    <td>{{ trim(($servis->tipeHp?->merk?->platform?->nama ?? '') . ' ' . ($servis->tipeHp?->merk?->nama ?? '') . ' ' . ($servis->tipeHp?->nama ?? '')) ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Kategori</td>
                    <td>{{ $servis->kategori->label() }}</td>
                </tr>
            </table>
        </section>

        <section class="section">
            <h3 class="section-title">Estimasi &amp; Akses Pelanggan</h3>
            <table class="kv-table">
                <tr>
                    <td>Password Sementara</td>
                    <td class="mono">
                        @if ($temporaryPassword)
                            {{ $temporaryPassword }}
                        @else
                            <span class="muted">Tidak ditampilkan ulang</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Est. Diagnosa</td>
                    <td>{{ $servis->estimasi_diagnosa_at?->format('d M Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Est. Perbaikan</td>
                    <td>{{ $servis->estimasi_perbaikan_at?->format('d M Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Estimasi Nominal</td>
                    <td>{{ $servis->estimasi_nominal ?: '—' }}</td>
                </tr>
            </table>
        </section>

        <footer class="section footer-note">
            <div>Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
            <div>Simpan struk ini sebagai bukti penerimaan unit servis.</div>
        </footer>
    </article>

    <div class="max-w-[560px] mx-auto w-full flex flex-col gap-3 print:hidden">
        @if ($servis->foto_awal_path)
            <div class="rounded-lg border border-outline-variant bg-white px-4 py-3">
                <a href="{{ route('servis.foto-awal', $servis) }}" target="_blank" class="text-xs font-semibold text-primary hover:underline">
                    Lihat Foto Kondisi Awal (Privat)
                </a>
            </div>
        @endif

        @if ($temporaryPassword)
            <p class="text-xs text-on-warning-container bg-warning-container rounded-lg p-3">
                Catat atau cetak password sementara ini sekarang. Password wajib diganti saat login pertama dan tidak akan ditampilkan lagi saat cetak ulang.
            </p>
        @else
            <form
                method="POST"
                action="{{ route('admin.servis.reset-password-pelanggan', $servis) }}"
                data-confirm-title="Konfirmasi Reset Password"
                data-confirm-message="Apakah Anda yakin ingin membuat password sementara baru untuk pelanggan ini?"
                data-confirm-button="Ya, Reset Password"
                data-confirm-variant="warning"
                class="rounded-lg border border-outline-variant bg-white px-4 py-3 flex items-center justify-between gap-3"
            >
                @csrf
                <span class="text-xs text-on-surface-variant">Pelanggan lupa password sementara?</span>
                <button type="submit" class="px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-primary hover:bg-surface-low">
                    Reset Password Sementara
                </button>
            </form>
        @endif
    </div>
</x-admin-layout>
