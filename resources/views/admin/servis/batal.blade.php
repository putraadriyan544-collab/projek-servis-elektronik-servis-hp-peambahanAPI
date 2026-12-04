<x-admin-layout title="Perbaikan Batal & Struk Batal — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Perbaikan Batal & Struk Batal</h1>
    </x-slot>

    <x-slot name="headerActions">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold">
            <span class="material-symbols-outlined text-base" aria-hidden="true">print</span>
            <span>Cetak Struk Batal</span>
        </button>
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

    <article class="max-w-xl mx-auto w-full rounded-xl bg-white border border-outline-variant p-6 shadow-sm flex flex-col gap-4">
        <header class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div>
                <span class="font-mono text-base font-bold">{{ $servis->kode_service }}</span>
                <p class="text-xs text-on-surface-variant">
                    {{ $servis->pelanggan?->name }} • {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }}
                </p>
            </div>
            <x-status-badge variant="error" icon="cancel" label="Perbaikan Batal" />
        </header>

        <dl class="grid grid-cols-2 gap-y-2 text-sm">
            <dt class="text-on-surface-variant">Keluhan</dt>
            <dd class="text-right">{{ $servis->keluhan }}</dd>

            <dt class="text-on-surface-variant">Kondisi Unit</dt>
            <dd class="text-right">{{ $servis->kondisi_awal }}</dd>

            <dt class="text-on-surface-variant">Dibatalkan Oleh</dt>
            <dd class="text-right font-semibold capitalize">{{ $servis->dibatalkan_oleh ?? '—' }}</dd>

            <dt class="text-on-surface-variant">Alasan Batal</dt>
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

        @if ($servis->parts->isNotEmpty())
            <div class="border-t border-outline-variant pt-3">
                <h2 class="text-xs font-semibold text-on-surface-variant mb-2">Sparepart Saat Diagnosa</h2>
                <ul class="space-y-1 text-xs">
                    @foreach ($servis->parts as $part)
                        <li class="flex justify-between">
                            <span>{{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)</span>
                            <span class="tabular-nums">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($servis->pembayarans->isNotEmpty())
            <div class="border-t border-outline-variant pt-3">
                <h2 class="text-xs font-semibold text-on-surface-variant mb-2">Catatan Uang Masuk / Keluar</h2>
                <ul class="space-y-1 text-xs">
                    @foreach ($servis->pembayarans as $bayar)
                        <li class="flex justify-between">
                            <span>{{ $bayar->jenis->label() }} ({{ $bayar->metode->label() }})</span>
                            <span class="font-semibold tabular-nums">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($servis->dibatalkan_oleh === 'pelanggan' && $servis->ada_biaya_diagnosa && $servis->biaya_diagnosa > 0 && $servis->status_pembayaran === \App\Enums\StatusPembayaran::BelumDibayar)
            <form
                method="POST"
                action="{{ route('admin.servis.batal.bayar-diagnosa', $servis) }}"
                data-confirm-title="Konfirmasi Pembayaran Biaya Diagnosa"
                data-confirm-message="Pastikan biaya diagnosa sudah diterima. Catat sebagai Lunas?"
                data-confirm-button="Ya, Catat Lunas"
                data-confirm-variant="warning"
                class="border-t border-outline-variant pt-3 flex flex-wrap gap-2 items-center justify-end"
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
        @endif
    </article>
</x-admin-layout>
