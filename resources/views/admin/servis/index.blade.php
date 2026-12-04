<x-admin-layout title="Daftar Servis — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Daftar Servis</h1>
    </x-slot>

    <x-slot name="headerActions">
        <a href="{{ route('admin.servis.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Penerimaan Baru</span>
        </a>
    </x-slot>

    <form method="GET" action="{{ route('admin.servis.index') }}" class="rounded-xl bg-white border border-outline-variant p-4 flex flex-col sm:flex-row gap-3">
        @if ($tahapFilter !== '')
            <input type="hidden" name="tahap" value="{{ $tahapFilter }}">
        @endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode, pelanggan, atau tipe HP..." class="flex-1 rounded-lg border border-outline-variant bg-white px-3.5 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg border border-outline-variant bg-surface-low text-sm font-semibold hover:bg-surface-container">Cari</button>
        @if ($search !== '')
            <a href="{{ route('admin.servis.index', $tahapFilter !== '' ? ['tahap' => $tahapFilter] : []) }}" class="px-4 py-2 rounded-lg border border-outline-variant text-sm font-semibold text-on-surface-variant hover:bg-surface-low text-center">Reset</a>
        @endif
    </form>

    <nav aria-label="Kategori Tahap Servis" class="flex flex-wrap gap-2">
        <a
            href="{{ route('admin.servis.index', $search !== '' ? ['q' => $search] : []) }}"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold border transition-colors {{ $tahapFilter === '' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant hover:bg-surface-low' }}"
        >
            <span>Semua</span>
            <span class="px-1.5 py-0.5 rounded-full text-[11px] tabular-nums {{ $tahapFilter === '' ? 'bg-white/20 text-on-primary' : 'bg-surface-low text-on-surface-variant' }}">
                {{ $totalSemua }}
            </span>
        </a>
        @foreach ($tahaps as $tahap)
            @php
                $isActive = $tahapFilter === $tahap->value;
                $count = (int) ($countsByTahap[$tahap->value] ?? 0);
                $params = ['tahap' => $tahap->value];
                if ($search !== '') {
                    $params['q'] = $search;
                }
            @endphp
            <a
                href="{{ route('admin.servis.index', $params) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold border transition-colors {{ $isActive ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant hover:bg-surface-low' }}"
            >
                <span>{{ $tahap->label() }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px] tabular-nums {{ $isActive ? 'bg-white/20 text-on-primary' : 'bg-surface-low text-on-surface-variant' }}">
                    {{ $count }}
                </span>
            </a>
        @endforeach
    </nav>

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Kode Servis</th>
                        <th class="px-4 py-3">Pelanggan & Unit</th>
                        <th class="px-4 py-3">Teknisi</th>
                        <th class="px-4 py-3">Tahap Perbaikan</th>
                        <th class="px-4 py-3">Status Bayar</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($servisList as $servis)
                        <tr>
                            <td class="px-4 py-3 font-mono font-semibold">{{ $servis->kode_service }}</td>
                            <td class="px-4 py-3">
                                {{ $servis->pelanggan?->name }} — {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }}
                            </td>
                            <td class="px-4 py-3">{{ $servis->teknisi?->name }}</td>
                            <td class="px-4 py-3">
                                <x-status-badge variant="info" icon="info" :label="$servis->tahap->label()" />
                            </td>
                            <td class="px-4 py-3">{{ $servis->status_pembayaran->label() }}</td>
                            <td class="px-4 py-3 space-x-2">
                                <a href="{{ route('admin.servis.struk-awal', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Struk Awal</a>
                                @if ($servis->tahap === \App\Enums\TahapServis::Diagnosa)
                                    <a href="{{ route('admin.servis.diagnosa', $servis) }}" class="text-xs font-semibold text-on-surface-variant hover:underline">Diagnosa</a>
                                @elseif ($servis->tahap === \App\Enums\TahapServis::Persetujuan)
                                    <a href="{{ route('admin.servis.persetujuan', $servis) }}" class="text-xs font-semibold text-warning hover:underline">Persetujuan</a>
                                @elseif (in_array($servis->tahap, [\App\Enums\TahapServis::Perbaikan, \App\Enums\TahapServis::Qc], true))
                                    <a href="{{ route('admin.servis.perbaikan-qc', $servis) }}" class="text-xs font-semibold text-info hover:underline">Perbaikan & QC</a>
                                @elseif (in_array($servis->tahap, [\App\Enums\TahapServis::Penyerahan, \App\Enums\TahapServis::Selesai], true))
                                    <a href="{{ route('admin.servis.penyerahan', $servis) }}" class="text-xs font-semibold text-success hover:underline">Penyerahan</a>
                                    @if ($servis->tahap === \App\Enums\TahapServis::Selesai && $servis->status_pembayaran === \App\Enums\StatusPembayaran::Lunas)
                                        <a href="{{ route('admin.servis.struk-selesai', $servis) }}" class="text-xs font-semibold text-primary hover:underline">Cetak Struk</a>
                                    @endif
                                @elseif ($servis->tahap === \App\Enums\TahapServis::Batal)
                                    <a href="{{ route('admin.servis.batal', $servis) }}" class="text-xs font-semibold text-error hover:underline">Struk Batal</a>
                                @endif
                                @if ($servis->sedang_part_tambahan)
                                    <a href="{{ route('admin.servis.part-tambahan', $servis) }}" class="text-xs font-semibold text-warning hover:underline">Part Tambahan</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-sm text-on-surface-variant">Belum ada data servis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($servisList->hasPages())
            <div class="p-4 border-t border-outline-variant">
                {{ $servisList->links() }}
            </div>
        @endif
    </section>
</x-admin-layout>
