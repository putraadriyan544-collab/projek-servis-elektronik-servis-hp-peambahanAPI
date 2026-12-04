<x-pelanggan-layout title="Detail Persetujuan — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Persetujuan — {{ $servis->kode_service }}</h1>
        </div>
        <x-status-badge variant="warning" icon="pending_actions" :label="$servis->tahap->label()" />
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

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">
                    {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} ({{ $servis->tipeHp?->merk?->platform?->nama }})
                </h2>
                <p class="text-xs text-on-surface-variant">Keputusan Admin: {{ $servis->keputusan_admin->label() }} • Keputusan Anda: {{ $servis->keputusan_pelanggan->label() }}</p>
            </div>
            @if ($servis->diwakilkan_admin)
                <x-status-badge variant="secondary" icon="admin_panel_settings" label="Diwakilkan Admin" />
            @endif
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            @foreach ($servis->parts as $part)
                <dt class="text-on-surface-variant">{{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)</dt>
                <dd class="text-right font-semibold tabular-nums">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</dd>
            @endforeach

            <dt class="text-on-surface-variant border-t border-outline-variant pt-2">Biaya Diagnosa (jika batal)</dt>
            <dd class="text-right font-semibold border-t border-outline-variant pt-2 tabular-nums">
                Rp {{ number_format($servis->ada_biaya_diagnosa ? $servis->biaya_diagnosa : 0, 0, ',', '.') }}
            </dd>

            <dt class="text-on-surface-variant">DP Wajib</dt>
            <dd class="text-right font-bold text-primary tabular-nums">
                {{ $servis->wajib_dp ? 'Rp '.number_format($servis->nominal_dp, 0, ',', '.') : 'Tidak Wajib' }}
            </dd>

            <dt class="text-on-surface-variant">Estimasi Garansi</dt>
            <dd class="text-right font-semibold">{{ $servis->garansi_nilai }} {{ ucfirst($servis->garansi_satuan ?? 'hari') }} (sejak unit diserahkan)</dd>
        </dl>

        @if ($servis->sedang_part_tambahan && isset($pengajuanAktif))
            <div class="rounded-lg bg-surface-low border border-outline-variant p-4 flex flex-col gap-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-semibold text-on-surface">Pengajuan Part Tambahan</h3>
                        <p class="text-xs text-on-surface-variant">Alasan Teknisi: {{ $pengajuanAktif->alasan }}</p>
                        <p class="text-xs text-on-surface-variant mt-1">
                            Keputusan Admin: {{ $pengajuanAktif->keputusan_admin->label() }} •
                            Keputusan Anda: {{ $pengajuanAktif->keputusan_pelanggan->label() }}
                        </p>
                    </div>
                    @if ($pengajuanAktif->diwakilkan_admin)
                        <x-status-badge variant="secondary" icon="admin_panel_settings" label="Diwakilkan Admin" />
                    @endif
                </div>

                @if ($pengajuanAktif->parts->isNotEmpty())
                    <dl class="grid grid-cols-2 gap-y-1 text-sm border-t border-outline-variant pt-2">
                        @foreach ($pengajuanAktif->parts as $partTambahan)
                            <dt class="text-on-surface-variant">{{ $partTambahan->nama_part_snapshot }} ({{ $partTambahan->jumlah }}x)</dt>
                            <dd class="text-right font-semibold tabular-nums">Rp {{ number_format($partTambahan->harga_jual_snapshot * $partTambahan->jumlah, 0, ',', '.') }}</dd>
                        @endforeach
                    </dl>
                @endif

                @if ($pengajuanAktif->keputusan_admin === \App\Enums\StatusKeputusan::Menunggu)
                    <p class="text-xs text-on-surface-variant">Menunggu keputusan Admin terlebih dahulu sebelum Anda memutuskan part tambahan.</p>
                @elseif (
                    $pengajuanAktif->keputusan_admin === \App\Enums\StatusKeputusan::Setuju &&
                    $pengajuanAktif->keputusan_pelanggan === \App\Enums\StatusKeputusan::Menunggu
                )
                    <div class="flex flex-wrap justify-end gap-3 pt-2">
                        <form method="POST" action="{{ route('pelanggan.servis.part-tambahan.keputusan', [$servis, $pengajuanAktif]) }}">
                            @csrf
                            <input type="hidden" name="keputusan" value="tolak">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-error text-on-error text-sm font-semibold">Tolak Part Tambahan</button>
                        </form>
                        <form method="POST" action="{{ route('pelanggan.servis.part-tambahan.keputusan', [$servis, $pengajuanAktif]) }}">
                            @csrf
                            <input type="hidden" name="keputusan" value="setuju">
                            <button type="submit" class="px-5 py-2 rounded-lg bg-success text-on-success text-sm font-semibold">Setuju Part Tambahan</button>
                        </form>
                    </div>
                @endif
            </div>
        @elseif ($servis->keputusan_admin === \App\Enums\StatusKeputusan::Menunggu)
            <div class="rounded-lg bg-surface-low border border-outline-variant p-3 text-xs text-on-surface-variant">
                Menunggu keputusan Admin terlebih dahulu sebelum pembayaran DP atau tindakan lanjutan tersedia.
            </div>
        @else
            @if ($servis->wajib_dp)
                <div class="rounded-lg bg-warning-container text-on-warning-container p-3 text-xs">
                    <strong>Perhatian:</strong> Setelah Anda membayar DP sebesar Rp {{ number_format($servis->nominal_dp, 0, ',', '.') }}, Anda tidak dapat membatalkan servis ini. Pembayaran DP dapat dilakukan di toko atau melalui metode pembayaran di bawah dan dicatat oleh Admin.
                </div>

                @if ($servis->nominal_dp > 0 && $servis->status_pembayaran === \App\Enums\StatusPembayaran::BelumDibayar)
                    <x-metode-pembayaran-toko
                        :qris="$qris"
                        :rekenings="$rekenings"
                        pesan="Di mohon untuk pelanggan segera membayar DP yang tertera dan konfirmasi pada admin apabila sudah membayar."
                    />
                @endif
            @endif

            @if ($servis->keputusan_pelanggan === \App\Enums\StatusKeputusan::Menunggu)
                <div class="flex flex-wrap justify-end gap-3">
                    @if ($servis->status_pembayaran !== \App\Enums\StatusPembayaran::Dp)
                        <form
                            method="POST"
                            action="{{ route('pelanggan.servis.persetujuan.store', $servis) }}"
                            data-confirm-title="Batalkan Perbaikan"
                            data-confirm-message="Apakah Anda yakin ingin menolak dan membatalkan perbaikan servis ini?"
                            data-confirm-button="Ya, Batalkan"
                            data-confirm-variant="danger"
                        >
                            @csrf
                            <input type="hidden" name="keputusan" value="tolak">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-error text-on-error text-sm font-semibold">Tolak</button>
                        </form>
                    @endif
                    <form
                        method="POST"
                        action="{{ route('pelanggan.servis.persetujuan.store', $servis) }}"
                        data-confirm-title="Setujui Perbaikan"
                        data-confirm-message="Apakah Anda yakin menyetujui estimasi perbaikan dan rincian biaya ini?"
                        data-confirm-button="Ya, Setuju"
                        data-confirm-variant="primary"
                    >
                        @csrf
                        <input type="hidden" name="keputusan" value="setuju">
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-success text-on-success text-sm font-semibold">Setuju</button>
                    </form>
                </div>
            @endif
        @endif
    </article>
</x-pelanggan-layout>
