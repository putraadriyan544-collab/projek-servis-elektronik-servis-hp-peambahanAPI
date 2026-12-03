<x-admin-layout title="Part Tambahan — Admin HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('admin.servis.perbaikan-qc', $servis) }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Perbaikan & QC</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Part Tambahan — {{ $servis->kode_service }}
            </h1>
        </div>
        <x-status-badge variant="warning" icon="add_circle" :label="$servis->tahap->label()" />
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

    @if (! $pengajuanAktif)
        <div class="rounded-xl bg-white border border-outline-variant p-6 text-sm text-on-surface-variant">
            Belum ada pengajuan part tambahan untuk servis ini.
        </div>
    @else
        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-on-surface">Pengajuan Part Tambahan</h2>
                    <p class="text-xs text-on-surface-variant">Alasan Teknisi: {{ $pengajuanAktif->alasan }}</p>
                    <p class="text-xs text-on-surface-variant mt-1">
                        Keputusan Admin: <strong>{{ $pengajuanAktif->keputusan_admin->label() }}</strong> •
                        Keputusan Pelanggan: <strong>{{ $pengajuanAktif->keputusan_pelanggan->label() }}</strong>
                        @if ($pengajuanAktif->diwakilkan_admin)
                            <span class="ml-1 font-semibold text-primary">(Diwakilkan Admin)</span>
                        @endif
                    </p>
                </div>
                <span class="text-xs font-semibold uppercase px-2.5 py-1 rounded bg-surface-low border border-outline-variant">
                    Status: {{ $pengajuanAktif->status }}
                </span>
            </div>

            <div class="overflow-x-auto border-t border-outline-variant pt-4">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                        <tr>
                            <th class="py-2 pr-3">Sparepart Tambahan</th>
                            <th class="py-2 pr-3">Jumlah</th>
                            <th class="py-2 pr-3">Harga Jual</th>
                            <th class="py-2 pr-3">Status Stok</th>
                            <th class="py-2">Aksi Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($pengajuanAktif->parts as $part)
                            <tr>
                                <td class="py-2 pr-3 font-medium">{{ $part->nama_part_snapshot }}</td>
                                <td class="py-2 pr-3 tabular-nums">{{ $part->jumlah }}</td>
                                <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</td>
                                <td class="py-2 pr-3 text-xs">{{ $part->status_stok->label() }}</td>
                                <td class="py-2">
                                    @if (
                                        $pengajuanAktif->keputusan_admin === \App\Enums\StatusKeputusan::Setuju &&
                                        $pengajuanAktif->keputusan_pelanggan === \App\Enums\StatusKeputusan::Setuju &&
                                        $part->status_stok === \App\Enums\StatusStokPart::BelumDikeluarkan
                                    )
                                        <form method="POST" action="{{ route('admin.servis.part-tambahan.stok.keluarkan', [$servis, $part]) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded bg-primary text-on-primary text-xs font-semibold">
                                                Keluarkan Stok
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-on-surface-variant">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-xs text-on-surface-variant">
                                    Teknisi belum mengisi part tambahan pada diagnosa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pengajuanAktif->status === 'persetujuan')
                <div class="flex flex-wrap items-center gap-3 border-t border-outline-variant pt-4">
                    @if ($pengajuanAktif->keputusan_admin === \App\Enums\StatusKeputusan::Menunggu)
                        <form method="POST" action="{{ route('admin.servis.part-tambahan.keputusan', [$servis, $pengajuanAktif]) }}">
                            @csrf
                            <input type="hidden" name="keputusan" value="setuju">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-success text-on-success text-xs font-semibold">
                                Admin Setuju
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.servis.part-tambahan.keputusan', [$servis, $pengajuanAktif]) }}">
                            @csrf
                            <input type="hidden" name="keputusan" value="tolak">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-error text-on-error text-xs font-semibold">
                                Admin Tolak
                            </button>
                        </form>
                    @endif

                    @if (
                        $pengajuanAktif->keputusan_admin === \App\Enums\StatusKeputusan::Setuju &&
                        $pengajuanAktif->keputusan_pelanggan === \App\Enums\StatusKeputusan::Menunggu
                    )
                        <form method="POST" action="{{ route('admin.servis.part-tambahan.wakili', [$servis, $pengajuanAktif]) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg border border-primary text-primary text-xs font-semibold">
                                Wakili Pelanggan (Setuju)
                            </button>
                        </form>
                    @endif
                </div>
            @endif

            @if ($pengajuanAktif->status === 'persetujuan')
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-outline-variant pt-4">
                    <form method="POST" action="{{ route('admin.servis.part-tambahan.lanjut', [$servis, $pengajuanAktif]) }}">
                        @csrf
                        <button type="submit" class="px-5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold">
                            Lanjut Perbaikan
                        </button>
                    </form>

                    @if (
                        $pengajuanAktif->keputusan_admin === \App\Enums\StatusKeputusan::Tolak ||
                        $pengajuanAktif->keputusan_pelanggan === \App\Enums\StatusKeputusan::Tolak
                    )
                        <form method="POST" action="{{ route('admin.servis.part-tambahan.batal-khusus', [$servis, $pengajuanAktif]) }}" class="flex flex-wrap items-center gap-2">
                            @csrf
                            <input type="text" name="alasan_batal" required placeholder="Alasan pembatalan khusus..." class="rounded-lg border border-error/40 px-3 py-1.5 text-xs">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-error text-on-error text-xs font-semibold">
                                Batalkan Servis (Pembatalan Khusus)
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </article>
    @endif
</x-admin-layout>
