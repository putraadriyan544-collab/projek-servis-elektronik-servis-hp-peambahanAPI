<x-teknisi-layout title="Daftar Tugas — Teknisi HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Daftar Tugas Saya</h1>
    </x-slot>

    <form method="GET" action="{{ route('teknisi.dashboard') }}" class="rounded-xl bg-white border border-outline-variant p-4 flex flex-col sm:flex-row gap-3">
        @if ($tahapFilter !== '')
            <input type="hidden" name="tahap" value="{{ $tahapFilter }}">
        @endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode servis atau tipe HP..." class="flex-1 rounded-lg border border-outline-variant bg-white px-3.5 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg border border-outline-variant bg-surface-low text-sm font-semibold hover:bg-surface-container">Cari</button>
        @if ($search !== '')
            <a href="{{ route('teknisi.dashboard', $tahapFilter !== '' ? ['tahap' => $tahapFilter] : []) }}" class="px-4 py-2 rounded-lg border border-outline-variant text-sm font-semibold text-on-surface-variant hover:bg-surface-low text-center">Reset</a>
        @endif
    </form>

    <nav aria-label="Kategori Tahap Tugas Teknisi" class="flex flex-wrap gap-2">
        <a
            href="{{ route('teknisi.dashboard', $search !== '' ? ['q' => $search] : []) }}"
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
                href="{{ route('teknisi.dashboard', $params) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold border transition-colors {{ $isActive ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant hover:bg-surface-low' }}"
            >
                <span>{{ $tahap->label() }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px] tabular-nums {{ $isActive ? 'bg-white/20 text-on-primary' : 'bg-surface-low text-on-surface-variant' }}">
                    {{ $count }}
                </span>
            </a>
        @endforeach
    </nav>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($tugas as $item)
            <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-sm font-bold text-on-surface">{{ $item->kode_service }}</span>
                    <x-status-badge variant="info" icon="info" :label="$item->tahap->label()" />
                </div>
                <div>
                    <h2 class="text-base font-semibold text-on-surface">
                        {{ $item->tipeHp?->merk?->nama }} {{ $item->tipeHp?->nama }}
                    </h2>
                    <p class="text-xs text-on-surface-variant">Keluhan: {{ $item->keluhan }}</p>
                </div>
                @if ($item->tahap === \App\Enums\TahapServis::Diagnosa)
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.diagnosa', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                            Kerjakan Diagnosa
                        </a>
                    </div>
                @elseif ($item->tahap === \App\Enums\TahapServis::Persetujuan)
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.persetujuan', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-low">
                            Lihat Persetujuan
                        </a>
                    </div>
                @elseif ($item->tahap === \App\Enums\TahapServis::Perbaikan)
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.perbaikan', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                            Perbaikan & Kerusakan
                        </a>
                    </div>
                @elseif (in_array($item->tahap, [\App\Enums\TahapServis::Qc, \App\Enums\TahapServis::Penyerahan, \App\Enums\TahapServis::Selesai], true))
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.qc-penyerahan', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-low">
                            QC &amp; Penyerahan
                        </a>
                    </div>
                @endif
            </article>
        @empty
            <div class="md:col-span-2 rounded-xl bg-white border border-outline-variant p-6 text-center text-sm text-on-surface-variant">
                Belum ada tugas servis yang ditugaskan kepada Anda.
            </div>
        @endforelse
    </section>

    @if ($tugas->hasPages())
        <div>{{ $tugas->links() }}</div>
    @endif
</x-teknisi-layout>
