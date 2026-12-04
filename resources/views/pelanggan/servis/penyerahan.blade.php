<x-pelanggan-layout title="Penyerahan Unit — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Penyerahan Unit — {{ $servis->kode_service }}
            </h1>
        </div>
        <x-status-badge variant="success" icon="inventory_2" :label="$servis->tahap->label()" />
    </x-slot>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">
                    {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} ({{ $servis->tipeHp?->merk?->platform?->nama }})
                </h2>
                <p class="text-xs text-on-surface-variant">Status Pembayaran: <strong>{{ $servis->status_pembayaran->label() }}</strong></p>
            </div>
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            @foreach ($servis->parts as $part)
                <dt class="text-on-surface-variant">{{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)</dt>
                <dd class="text-right font-semibold tabular-nums">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</dd>
            @endforeach

            <dt class="text-on-surface-variant border-t border-outline-variant pt-2">Biaya Jasa</dt>
            <dd class="text-right font-semibold border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['biaya_jasa'], 0, ',', '.') }}</dd>

            <dt class="font-semibold text-on-surface border-t border-outline-variant pt-2">Total Tagihan</dt>
            <dd class="text-right font-bold text-on-surface border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['total_tagihan'], 0, ',', '.') }}</dd>

            <dt class="text-on-surface-variant">DP Dibayar</dt>
            <dd class="text-right font-semibold tabular-nums">- Rp {{ number_format($ringkasan['total_dp'], 0, ',', '.') }}</dd>

            <dt class="font-bold text-primary border-t border-outline-variant pt-2">Sisa Bayar</dt>
            <dd class="text-right font-bold text-primary border-t border-outline-variant pt-2 tabular-nums">
                @if ($servis->status_pembayaran === \App\Enums\StatusPembayaran::Lunas)
                    Rp 0 (Lunas)
                @else
                    Rp {{ number_format($ringkasan['sisa_bayar'], 0, ',', '.') }}
                @endif
            </dd>
        </dl>

        @if ($servis->status_pembayaran !== \App\Enums\StatusPembayaran::Lunas)
            <x-metode-pembayaran-toko
                :qris="$qris"
                :rekenings="$rekenings"
                pesan="Di mohon untuk pelanggan segera membayar total tagihan service yang tertera dan konfirmasi pada admin apabila sudah membayar."
            />
        @endif

        <div class="border-t border-outline-variant pt-4 text-xs text-on-surface-variant">
            Masa Garansi: <strong>{{ $servis->garansi_nilai }} {{ ucfirst($servis->garansi_satuan ?? 'hari') }}</strong>
            @if ($servis->garansi_mulai_at)
                (Dimulai sejak {{ $servis->garansi_mulai_at->format('d M Y') }})
            @else
                (Mulai dihitung sejak unit diserahkan)
            @endif
        </div>
    </article>
</x-pelanggan-layout>
