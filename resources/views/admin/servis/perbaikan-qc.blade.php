<x-admin-layout title="Perbaikan & QC — Admin HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('admin.servis.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Servis</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Perbaikan & QC — {{ $servis->kode_service }}
            </h1>
        </div>
        <div class="flex items-center gap-2">
            @if ($servis->sedang_part_tambahan)
                <a href="{{ route('admin.servis.part-tambahan', $servis) }}" class="px-3 py-1.5 rounded-lg bg-warning text-on-warning text-xs font-semibold">
                    Kelola Part Tambahan
                </a>
            @endif
            <x-status-badge variant="info" icon="build" :label="$servis->tahap->label()" />
        </div>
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

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">
                    {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} • {{ $servis->pelanggan?->name }}
                </h2>
                <p class="text-xs text-on-surface-variant">Teknisi: {{ $servis->teknisi?->name }}</p>
            </div>
            <span class="text-xs text-on-surface-variant">Status Pembayaran: {{ $servis->status_pembayaran->label() }}</span>
        </div>

        <h3 class="text-sm font-semibold text-on-surface mt-2">Sparepart Terpasang</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Jenis</th>
                        <th class="py-2 pr-3">Jumlah</th>
                        <th class="py-2 pr-3">Harga Jual</th>
                        <th class="py-2">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($servis->parts as $part)
                        <tr>
                            <td class="py-2 pr-3 font-medium">{{ $part->nama_part_snapshot }}</td>
                            <td class="py-2 pr-3 text-xs">{{ $part->is_tambahan ? 'Part Tambahan' : 'Awal' }}</td>
                            <td class="py-2 pr-3 tabular-nums">{{ $part->jumlah }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</td>
                            <td class="py-2 text-xs">{{ $part->status_stok->label() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Laporan Kerusakan & Label KR/KB/KK</h2>
        @if ($servis->laporanKerusakans->isEmpty())
            <p class="text-sm text-on-surface-variant">Belum ada laporan kerusakan pada servis ini.</p>
        @else
            <div class="space-y-4">
                @foreach ($servis->laporanKerusakans as $laporan)
                    <div class="rounded-lg border border-outline-variant p-4 flex flex-col gap-3">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-sm">
                                    {{ $laporan->sparepart?->nama }} ({{ $laporan->jumlah }}x) — Teknisi: {{ $laporan->teknisi?->name }}
                                </p>
                                <p class="text-xs text-on-surface-variant mt-1">{{ $laporan->kronologi }}</p>
                                <p class="text-xs text-on-surface mt-1">
                                    Harga Beli: Rp {{ number_format($laporan->harga_beli_snapshot, 0, ',', '.') }} •
                                    Total Kerugian Modal: <strong>Rp {{ number_format($laporan->total_kerugian_modal, 0, ',', '.') }}</strong>
                                </p>
                                @if ($laporan->label)
                                    <p class="text-xs text-on-surface-variant mt-1">
                                        Beban Teknisi ({{ $laporan->persen_teknisi_snapshot }}%): Rp {{ number_format($laporan->nominal_teknisi, 0, ',', '.') }} •
                                        Beban Layanan: Rp {{ number_format($laporan->nominal_layanan, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('servis.foto-kerusakan', [$servis, $laporan]) }}" target="_blank" class="text-xs font-semibold text-primary hover:underline">
                                    Foto Bukti
                                </a>
                                @if ($laporan->label)
                                    <x-status-badge variant="warning" icon="label" :label="$laporan->label->value" />
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-3">
                            @if (! in_array($servis->tahap, [\App\Enums\TahapServis::Selesai, \App\Enums\TahapServis::Batal], true))
                                <form method="POST" action="{{ route('admin.servis.kerusakan.label', [$servis, $laporan]) }}" class="flex items-center gap-2">
                                    @csrf
                                    <select name="label" required class="rounded-lg border border-outline-variant bg-white px-2.5 py-1.5 text-xs">
                                        @foreach (\App\Enums\LabelKerusakan::cases() as $labelCase)
                                            <option value="{{ $labelCase->value }}" @selected($laporan->label === $labelCase)>
                                                {{ $labelCase->value }} — {{ $labelCase->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">
                                        Simpan Label
                                    </button>
                                </form>
                            @endif

                            <div>
                                @if ($laporan->status_penggantian === \App\Enums\StatusStokPart::BelumDikeluarkan)
                                    <form
                                        method="POST"
                                        action="{{ route('admin.servis.kerusakan.stok-pengganti', [$servis, $laporan]) }}"
                                        data-confirm-title="Konfirmasi Stok Pengganti"
                                        data-confirm-message="Apakah Anda yakin ingin mengeluarkan stok pengganti untuk laporan kerusakan ini?"
                                        data-confirm-button="Ya, Keluarkan Stok"
                                        data-confirm-variant="warning"
                                    >
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-success text-on-success text-xs font-semibold">
                                            Keluarkan Stok Pengganti
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold text-success">Stok Pengganti Sudah Dikeluarkan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </article>
</x-admin-layout>
