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
            <section class="border-t border-outline-variant pt-4 flex flex-col gap-4">
                <div class="rounded-lg border border-warning/30 bg-warning-container px-4 py-3 text-sm font-medium text-on-warning-container">
                    Di mohon untuk pelanggan segera membayar total tagihan service yang tertera dan konfirmasi pada admin apabila sudah membayar.
                </div>

                @if ($qris?->qris_path || $rekenings->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if ($qris?->qris_path)
                            <div class="rounded-xl border border-outline-variant bg-surface-low p-4 flex flex-col items-center gap-2 text-center">
                                <h3 class="text-sm font-semibold text-on-surface">Scan QRIS Toko</h3>
                                <img
                                    src="{{ route('metode-pembayaran.qris', ['v' => $qris->updated_at?->timestamp]) }}"
                                    alt="QRIS Toko {{ $qris->nama_pemilik }}"
                                    class="max-h-60 w-auto rounded-lg border border-outline-variant bg-white p-2 object-contain"
                                >
                                @if ($qris->nama_pemilik)
                                    <p class="text-xs text-on-surface-variant">
                                        a.n. <strong class="text-on-surface">{{ $qris->nama_pemilik }}</strong>
                                    </p>
                                @endif
                            </div>
                        @endif

                        @if ($rekenings->isNotEmpty())
                            <div class="rounded-xl border border-outline-variant bg-surface-low p-4 flex flex-col gap-3">
                                <h3 class="text-sm font-semibold text-on-surface">Transfer Rekening Bank</h3>
                                <ul class="flex flex-col gap-2">
                                    @foreach ($rekenings as $rekening)
                                        <li class="rounded-lg border border-outline-variant bg-white px-3 py-2.5 flex flex-col gap-0.5">
                                            <span class="text-xs font-semibold text-primary uppercase tracking-wide">{{ $rekening->nama_bank }}</span>
                                            <span class="text-sm font-bold font-mono text-on-surface">{{ $rekening->nomor_rekening }}</span>
                                            <span class="text-xs text-on-surface-variant">a.n. {{ $rekening->nama_pemilik }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif
            </section>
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
