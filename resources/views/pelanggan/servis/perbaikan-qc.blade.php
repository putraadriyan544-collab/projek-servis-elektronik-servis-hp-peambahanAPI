<x-pelanggan-layout title="Progress Perbaikan & QC — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Progress Perbaikan — {{ $servis->kode_service }}
            </h1>
        </div>
        <x-status-badge variant="info" icon="build" :label="$servis->tahap->label()" />
    </x-slot>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div>
            <h2 class="text-base font-semibold text-on-surface">
                {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} ({{ $servis->tipeHp?->merk?->platform?->nama }})
            </h2>
            <p class="text-xs text-on-surface-variant">
                Estimasi Selesai: {{ $servis->estimasi_perbaikan_at?->format('d M Y') ?? '—' }} •
                Status Pembayaran: <strong>{{ $servis->status_pembayaran->label() }}</strong>
            </p>
        </div>

        <div class="border-t border-outline-variant pt-4">
            <h3 class="text-sm font-semibold text-on-surface mb-2">Rincian Sparepart yang Disetujui</h3>
            <dl class="grid grid-cols-2 gap-y-2 text-sm">
                @foreach ($servis->parts->where('status_persetujuan', 'disetujui') as $part)
                    <dt class="text-on-surface-variant">
                        {{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)
                        @if ($part->is_tambahan)
                            <span class="text-xs text-primary">(Tambahan)</span>
                        @endif
                    </dt>
                    <dd class="text-right font-semibold tabular-nums">
                        Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}
                    </dd>
                @endforeach

                <dt class="text-on-surface-variant border-t border-outline-variant pt-2">DP Dibayar</dt>
                <dd class="text-right font-semibold border-t border-outline-variant pt-2 tabular-nums">
                    @php
                        $totalDp = $servis->pembayarans
                            ->where('jenis', \App\Enums\JenisPembayaran::Dp)
                            ->sum('nominal');
                    @endphp
                    Rp {{ number_format($totalDp, 0, ',', '.') }}
                </dd>
            </dl>
        </div>
    </article>
</x-pelanggan-layout>
