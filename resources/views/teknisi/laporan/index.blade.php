<x-teknisi-layout title="Laporan Komisi & Kerusakan — Teknisi HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Laporan Komisi &amp; Kerusakan Saya</h1>
    </x-slot>

    <form method="GET" action="{{ route('teknisi.laporan.index') }}" class="rounded-xl bg-white border border-outline-variant p-4 flex flex-wrap items-end gap-3">
        <div>
            <label for="dari" class="block text-xs font-semibold text-on-surface">Dari Tanggal</label>
            <input id="dari" name="dari" type="date" value="{{ $dari }}" class="mt-1 rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
        </div>
        <div>
            <label for="sampai" class="block text-xs font-semibold text-on-surface">Sampai Tanggal</label>
            <input id="sampai" name="sampai" type="date" value="{{ $sampai }}" class="mt-1 rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold">Terapkan Filter</button>
        @if ($dari || $sampai)
            <a href="{{ route('teknisi.laporan.index') }}" class="px-3 py-2 text-xs font-semibold text-on-surface-variant hover:underline">Reset</a>
        @endif
    </form>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Total Komisi Bruto</p>
            <p class="mt-1 text-lg font-bold tabular-nums">Rp {{ number_format($ringkasan['total_komisi_bruto'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Tanggungan Kerusakan</p>
            <p class="mt-1 text-lg font-bold text-error tabular-nums">- Rp {{ number_format($ringkasan['total_tanggungan_kerusakan'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Komisi Diterima</p>
            <p class="mt-1 text-lg font-bold text-success tabular-nums">Rp {{ number_format($ringkasan['total_komisi_diterima'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Sisa Potongan Saat Ini</p>
            <p class="mt-1 text-lg font-bold {{ $ringkasan['sisa_potongan_saat_ini'] > 0 ? 'text-error' : '' }} tabular-nums">
                Rp {{ number_format($ringkasan['sisa_potongan_saat_ini'], 0, ',', '.') }}
            </p>
        </article>
    </section>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Komisi Servis</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Tahap</th>
                        <th class="py-2 pr-3">Komisi Bruto</th>
                        <th class="py-2 pr-3">Kerusakan</th>
                        <th class="py-2 pr-3">Potong Sisa Lama</th>
                        <th class="py-2 pr-3">Diterima</th>
                        <th class="py-2">Sisa Baru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($riwayatKeuangan as $servis)
                        <tr>
                            <td class="py-2 pr-3 font-mono font-semibold">{{ $servis->kode_service }}</td>
                            <td class="py-2 pr-3 text-xs">{{ $servis->tahap->label() }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format((int) $servis->komisi_teknisi_bruto, 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format((int) $servis->tanggungan_kerusakan_teknisi, 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format((int) $servis->potongan_sisa_lama, 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 font-semibold text-success tabular-nums">Rp {{ number_format((int) $servis->komisi_teknisi_diterima, 0, ',', '.') }}</td>
                            <td class="py-2 tabular-nums">Rp {{ number_format((int) $servis->sisa_potongan_baru, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-xs text-on-surface-variant">Belum ada riwayat komisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Laporan Kerusakan Saya</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Harga Beli</th>
                        <th class="py-2 pr-3">Total Modal</th>
                        <th class="py-2 pr-3">Label</th>
                        <th class="py-2">Tanggungan Saya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($kerusakan as $lap)
                        <tr>
                            <td class="py-2 pr-3 font-mono">{{ $lap->servis?->kode_service }}</td>
                            <td class="py-2 pr-3">{{ $lap->sparepart?->nama }} ({{ $lap->jumlah }}x)</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($lap->harga_beli_snapshot, 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($lap->total_kerugian_modal, 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 font-semibold">{{ $lap->label?->value ?? 'Belum' }}</td>
                            <td class="py-2 tabular-nums">Rp {{ number_format((int) $lap->nominal_teknisi, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-xs text-on-surface-variant">Belum ada laporan kerusakan milik Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>
</x-teknisi-layout>
