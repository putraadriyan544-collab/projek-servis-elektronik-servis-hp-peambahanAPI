@props([
    'qris' => null,
    'rekenings' => collect(),
    'pesan' => 'Di mohon untuk pelanggan segera melakukan pembayaran dan konfirmasi pada admin apabila sudah membayar.',
])

<section class="border-t border-outline-variant pt-4 flex flex-col gap-4">
    <div class="rounded-lg border border-warning/30 bg-warning-container px-4 py-3 text-sm font-medium text-on-warning-container">
        {{ $pesan }}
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
