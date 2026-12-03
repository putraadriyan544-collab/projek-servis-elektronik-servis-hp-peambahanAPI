<x-teknisi-layout title="Persetujuan (Hanya Lihat) — Teknisi HidayahService">
    <x-slot name="header">
        <div>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">{{ $servis->kode_service }}</span>
            <h1 class="text-xl font-bold text-on-surface">
                Persetujuan — {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} (Hanya Lihat)
            </h1>
        </div>
        <x-status-badge variant="warning" icon="pending_actions" :label="$servis->tahap->label()" />
    </x-slot>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Keputusan Admin</span>
            <p class="mt-1 font-semibold">{{ $servis->keputusan_admin->label() }}</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Keputusan Pelanggan</span>
            <p class="mt-1 font-semibold">
                {{ $servis->keputusan_pelanggan->label() }}
                @if ($servis->diwakilkan_admin)
                    (Diwakilkan Admin)
                @endif
            </p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">DP Wajib</span>
            <p class="mt-1 font-semibold tabular-nums">
                {{ $servis->wajib_dp ? 'Rp '.number_format($servis->nominal_dp, 0, ',', '.') : 'Tidak Wajib' }} ({{ $servis->status_pembayaran->label() }})
            </p>
        </article>
    </section>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Part & Status Stok</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Nama Part</th>
                        <th class="py-2 pr-3">Qty</th>
                        <th class="py-2 pr-3">Harga Jual</th>
                        <th class="py-2">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($servis->parts as $part)
                        <tr>
                            <td class="py-3 pr-3">{{ $part->nama_part_snapshot }}</td>
                            <td class="py-3 pr-3 tabular-nums">{{ $part->jumlah }}</td>
                            <td class="py-3 pr-3 tabular-nums">Rp {{ number_format($part->harga_jual_snapshot, 0, ',', '.') }}</td>
                            <td class="py-3">{{ $part->status_stok->label() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>
</x-teknisi-layout>
