<x-admin-layout title="Stok Sparepart — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Stok Sparepart</h1>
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

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Tambah Sparepart Baru</h2>
        <form
            id="sparepart-create-form"
            method="POST"
            action="{{ route('admin.stok-sparepart.store') }}"
            novalidate
            class="grid grid-cols-1 md:grid-cols-3 gap-4"
            x-data="{ submitting: false }"
            @submit="if (typeof window.validateSparepartCreateForm === 'function' && !window.validateSparepartCreateForm($el)) { $event.preventDefault(); return; } if (submitting) { $event.preventDefault(); return; } submitting = true;"
        >
            @csrf
            <input type="hidden" name="_submit_token" value="{{ old('_submit_token', (string) \Illuminate\Support\Str::uuid()) }}">

            <div>
                <label for="nama" class="block text-xs font-semibold text-on-surface">Nama Sparepart</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required placeholder="Contoh: LCD AMOLED Galaxy A54" aria-describedby="error-create-nama" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                <p id="error-create-nama" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>
            <div>
                <label for="harga_beli" class="block text-xs font-semibold text-on-surface">Harga Beli (Rp)</label>
                <input id="harga_beli" name="harga_beli" type="number" min="0" value="{{ old('harga_beli') }}" required aria-describedby="error-create-harga_beli" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                <p id="error-create-harga_beli" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>
            <div>
                <label for="harga_jual" class="block text-xs font-semibold text-on-surface">Harga Jual (Rp)</label>
                <input id="harga_jual" name="harga_jual" type="number" min="0" value="{{ old('harga_jual') }}" required aria-describedby="error-create-harga_jual" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                <p id="error-create-harga_jual" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>
            <div>
                <label for="stok" class="block text-xs font-semibold text-on-surface">Stok Awal</label>
                <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', 0) }}" required aria-describedby="error-create-stok" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                <p id="error-create-stok" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>
            <div>
                <label for="stok_minimum" class="block text-xs font-semibold text-on-surface">Batas Stok Menipis</label>
                <input id="stok_minimum" name="stok_minimum" type="number" min="0" value="{{ old('stok_minimum', 2) }}" required aria-describedby="error-create-stok_minimum" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                <p id="error-create-stok_minimum" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>
            @php
                $oldTipeHpIds = array_map('intval', (array) old('tipe_hp_ids', []));
                $firstMerkId = $merks->first()?->id;
            @endphp
            <div
                class="md:col-span-3 rounded-lg border border-outline-variant bg-surface-low p-4 flex flex-col gap-3"
                x-data="{
                    activeMerkId: {{ $firstMerkId ?? 'null' }},
                    selectedIds: @json($oldTipeHpIds)
                }"
            >
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-on-surface">Tipe HP Cocok (Pilih Merk lalu centang Tipe HP)</span>
                    <span class="text-xs text-on-surface-variant">
                        Terpilih: <strong x-text="selectedIds.length"></strong> tipe HP
                    </span>
                </div>

                @if ($merks->isEmpty())
                    <p class="text-xs text-on-surface-variant">Belum ada data merk/tipe HP. Tambahkan dulu di menu Kategori HP.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="rounded-lg border border-outline-variant bg-white p-2 max-h-56 overflow-y-auto">
                            <p class="px-2 py-1 text-[11px] font-semibold uppercase text-on-surface-variant">1. Pilih Merk</p>
                            <div class="flex flex-col gap-1">
                                @foreach ($merks as $merk)
                                    <button
                                        type="button"
                                        @click="activeMerkId = {{ $merk->id }}"
                                        :class="activeMerkId === {{ $merk->id }} ? 'bg-primary text-on-primary' : 'text-on-surface hover:bg-surface-low'"
                                        class="w-full text-left px-3 py-1.5 rounded-md text-xs font-semibold flex items-center justify-between transition-colors"
                                    >
                                        <span>{{ $merk->nama }} ({{ $merk->platform?->nama }})</span>
                                        <span class="opacity-75">{{ $merk->tipeHps->count() }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="md:col-span-2 rounded-lg border border-outline-variant bg-white p-3 max-h-56 overflow-y-auto">
                            <p class="pb-2 text-[11px] font-semibold uppercase text-on-surface-variant">2. Pilih Tipe HP</p>
                            @foreach ($merks as $merk)
                                <div x-show="activeMerkId === {{ $merk->id }}" class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @forelse ($merk->tipeHps as $tipe)
                                        <label class="flex items-center gap-2 rounded-md border border-outline-variant px-2.5 py-1.5 text-xs cursor-pointer hover:bg-surface-low">
                                            <input
                                                type="checkbox"
                                                name="tipe_hp_ids[]"
                                                value="{{ $tipe->id }}"
                                                x-model.number="selectedIds"
                                                @checked(in_array($tipe->id, $oldTipeHpIds, true))
                                                class="rounded border-outline-variant text-primary focus:ring-primary"
                                            >
                                            <span>{{ $tipe->nama }}</span>
                                        </label>
                                    @empty
                                        <p class="sm:col-span-2 text-xs text-on-surface-variant py-2">Belum ada tipe HP untuk merk {{ $merk->nama }}.</p>
                                    @endforelse
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <p id="error-create-tipe_hp_ids" class="text-xs text-error hidden" role="alert"></p>
            </div>
            <div class="md:col-span-3 flex justify-end">
                <button
                    type="submit"
                    :disabled="submitting"
                    :class="{ 'opacity-60 cursor-not-allowed': submitting }"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container"
                >
                    <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                    <span x-text="submitting ? 'Menyimpan...' : 'Simpan Sparepart'">Simpan Sparepart</span>
                </button>
            </div>
        </form>
    </section>

    <form method="GET" action="{{ route('admin.stok-sparepart.index') }}" class="flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama sparepart atau tipe HP..." class="flex-1 rounded-lg border border-outline-variant bg-white px-3.5 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg border border-outline-variant bg-white text-sm font-semibold hover:bg-surface-low">Cari</button>
    </form>

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Nama Sparepart</th>
                        <th class="px-4 py-3">Tipe HP Cocok</th>
                        <th class="px-4 py-3">Harga Beli</th>
                        <th class="px-4 py-3">Harga Jual</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Mutasi Stok</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                @forelse ($spareparts as $sparepart)
                    @php
                        $sparepartTipeIds = $sparepart->tipeHps->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
                        $firstEditMerkId = $merks->first()?->id;
                    @endphp
                    <tbody class="divide-y divide-outline-variant border-t border-outline-variant" x-data="{ editing: false, activeEditMerkId: {{ $firstEditMerkId ?? 'null' }}, editSelectedIds: @json($sparepartTipeIds) }">
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $sparepart->nama }}</td>
                            <td class="px-4 py-3 text-xs">
                                @if ($sparepart->tipeHps->isEmpty())
                                    <span class="text-on-surface-variant">Belum ada tipe HP</span>
                                @else
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($sparepart->tipeHps as $t)
                                            <span class="inline-flex items-center rounded-full bg-surface-low border border-outline-variant px-2 py-0.5 text-[11px] font-medium">
                                                {{ $t->merk->nama }} {{ $t->nama }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 tabular-nums">Rp {{ number_format($sparepart->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 tabular-nums">Rp {{ number_format($sparepart->harga_jual, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-semibold tabular-nums {{ $sparepart->stok <= $sparepart->stok_minimum ? 'text-warning' : 'text-success' }}">
                                {{ $sparepart->stok }}
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.stok-sparepart.mutasi.store', $sparepart) }}" novalidate data-sparepart-mutasi-form class="flex flex-col gap-1">
                                    @csrf
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <select name="jenis" class="rounded border border-outline-variant px-2 py-1 text-xs">
                                            <option value="masuk">Masuk</option>
                                            <option value="koreksi">Koreksi</option>
                                        </select>
                                        <input type="number" name="jumlah" required placeholder="±Qty" class="w-16 rounded border border-outline-variant px-2 py-1 text-xs">
                                        <input type="text" name="catatan" required placeholder="Catatan" class="w-28 rounded border border-outline-variant px-2 py-1 text-xs">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-primary text-on-primary text-xs font-semibold">Simpan</button>
                                    </div>
                                    <p class="text-[11px] text-error hidden" data-mutasi-error role="alert"></p>
                                </form>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <button type="button" @click="editing = !editing" class="text-xs font-semibold text-primary hover:underline" x-text="editing ? 'Tutup' : 'Edit'">Edit</button>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.stok-sparepart.destroy', $sparepart) }}"
                                        data-confirm-title="Konfirmasi Hapus Sparepart"
                                        data-confirm-message="Apakah Anda yakin ingin menghapus (mengarsipkan) sparepart {{ $sparepart->nama }}?"
                                        data-confirm-button="Ya, Hapus"
                                        data-confirm-variant="danger"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-error hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr x-show="editing" x-cloak class="bg-surface-low">
                            <td colspan="7" class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.stok-sparepart.update', $sparepart) }}" novalidate data-sparepart-edit-form class="flex flex-col gap-3">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Nama Sparepart</label>
                                            <input type="text" name="nama" value="{{ $sparepart->nama }}" data-initial-value="{{ $sparepart->nama }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs">
                                            <p class="mt-1 text-[11px] text-error hidden" data-error-for="nama" role="alert"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Harga Beli (Rp)</label>
                                            <input type="number" name="harga_beli" min="0" value="{{ $sparepart->harga_beli }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                            <p class="mt-1 text-[11px] text-error hidden" data-error-for="harga_beli" role="alert"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Harga Jual (Rp)</label>
                                            <input type="number" name="harga_jual" min="0" value="{{ $sparepart->harga_jual }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                            <p class="mt-1 text-[11px] text-error hidden" data-error-for="harga_jual" role="alert"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Batas Menipis</label>
                                            <input type="number" name="stok_minimum" min="0" value="{{ $sparepart->stok_minimum }}" required class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs tabular-nums">
                                            <p class="mt-1 text-[11px] text-error hidden" data-error-for="stok_minimum" role="alert"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-on-surface">Catatan Ubah Harga</label>
                                            <input type="text" name="catatan_harga" placeholder="Opsional" class="mt-1 block w-full rounded border border-outline-variant bg-white px-2.5 py-1.5 text-xs">
                                            <p class="mt-1 text-[11px] text-error hidden" data-error-for="catatan_harga" role="alert"></p>
                                        </div>
                                    </div>

                                    <div class="rounded-lg border border-outline-variant bg-white p-3 flex flex-col gap-2">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-xs font-semibold text-on-surface">Tipe HP Cocok (Tambah / Hapus Centang)</span>
                                            <div class="flex items-center gap-3 text-xs">
                                                <span class="text-on-surface-variant">Terpilih: <strong x-text="editSelectedIds.length"></strong> tipe HP</span>
                                                <a href="{{ route('admin.kategori-hp.index') }}" class="font-semibold text-primary hover:underline">+ Kelola Tipe HP</a>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                            <div class="rounded border border-outline-variant p-2 max-h-44 overflow-y-auto flex flex-col gap-1">
                                                @foreach ($merks as $merk)
                                                    <button
                                                        type="button"
                                                        @click="activeEditMerkId = {{ $merk->id }}"
                                                        :class="activeEditMerkId === {{ $merk->id }} ? 'bg-primary text-on-primary' : 'text-on-surface hover:bg-surface-low'"
                                                        class="w-full text-left px-2.5 py-1 rounded text-xs font-semibold flex items-center justify-between"
                                                    >
                                                        <span>{{ $merk->nama }} ({{ $merk->platform?->nama }})</span>
                                                        <span class="opacity-75">{{ $merk->tipeHps->count() }}</span>
                                                    </button>
                                                @endforeach
                                            </div>
                                            <div class="md:col-span-2 rounded border border-outline-variant p-2.5 max-h-44 overflow-y-auto">
                                                @foreach ($merks as $merk)
                                                    <div x-show="activeEditMerkId === {{ $merk->id }}" class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                                        @forelse ($merk->tipeHps as $tipe)
                                                            <label class="flex items-center gap-2 rounded border border-outline-variant px-2 py-1 text-xs cursor-pointer hover:bg-surface-low">
                                                                <input
                                                                    type="checkbox"
                                                                    name="tipe_hp_ids[]"
                                                                    value="{{ $tipe->id }}"
                                                                    x-model.number="editSelectedIds"
                                                                    @checked(in_array($tipe->id, $sparepartTipeIds, true))
                                                                    class="rounded border-outline-variant text-primary focus:ring-primary"
                                                                >
                                                                <span>{{ $tipe->nama }}</span>
                                                            </label>
                                                        @empty
                                                            <p class="sm:col-span-2 text-xs text-on-surface-variant">Belum ada tipe HP.</p>
                                                        @endforelse
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[11px] text-on-surface-variant">Perubahan harga hanya berlaku untuk servis baru; struk berjalan tetap memakai harga snapshot.</span>
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="editing = false" class="px-3 py-1.5 rounded border border-outline-variant bg-white text-xs font-semibold text-on-surface-variant">Batal</button>
                                            <button type="submit" class="px-3.5 py-1.5 rounded bg-success text-on-success text-xs font-semibold">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-on-surface-variant">Belum ada data sparepart.</td>
                        </tr>
                    </tbody>
                @endforelse
            </table>
        </div>
        @if ($spareparts->hasPages())
            <div class="p-4 border-t border-outline-variant">
                {{ $spareparts->links() }}
            </div>
        @endif
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Mutasi Stok Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-outline-variant text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Waktu</th>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Jenis</th>
                        <th class="py-2 pr-3">Jumlah</th>
                        <th class="py-2 pr-3">Sebelum → Sesudah</th>
                        <th class="py-2 pr-3">Oleh</th>
                        <th class="py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($mutasiTerbaru as $mutasi)
                        <tr>
                            <td class="py-2 pr-3">{{ $mutasi->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-2 pr-3 font-semibold">{{ $mutasi->sparepart?->nama }}</td>
                            <td class="py-2 pr-3">{{ $mutasi->jenis->label() }}</td>
                            <td class="py-2 pr-3 tabular-nums">{{ $mutasi->jumlah > 0 ? "+{$mutasi->jumlah}" : $mutasi->jumlah }}</td>
                            <td class="py-2 pr-3 tabular-nums">{{ $mutasi->stok_sebelum }} → {{ $mutasi->stok_sesudah }}</td>
                            <td class="py-2 pr-3">{{ $mutasi->user?->name }}</td>
                            <td class="py-2">{{ $mutasi->catatan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-on-surface-variant">Belum ada mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Perubahan Harga Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-outline-variant text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Waktu</th>
                        <th class="py-2 pr-3">Sparepart</th>
                        <th class="py-2 pr-3">Harga Beli (Lama → Baru)</th>
                        <th class="py-2 pr-3">Harga Jual (Lama → Baru)</th>
                        <th class="py-2 pr-3">Oleh</th>
                        <th class="py-2">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($riwayatHargaTerbaru as $riwayat)
                        <tr>
                            <td class="py-2 pr-3">{{ $riwayat->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-2 pr-3 font-semibold">{{ $riwayat->sparepart?->nama }}</td>
                            <td class="py-2 pr-3 tabular-nums">
                                Rp {{ number_format($riwayat->harga_beli_lama, 0, ',', '.') }} → Rp {{ number_format($riwayat->harga_beli_baru, 0, ',', '.') }}
                            </td>
                            <td class="py-2 pr-3 tabular-nums">
                                Rp {{ number_format($riwayat->harga_jual_lama, 0, ',', '.') }} → Rp {{ number_format($riwayat->harga_jual_baru, 0, ',', '.') }}
                            </td>
                            <td class="py-2 pr-3">{{ $riwayat->user?->name }}</td>
                            <td class="py-2">{{ $riwayat->catatan ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-on-surface-variant">Belum ada perubahan harga sparepart.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function validateTextNoSymbol(value, label, required) {
                if (required && value.trim() === '') {
                    return `${label} wajib diisi dan tidak boleh hanya spasi.`;
                }
                if (!required && value.length > 0 && value.trim() === '') {
                    return `${label} tidak boleh hanya spasi.`;
                }
                if (value.length > 0 && /[^\p{L}0-9\s]/u.test(value)) {
                    return `${label} tidak boleh mengandung simbol.`;
                }
                return '';
            }

            function validateNonNegativeInt(value, label) {
                if (value.trim() === '') {
                    return `${label} wajib diisi.`;
                }
                const num = Number(value);
                if (!Number.isInteger(num) || num < 0) {
                    return `${label} harus berupa angka bulat minimal 0.`;
                }
                return '';
            }

            function setFieldError(input, errorEl, message) {
                if (!errorEl) {
                    return;
                }
                if (message) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                    if (input) {
                        input.setAttribute('aria-invalid', 'true');
                        input.classList.remove('border-outline-variant');
                        input.classList.add('border-error');
                    }
                } else {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    if (input) {
                        input.setAttribute('aria-invalid', 'false');
                        input.classList.remove('border-error');
                        input.classList.add('border-outline-variant');
                    }
                }
            }

            // 1. Form Tambah Sparepart Baru
            const createForm = document.getElementById('sparepart-create-form');
            if (createForm) {
                const createFields = {
                    nama: {
                        input: document.getElementById('nama'),
                        errorEl: document.getElementById('error-create-nama'),
                        validate: (v) => validateTextNoSymbol(v, 'Nama sparepart', true),
                    },
                    harga_beli: {
                        input: document.getElementById('harga_beli'),
                        errorEl: document.getElementById('error-create-harga_beli'),
                        validate: (v) => validateNonNegativeInt(v, 'Harga beli'),
                    },
                    harga_jual: {
                        input: document.getElementById('harga_jual'),
                        errorEl: document.getElementById('error-create-harga_jual'),
                        validate: (v) => validateNonNegativeInt(v, 'Harga jual'),
                    },
                    stok: {
                        input: document.getElementById('stok'),
                        errorEl: document.getElementById('error-create-stok'),
                        validate: (v) => validateNonNegativeInt(v, 'Stok awal'),
                    },
                    stok_minimum: {
                        input: document.getElementById('stok_minimum'),
                        errorEl: document.getElementById('error-create-stok_minimum'),
                        validate: (v) => validateNonNegativeInt(v, 'Batas stok menipis'),
                    },
                };

                Object.keys(createFields).forEach(function (key) {
                    const field = createFields[key];
                    if (!field.input) {
                        return;
                    }
                    field.input.addEventListener('blur', function () {
                        field.input.dataset.touched = 'true';
                        setFieldError(field.input, field.errorEl, field.validate(field.input.value));
                    });
                    field.input.addEventListener('input', function () {
                        const invalidSymbol = key === 'nama' && /[^\p{L}0-9\s]/u.test(field.input.value);
                        const spaceOnly = key === 'nama' && field.input.value.length > 0 && field.input.value.trim() === '';
                        if (invalidSymbol || spaceOnly || field.input.dataset.touched === 'true') {
                            setFieldError(field.input, field.errorEl, field.validate(field.input.value));
                        }
                    });
                });

                const tipeHpErrorEl = document.getElementById('error-create-tipe_hp_ids');
                createForm.querySelectorAll('input[name="tipe_hp_ids[]"]').forEach(function (checkbox) {
                    checkbox.addEventListener('change', function () {
                        const anyChecked = createForm.querySelectorAll('input[name="tipe_hp_ids[]"]:checked').length > 0;
                        if (anyChecked) {
                            setFieldError(null, tipeHpErrorEl, '');
                        }
                    });
                });

                window.validateSparepartCreateForm = function () {
                    let firstInvalid = null;
                    let valid = true;

                    Object.keys(createFields).forEach(function (key) {
                        const field = createFields[key];
                        if (!field.input) {
                            return;
                        }
                        field.input.dataset.touched = 'true';
                        const msg = field.validate(field.input.value);
                        setFieldError(field.input, field.errorEl, msg);
                        if (msg) {
                            valid = false;
                            if (!firstInvalid) {
                                firstInvalid = field.input;
                            }
                        }
                    });

                    const hasCheckboxes = createForm.querySelectorAll('input[name="tipe_hp_ids[]"]').length > 0;
                    const anyChecked = createForm.querySelectorAll('input[name="tipe_hp_ids[]"]:checked').length > 0;
                    if (hasCheckboxes && !anyChecked) {
                        valid = false;
                        setFieldError(null, tipeHpErrorEl, 'Pilih minimal 1 tipe HP yang cocok.');
                    } else {
                        setFieldError(null, tipeHpErrorEl, '');
                    }

                    if (!valid && firstInvalid) {
                        firstInvalid.focus();
                    }
                    return valid;
                };
            }

            // 2. Form Mutasi Stok
            document.querySelectorAll('form[data-sparepart-mutasi-form]').forEach(function (form) {
                const jumlahInput = form.querySelector('input[name="jumlah"]');
                const catatanInput = form.querySelector('input[name="catatan"]');
                const errorEl = form.querySelector('[data-mutasi-error]');

                if (!jumlahInput || !catatanInput || !errorEl) {
                    return;
                }

                function validateMutasi() {
                    const catatanMsg = validateTextNoSymbol(catatanInput.value, 'Catatan mutasi stok', true);
                    let jumlahMsg = '';
                    if (jumlahInput.value.trim() === '') {
                        jumlahMsg = 'Jumlah mutasi stok wajib diisi.';
                    } else {
                        const qty = Number(jumlahInput.value);
                        if (!Number.isInteger(qty) || qty === 0) {
                            jumlahMsg = 'Jumlah mutasi stok harus bilangan bulat selain 0.';
                        }
                    }

                    setFieldError(catatanInput, null, '');
                    setFieldError(jumlahInput, null, '');

                    if (catatanMsg) {
                        catatanInput.classList.remove('border-outline-variant');
                        catatanInput.classList.add('border-error');
                    } else {
                        catatanInput.classList.remove('border-error');
                        catatanInput.classList.add('border-outline-variant');
                    }

                    if (jumlahMsg) {
                        jumlahInput.classList.remove('border-outline-variant');
                        jumlahInput.classList.add('border-error');
                    } else {
                        jumlahInput.classList.remove('border-error');
                        jumlahInput.classList.add('border-outline-variant');
                    }

                    const combinedMsg = jumlahMsg && catatanMsg ? `${jumlahMsg} ${catatanMsg}` : (catatanMsg || jumlahMsg);
                    if (combinedMsg) {
                        errorEl.textContent = combinedMsg;
                        errorEl.classList.remove('hidden');
                        return false;
                    }

                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    return true;
                }

                catatanInput.addEventListener('input', function () {
                    const invalidSymbol = /[^\p{L}0-9\s]/u.test(catatanInput.value);
                    const spaceOnly = catatanInput.value.length > 0 && catatanInput.value.trim() === '';
                    if (invalidSymbol || spaceOnly || catatanInput.dataset.touched === 'true') {
                        validateMutasi();
                    }
                });
                catatanInput.addEventListener('blur', function () {
                    catatanInput.dataset.touched = 'true';
                    validateMutasi();
                });
                jumlahInput.addEventListener('blur', function () {
                    jumlahInput.dataset.touched = 'true';
                    validateMutasi();
                });
                jumlahInput.addEventListener('input', function () {
                    if (jumlahInput.dataset.touched === 'true') {
                        validateMutasi();
                    }
                });

                form.addEventListener('submit', function (event) {
                    catatanInput.dataset.touched = 'true';
                    jumlahInput.dataset.touched = 'true';
                    if (!validateMutasi()) {
                        event.preventDefault();
                        if (catatanInput.classList.contains('border-error')) {
                            catatanInput.focus();
                        } else {
                            jumlahInput.focus();
                        }
                    }
                });
            });

            // 3. Form Edit Sparepart
            document.querySelectorAll('form[data-sparepart-edit-form]').forEach(function (form) {
                const editFields = {
                    nama: {
                        input: form.querySelector('input[name="nama"]'),
                        errorEl: form.querySelector('[data-error-for="nama"]'),
                        validate: (v) => validateTextNoSymbol(v, 'Nama sparepart', true),
                    },
                    harga_beli: {
                        input: form.querySelector('input[name="harga_beli"]'),
                        errorEl: form.querySelector('[data-error-for="harga_beli"]'),
                        validate: (v) => validateNonNegativeInt(v, 'Harga beli'),
                    },
                    harga_jual: {
                        input: form.querySelector('input[name="harga_jual"]'),
                        errorEl: form.querySelector('[data-error-for="harga_jual"]'),
                        validate: (v) => validateNonNegativeInt(v, 'Harga jual'),
                    },
                    stok_minimum: {
                        input: form.querySelector('input[name="stok_minimum"]'),
                        errorEl: form.querySelector('[data-error-for="stok_minimum"]'),
                        validate: (v) => validateNonNegativeInt(v, 'Batas menipis'),
                    },
                    catatan_harga: {
                        input: form.querySelector('input[name="catatan_harga"]'),
                        errorEl: form.querySelector('[data-error-for="catatan_harga"]'),
                        validate: (v) => validateTextNoSymbol(v, 'Catatan ubah harga', false),
                    },
                };

                Object.keys(editFields).forEach(function (key) {
                    const field = editFields[key];
                    if (!field.input) {
                        return;
                    }
                    field.input.addEventListener('blur', function () {
                        field.input.dataset.touched = 'true';
                        setFieldError(field.input, field.errorEl, field.validate(field.input.value));
                    });
                    field.input.addEventListener('input', function () {
                        const isTextRule = key === 'nama' || key === 'catatan_harga';
                        const invalidSymbol = isTextRule && /[^\p{L}0-9\s]/u.test(field.input.value);
                        const spaceOnly = isTextRule && field.input.value.length > 0 && field.input.value.trim() === '';
                        if (invalidSymbol || spaceOnly || field.input.dataset.touched === 'true') {
                            setFieldError(field.input, field.errorEl, field.validate(field.input.value));
                        }
                    });
                });

                form.addEventListener('submit', function (event) {
                    let firstInvalid = null;
                    let valid = true;

                    Object.keys(editFields).forEach(function (key) {
                        const field = editFields[key];
                        if (!field.input) {
                            return;
                        }
                        field.input.dataset.touched = 'true';
                        const msg = field.validate(field.input.value);
                        setFieldError(field.input, field.errorEl, msg);
                        if (msg) {
                            valid = false;
                            if (!firstInvalid) {
                                firstInvalid = field.input;
                            }
                        }
                    });

                    if (!valid) {
                        event.preventDefault();
                        if (firstInvalid) {
                            firstInvalid.focus();
                        }
                    }
                });
            });
        });
    </script>
</x-admin-layout>
