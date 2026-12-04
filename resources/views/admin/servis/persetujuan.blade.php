<x-admin-layout title="Persetujuan Servis — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Persetujuan Servis — {{ $servis->kode_service }}</h1>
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

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Total Harga Part</span>
            <p class="mt-1 text-lg font-bold tabular-nums">Rp {{ number_format($totalPartJual, 0, ',', '.') }}</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">DP Wajib</span>
            <p class="mt-1 text-lg font-bold tabular-nums">
                {{ $servis->wajib_dp ? 'Rp '.number_format($servis->nominal_dp, 0, ',', '.') : 'Tidak Wajib' }}
            </p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Biaya Diagnosa</span>
            <p class="mt-1 text-lg font-bold tabular-nums">
                {{ $servis->ada_biaya_diagnosa ? 'Rp '.number_format($servis->biaya_diagnosa, 0, ',', '.') : 'Rp 0' }}
            </p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Garansi Perbaikan</span>
            <p class="mt-1 text-lg font-bold">{{ $servis->garansi_nilai }} {{ ucfirst($servis->garansi_satuan ?? 'hari') }}</p>
        </article>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <h2 class="text-base font-semibold text-on-surface">Keputusan Admin</h2>
            <x-status-badge variant="warning" icon="info" :label="$servis->keputusan_admin->label()" />

            @if ($servis->keputusan_admin === \App\Enums\StatusKeputusan::Menunggu)
                <p class="text-xs text-on-surface-variant">Selama Admin belum menyetujui, perintah pembayaran DP dan pengeluaran stok belum tersedia.</p>
                <div class="flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('admin.servis.persetujuan.keputusan', $servis) }}">
                        @csrf
                        <input type="hidden" name="keputusan" value="setuju">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-success text-on-success text-sm font-semibold">Setuju</button>
                    </form>
                    <form
                        method="POST"
                        action="{{ route('admin.servis.persetujuan.keputusan', $servis) }}"
                        novalidate
                        data-alasan-batal-form
                        data-confirm-title="Konfirmasi Tidak Setuju"
                        data-confirm-message="Apakah Anda yakin tidak menyetujui dan membatalkan servis ini?"
                        data-confirm-button="Ya, Batalkan"
                        data-confirm-variant="danger"
                        class="flex flex-col gap-1.5"
                    >
                        @csrf
                        <input type="hidden" name="keputusan" value="tolak">
                        <div class="flex gap-2">
                            <input type="text" name="alasan_batal" required placeholder="Alasan pembatalan" class="rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-error text-on-error text-sm font-semibold">Tidak Setuju</button>
                        </div>
                        <p class="text-xs text-error hidden" data-error-message role="alert"></p>
                    </form>
                </div>
            @elseif ($servis->tahap === \App\Enums\TahapServis::Persetujuan)
                <form
                    method="POST"
                    action="{{ route('admin.servis.persetujuan.keputusan', $servis) }}"
                    novalidate
                    data-alasan-batal-form
                    data-confirm-title="Konfirmasi Pembatalan Servis"
                    data-confirm-message="Apakah Anda yakin ingin membatalkan servis ini? Jika DP sudah dibayar, dana DP akan dicatat sebagai refund dan stok dikembalikan."
                    data-confirm-button="Ya, Batalkan Servis"
                    data-confirm-variant="danger"
                    class="flex flex-col gap-1.5 pt-2 border-t border-outline-variant"
                >
                    @csrf
                    <input type="hidden" name="keputusan" value="tolak">
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="text" name="alasan_batal" required placeholder="Alasan pembatalan oleh Admin" class="flex-1 rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-error text-on-error text-xs font-semibold">Batalkan Servis (Refund DP)</button>
                    </div>
                    <p class="text-xs text-error hidden" data-error-message role="alert"></p>
                </form>
            @endif
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-semibold text-on-surface">Keputusan Pelanggan</h2>
                @if ($servis->diwakilkan_admin)
                    <x-status-badge variant="secondary" icon="admin_panel_settings" label="Diwakilkan Admin" />
                @endif
            </div>
            <x-status-badge variant="info" icon="info" :label="$servis->keputusan_pelanggan->label()" />

            @if ($servis->keputusan_admin === \App\Enums\StatusKeputusan::Setuju && $servis->keputusan_pelanggan === \App\Enums\StatusKeputusan::Menunggu)
                <p class="text-xs text-on-surface-variant">Gunakan tombol Wakili Pelanggan hanya jika pelanggan tidak bisa menyetujui langsung di website.</p>
                <form
                    method="POST"
                    action="{{ route('admin.servis.persetujuan.wakili', $servis) }}"
                    data-confirm-title="Konfirmasi Wakili Pelanggan"
                    data-confirm-message="Apakah Anda yakin ingin menyetujui servis ini atas nama pelanggan?"
                    data-confirm-button="Ya, Wakili Pelanggan"
                    data-confirm-variant="warning"
                >
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg border border-outline-variant text-sm font-semibold text-primary hover:bg-surface-low">
                        Wakili Pelanggan (Setuju)
                    </button>
                </form>
            @endif
        </article>
    </section>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-on-surface">Sparepart Dibutuhkan</h2>
            @if ($menungguSparepart)
                <x-status-badge variant="warning" icon="hourglass_empty" label="Menunggu Sparepart" />
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Nama Part</th>
                        <th class="py-2 pr-3">Qty</th>
                        <th class="py-2 pr-3">Harga Jual</th>
                        <th class="py-2 pr-3">Stok Gudang</th>
                        <th class="py-2 pr-3">Status Stok</th>
                        <th class="py-2">Aksi Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach ($servis->parts as $part)
                        <tr>
                            <td class="py-3 pr-3 font-semibold">{{ $part->nama_part_snapshot }}</td>
                            <td class="py-3 pr-3 tabular-nums">{{ $part->jumlah }}</td>
                            <td class="py-3 pr-3 tabular-nums">Rp {{ number_format($part->harga_jual_snapshot, 0, ',', '.') }}</td>
                            <td class="py-3 pr-3 tabular-nums">{{ $part->sparepart?->stok ?? 0 }}</td>
                            <td class="py-3 pr-3">{{ $part->status_stok->label() }}</td>
                            <td class="py-3">
                                @if ($servis->tahap === \App\Enums\TahapServis::Persetujuan && $servis->keputusan_admin === \App\Enums\StatusKeputusan::Setuju)
                                    @if (in_array($part->status_stok, [\App\Enums\StatusStokPart::BelumDikeluarkan, \App\Enums\StatusStokPart::Dikembalikan], true))
                                        <form method="POST" action="{{ route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part]) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Keluarkan Stok</button>
                                        </form>
                                    @elseif ($part->status_stok === \App\Enums\StatusStokPart::SudahDikeluarkan)
                                        <form method="POST" action="{{ route('admin.servis.persetujuan.stok.kembalikan', [$servis, $part]) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-warning hover:bg-surface-low">Kembalikan Stok</button>
                                        </form>
                                    @endif
                                @elseif ($servis->keputusan_admin !== \App\Enums\StatusKeputusan::Setuju)
                                    <span class="text-xs text-on-surface-variant">Menunggu persetujuan Admin</span>
                                @else
                                    <span class="text-xs text-on-surface-variant">Terkunci</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>

    @if ($servis->keputusan_admin === \App\Enums\StatusKeputusan::Setuju)
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-on-surface">Pembayaran DP & Mulai Perbaikan</h2>
                <span class="text-xs font-semibold">Status: {{ $servis->status_pembayaran->label() }}</span>
            </div>

            @if ($servis->wajib_dp && $servis->status_pembayaran === \App\Enums\StatusPembayaran::BelumDibayar)
                <div class="rounded-lg bg-warning-container text-on-warning-container p-3 text-xs">
                    <strong>Peringatan:</strong> Setelah DP dibayarkan, pelanggan tidak dapat membatalkan servis.
                </div>
                <form
                    method="POST"
                    action="{{ route('admin.servis.persetujuan.dp', $servis) }}"
                    data-confirm-title="Konfirmasi Pembayaran DP"
                    data-confirm-message="Pastikan pembayaran DP sudah diterima. Setelah DP dicatat, pelanggan tidak dapat membatalkan servis."
                    data-confirm-button="Ya, Catat DP"
                    data-confirm-variant="warning"
                    class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end"
                >
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-on-surface">Nominal DP Wajib (Rp)</label>
                        <input type="text" readonly value="Rp {{ number_format($servis->nominal_dp, 0, ',', '.') }}" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="metode" class="block text-xs font-semibold text-on-surface">Metode Pembayaran</label>
                        <select id="metode" name="metode" required class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                            @foreach ($metodes as $metode)
                                <option value="{{ $metode->value }}">{{ $metode->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold">Catat Pembayaran DP</button>
                    </div>
                </form>
            @endif

            <div class="flex justify-end pt-2 border-t border-outline-variant">
                <form
                    method="POST"
                    action="{{ route('admin.servis.persetujuan.mulai-perbaikan', $servis) }}"
                    data-confirm-title="Pindah ke Proses Perbaikan"
                    data-confirm-message="Apakah Anda yakin ingin memindahkan servis ini ke Proses Perbaikan? Pengeluaran stok tahap persetujuan akan dikunci."
                    data-confirm-button="Ya, Pindahkan"
                    data-confirm-variant="primary"
                >
                    @csrf
                    <button
                        type="submit"
                        @disabled(! $siapMulaiPerbaikan)
                        class="px-5 py-2.5 rounded-lg text-sm font-semibold {{ $siapMulaiPerbaikan ? 'bg-success text-on-success hover:opacity-95' : 'bg-success/40 text-on-success cursor-not-allowed' }}"
                    >
                        Pindah ke Proses Perbaikan
                    </button>
                </form>
            </div>
        </article>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function validateAlasanBatal(value) {
                if (value.trim() === '') {
                    return 'Alasan pembatalan wajib diisi dan tidak boleh hanya spasi.';
                }
                if (/[^\p{L}0-9\s]/u.test(value)) {
                    return 'Alasan pembatalan tidak boleh mengandung simbol.';
                }
                return '';
            }

            document.querySelectorAll('form[data-alasan-batal-form]').forEach(function (form) {
                const input = form.querySelector('input[name="alasan_batal"]');
                const errorEl = form.querySelector('[data-error-message]');
                if (!input || !errorEl) {
                    return;
                }

                function runValidation() {
                    const msg = validateAlasanBatal(input.value);
                    if (msg) {
                        errorEl.textContent = msg;
                        errorEl.classList.remove('hidden');
                        input.setAttribute('aria-invalid', 'true');
                        input.classList.remove('border-outline-variant');
                        input.classList.add('border-error');
                        return false;
                    }
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    input.setAttribute('aria-invalid', 'false');
                    input.classList.remove('border-error');
                    input.classList.add('border-outline-variant');
                    return true;
                }

                input.addEventListener('blur', function () {
                    input.dataset.touched = 'true';
                    runValidation();
                });

                input.addEventListener('input', function () {
                    const spaceOnly = input.value.length > 0 && input.value.trim() === '';
                    const hasSymbol = /[^\p{L}0-9\s]/u.test(input.value);
                    if (spaceOnly || hasSymbol || input.dataset.touched === 'true') {
                        runValidation();
                    }
                });

                form.addEventListener('submit', function (event) {
                    input.dataset.touched = 'true';
                    if (!runValidation()) {
                        event.preventDefault();
                        input.focus();
                    }
                });
            });
        });
    </script>
</x-admin-layout>
