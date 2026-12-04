<x-admin-layout title="Laporan Keuangan & Kerusakan — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Laporan Keuangan, Kerusakan &amp; Servis Batal</h1>
    </x-slot>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="rounded-xl bg-white border border-outline-variant p-4 flex flex-wrap items-end gap-3">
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
            <a href="{{ route('admin.laporan.index') }}" class="px-3 py-2 text-xs font-semibold text-on-surface-variant hover:underline">Reset</a>
        @endif
        <a
            href="{{ route('admin.laporan.cetak', array_filter(['dari' => $dari, 'sampai' => $sampai])) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="ml-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-outline-variant bg-white text-xs font-semibold text-on-surface hover:bg-surface-low"
        >
            <span class="material-symbols-outlined text-sm" aria-hidden="true">print</span>
            <span>Cetak Laporan Pendapatan</span>
        </a>
    </form>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Selisih Jual − Modal Part</p>
            <p class="mt-1 text-lg font-bold tabular-nums">Rp {{ number_format($ringkasan['total_selisih_part'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Jasa &amp; Diagnosa Layanan</p>
            <p class="mt-1 text-lg font-bold tabular-nums">
                Rp {{ number_format($ringkasan['total_jasa_layanan'] + $ringkasan['total_biaya_diagnosa_layanan'], 0, ',', '.') }}
            </p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Kerugian Kerusakan Layanan</p>
            <p class="mt-1 text-lg font-bold text-error tabular-nums">- Rp {{ number_format($ringkasan['total_kerugian_layanan'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5">
            <p class="text-xs font-semibold text-on-surface-variant">Hasil Layanan Bersih</p>
            <p class="mt-1 text-lg font-bold {{ $ringkasan['total_hasil_layanan'] < 0 ? 'text-error' : 'text-success' }} tabular-nums">
                Rp {{ number_format($ringkasan['total_hasil_layanan'], 0, ',', '.') }}
            </p>
        </article>
    </section>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Rekap Komisi &amp; Sisa Potongan Teknisi</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Teknisi</th>
                        <th class="py-2 pr-3">Servis Selesai</th>
                        <th class="py-2 pr-3">Komisi Bruto</th>
                        <th class="py-2 pr-3">Tanggungan Kerusakan</th>
                        <th class="py-2 pr-3">Potongan Sisa Lama</th>
                        <th class="py-2 pr-3">Komisi Diterima</th>
                        <th class="py-2">Sisa Potongan Saat Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($rekapTeknisi as $row)
                        <tr>
                            <td class="py-2 pr-3 font-medium">{{ $row['teknisi']->name }}</td>
                            <td class="py-2 pr-3 tabular-nums">{{ $row['jumlah_servis'] }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($row['komisi_bruto'], 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($row['tanggungan_kerusakan'], 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($row['potongan_sisa_lama'], 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 font-semibold text-success tabular-nums">Rp {{ number_format($row['komisi_diterima'], 0, ',', '.') }}</td>
                            <td class="py-2 font-semibold {{ $row['sisa_potongan_saat_ini'] > 0 ? 'text-error' : '' }} tabular-nums">
                                Rp {{ number_format($row['sisa_potongan_saat_ini'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-xs text-on-surface-variant">Belum ada data teknisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Laporan Keuntungan &amp; Keuangan Servis Dibekukan</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Tahap</th>
                        <th class="py-2 pr-3">Teknisi</th>
                        <th class="py-2 pr-3">Komisi Bruto</th>
                        <th class="py-2 pr-3">Diterima Teknisi</th>
                        <th class="py-2">Hasil Layanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($servisKeuangan as $servis)
                        <tr>
                            <td class="py-2 pr-3 font-mono font-semibold">{{ $servis->kode_service }}</td>
                            <td class="py-2 pr-3 text-xs">{{ $servis->tahap->label() }}</td>
                            <td class="py-2 pr-3">{{ $servis->teknisi?->name }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format((int) $servis->komisi_teknisi_bruto, 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format((int) $servis->komisi_teknisi_diterima, 0, ',', '.') }}</td>
                            <td class="py-2 font-semibold {{ (int) $servis->hasil_layanan < 0 ? 'text-error' : 'text-success' }} tabular-nums">
                                Rp {{ number_format((int) $servis->hasil_layanan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-xs text-on-surface-variant">Belum ada data keuangan servis dibekukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Laporan Kerusakan &amp; Kerugian Barang</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Teknisi</th>
                        <th class="py-2 pr-3">Label</th>
                        <th class="py-2 pr-3">Modal Rugi</th>
                        <th class="py-2 pr-3">Beban Teknisi</th>
                        <th class="py-2">Beban Layanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($kerusakan as $lap)
                        <tr>
                            <td class="py-2 pr-3 font-mono">{{ $lap->servis?->kode_service }}</td>
                            <td class="py-2 pr-3">{{ $lap->sparepart?->nama }} ({{ $lap->jumlah }}x)</td>
                            <td class="py-2 pr-3">{{ $lap->teknisi?->name }}</td>
                            <td class="py-2 pr-3 font-semibold">{{ $lap->label?->value ?? 'Belum' }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format($lap->total_kerugian_modal, 0, ',', '.') }}</td>
                            <td class="py-2 pr-3 tabular-nums">Rp {{ number_format((int) $lap->nominal_teknisi, 0, ',', '.') }}</td>
                            <td class="py-2 tabular-nums">Rp {{ number_format((int) $lap->nominal_layanan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-xs text-on-surface-variant">Belum ada laporan kerusakan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Laporan Servis Batal</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                    <tr>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Pelanggan</th>
                        <th class="py-2 pr-3">Dibatalkan Oleh</th>
                        <th class="py-2 pr-3">Alasan Batal</th>
                        <th class="py-2 pr-3">Status Bayar</th>
                        <th class="py-2">Biaya Diagnosa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($servisBatal as $batal)
                        <tr>
                            <td class="py-2 pr-3 font-mono font-semibold">{{ $batal->kode_service }}</td>
                            <td class="py-2 pr-3">{{ $batal->pelanggan?->name }}</td>
                            <td class="py-2 pr-3 capitalize">{{ $batal->dibatalkan_oleh }}</td>
                            <td class="py-2 pr-3 text-xs">{{ $batal->alasan_batal ?: '—' }}</td>
                            <td class="py-2 pr-3 text-xs">{{ $batal->status_pembayaran->label() }}</td>
                            <td class="py-2 tabular-nums">Rp {{ number_format($batal->ada_biaya_diagnosa ? (int) $batal->biaya_diagnosa : 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-xs text-on-surface-variant">Belum ada servis batal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>
</x-admin-layout>
