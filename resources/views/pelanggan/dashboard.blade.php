<x-pelanggan-layout title="Servis Saya — Pelanggan HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Servis Saya</h1>
    </x-slot>

    <section class="flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Servis Aktif</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($servisAktif as $servis)
                <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-sm font-bold">{{ $servis->kode_service }}</span>
                        <x-status-badge variant="info" icon="info" :label="$servis->tahap->label()" />
                    </div>
                    <h3 class="text-base font-semibold">
                        {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }}
                    </h3>
                    <p class="text-xs text-on-surface-variant">
                        Status Bayar: {{ $servis->status_pembayaran->label() }} • Est. Perbaikan: {{ $servis->estimasi_perbaikan_at?->format('d M Y') }}
                    </p>
                    @if ($servis->tahap === \App\Enums\TahapServis::Diagnosa)
                        <div class="flex justify-end">
                            <a href="{{ route('pelanggan.servis.diagnosa', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Lihat Detail</a>
                        </div>
                    @elseif ($servis->tahap === \App\Enums\TahapServis::Persetujuan)
                        <div class="flex justify-end">
                            <a href="{{ route('pelanggan.servis.persetujuan', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Tinjau & Putuskan</a>
                        </div>
                    @elseif (in_array($servis->tahap, [\App\Enums\TahapServis::Perbaikan, \App\Enums\TahapServis::Qc], true))
                        <div class="flex justify-end">
                            <a href="{{ route('pelanggan.servis.perbaikan-qc', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Lihat Progress</a>
                        </div>
                    @elseif ($servis->tahap === \App\Enums\TahapServis::Penyerahan)
                        <div class="flex justify-end">
                            <a href="{{ route('pelanggan.servis.penyerahan', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Detail Penyerahan</a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="md:col-span-2 rounded-xl bg-white border border-outline-variant p-6 text-center text-sm text-on-surface-variant">
                    Tidak ada servis aktif saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <section class="flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Servis</h2>
        <div class="flex flex-col gap-3">
            @forelse ($riwayatServis as $servis)
                <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm font-bold">{{ $servis->kode_service }}</span>
                            <x-status-badge :variant="$servis->tahap === \App\Enums\TahapServis::Selesai ? 'success' : 'error'" icon="info" :label="$servis->tahap->label()" />
                        </div>
                        <p class="mt-1 text-sm font-semibold">{{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-on-surface-variant">{{ $servis->status_pembayaran->label() }}</span>
                        @if ($servis->tahap === \App\Enums\TahapServis::Batal)
                            <a href="{{ route('pelanggan.servis.batal', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Lihat Detail Batal</a>
                        @elseif ($servis->tahap === \App\Enums\TahapServis::Selesai)
                            <a href="{{ route('pelanggan.servis.penyerahan', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Lihat Rincian</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-xl bg-white border border-outline-variant p-6 text-center text-sm text-on-surface-variant">
                    Belum ada riwayat servis.
                </div>
            @endforelse
        </div>
    </section>
</x-pelanggan-layout>
