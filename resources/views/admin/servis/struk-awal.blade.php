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

    @if (session('status'))
        <div class="rounded-lg border border-success/30 bg-success-container px-4 py-3 text-sm text-on-success-container">
            {{ session('status') }}
        </div>
    @endif

    <article class="max-w-lg mx-auto w-full rounded-xl bg-white border border-outline-variant p-6 shadow-sm flex flex-col gap-4">
        <header class="border-b border-dashed border-outline-variant pb-4 text-center">
            <h2 class="text-lg font-bold text-on-surface">HidayahService</h2>
            <p class="text-xs text-on-surface-variant">Struk Penerimaan Unit (Hanya Admin)</p>
        </header>

        <dl class="grid grid-cols-2 gap-y-2.5 text-sm">
            <dt class="text-on-surface-variant">Kode Service</dt>
            <dd class="font-mono font-semibold text-right">{{ $servis->kode_service }}</dd>

            <dt class="text-on-surface-variant">Unit HP</dt>
            <dd class="text-right">{{ $servis->tipeHp?->merk?->platform?->nama }} {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }}</dd>

            <dt class="text-on-surface-variant">Kategori</dt>
            <dd class="font-semibold text-right">{{ $servis->kategori->label() }}</dd>

            <dt class="text-on-surface-variant">Email Pelanggan</dt>
            <dd class="font-mono text-right">{{ $servis->pelanggan?->email }}</dd>

            <dt class="text-on-surface-variant">Password Sementara</dt>
            <dd class="font-mono font-semibold text-right">
                @if ($temporaryPassword)
                    {{ $temporaryPassword }}
                @else
                    <span class="font-sans text-xs font-normal text-on-surface-variant">Tidak ditampilkan ulang</span>
                @endif
            </dd>

            <dt class="text-on-surface-variant">Est. Diagnosa</dt>
            <dd class="text-right">{{ $servis->estimasi_diagnosa_at?->format('d M Y') }}</dd>

            <dt class="text-on-surface-variant">Est. Perbaikan</dt>
            <dd class="text-right">{{ $servis->estimasi_perbaikan_at?->format('d M Y') }}</dd>

            <dt class="text-on-surface-variant">Estimasi Nominal</dt>
            <dd class="font-semibold text-right">{{ $servis->estimasi_nominal ?: '—' }}</dd>
        </dl>

        @if ($servis->foto_awal_path)
            <div class="border-t border-outline-variant pt-3">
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
                class="border-t border-outline-variant pt-3 flex items-center justify-between gap-3"
            >
                @csrf
                <span class="text-xs text-on-surface-variant">Pelanggan lupa password sementara?</span>
                <button type="submit" class="px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-primary hover:bg-surface-low">
                    Reset Password Sementara
                </button>
            </form>
        @endif
    </article>
</x-admin-layout>
