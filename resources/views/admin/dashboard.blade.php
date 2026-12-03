<x-admin-layout title="Dashboard Admin — HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Dashboard</h1>
    </x-slot>

    <x-slot name="headerActions">
        <a href="{{ route('admin.servis.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors duration-120">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Penerimaan Servis</span>
        </a>
    </x-slot>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold text-on-surface-variant">Keuntungan Layanan</span>
            <span class="text-2xl font-bold {{ $keuntunganLayanan < 0 ? 'text-error' : 'text-success' }} tabular-nums">
                Rp {{ number_format($keuntunganLayanan, 0, ',', '.') }}
            </span>
            <span class="text-xs text-on-surface-variant">Hasil layanan bersih dibekukan</span>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold text-on-surface-variant">Kerugian Kerusakan</span>
            <span class="text-2xl font-bold text-error tabular-nums">
                Rp {{ number_format($kerugianKerusakan, 0, ',', '.') }}
            </span>
            <span class="text-xs text-on-surface-variant">Porsi layanan KR / KB / KK</span>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold text-on-surface-variant">Total Servis Aktif</span>
            <span class="text-2xl font-bold text-primary tabular-nums">{{ $totalServisAktif }} Unit</span>
            <span class="text-xs text-on-surface-variant">Diagnosa s.d. Penyerahan</span>
        </article>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Jumlah Servis per Tahap</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Diagnosa</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">{{ (int) ($counts['diagnosa'] ?? 0) }}</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Persetujuan</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">{{ (int) ($counts['persetujuan'] ?? 0) }}</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Perbaikan</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">{{ (int) ($counts['perbaikan'] ?? 0) }}</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Quality Control</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">{{ (int) ($counts['qc'] ?? 0) }}</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Penyerahan</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">{{ (int) ($counts['penyerahan'] ?? 0) }}</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Selesai</span>
                <p class="mt-1 text-lg font-bold text-success tabular-nums">{{ (int) ($counts['selesai'] ?? 0) }}</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <article class="lg:col-span-2 rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-on-surface">Servis yang Perlu Tindakan</h2>
                <a href="{{ route('admin.servis.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                        <tr>
                            <th class="py-2 pr-3">Kode</th>
                            <th class="py-2 pr-3">Unit &amp; Pelanggan</th>
                            <th class="py-2 pr-3">Tahap</th>
                            <th class="py-2">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($servisPerluTindakan as $servis)
                            <tr>
                                <td class="py-3 pr-3 font-mono font-semibold">{{ $servis->kode_service }}</td>
                                <td class="py-3 pr-3">
                                    {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} • {{ $servis->pelanggan?->name }}
                                </td>
                                <td class="py-3 pr-3">
                                    <x-status-badge variant="info" icon="info" :label="$servis->tahap->label()" />
                                </td>
                                <td class="py-3">
                                    @if ($servis->tahap === \App\Enums\TahapServis::Diagnosa)
                                        <a href="{{ route('admin.servis.diagnosa', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Diagnosa</a>
                                    @elseif ($servis->tahap === \App\Enums\TahapServis::Persetujuan)
                                        <a href="{{ route('admin.servis.persetujuan', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Tinjau</a>
                                    @elseif (in_array($servis->tahap, [\App\Enums\TahapServis::Perbaikan, \App\Enums\TahapServis::Qc], true))
                                        <a href="{{ route('admin.servis.perbaikan-qc', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Cek Stok/Label</a>
                                    @elseif ($servis->tahap === \App\Enums\TahapServis::Penyerahan)
                                        <a href="{{ route('admin.servis.penyerahan', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Pelunasan</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-xs text-on-surface-variant">Tidak ada servis aktif saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-on-surface">Stok Menipis</h2>
                <a href="{{ route('admin.stok-sparepart.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola Stok</a>
            </div>
            <ul class="divide-y divide-outline-variant text-sm">
                @forelse ($stokMenipis as $sparepart)
                    <li class="py-2.5 flex items-center justify-between">
                        <span>{{ $sparepart->nama }}</span>
                        @if ($sparepart->stok <= 0)
                            <span class="font-semibold text-error tabular-nums">Habis (0)</span>
                        @else
                            <span class="font-semibold text-warning tabular-nums">Sisa {{ $sparepart->stok }}</span>
                        @endif
                    </li>
                @empty
                    <li class="py-4 text-center text-xs text-on-surface-variant">Semua stok sparepart aman.</li>
                @endforelse
            </ul>
        </article>
    </section>
</x-admin-layout>
