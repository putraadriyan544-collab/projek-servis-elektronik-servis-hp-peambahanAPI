<x-admin-layout title="Penyerahan Unit & Pelunasan — Admin HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('admin.servis.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Servis</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">
                Penyerahan Unit — {{ $servis->kode_service }}
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($servis->tahap === \App\Enums\TahapServis::Selesai && $servis->status_pembayaran === \App\Enums\StatusPembayaran::Lunas)
                <a href="{{ route('admin.servis.struk-selesai', $servis) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">print</span>
                    <span>Cetak Struk Lunas</span>
                </a>
            @endif
            <x-status-badge variant="secondary" icon="inventory_2" :label="$servis->tahap->label()" />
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

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">
                    {{ $servis->tipeHp?->merk?->nama }} {{ $servis->tipeHp?->nama }} • {{ $servis->pelanggan?->name }}
                </h2>
                <p class="text-xs text-on-surface-variant">Teknisi: {{ $servis->teknisi?->name }}</p>
            </div>
            <x-status-badge
                :variant="$servis->status_pembayaran === \App\Enums\StatusPembayaran::Lunas ? 'success' : 'warning'"
                icon="payments"
                :label="$servis->status_pembayaran->label()"
            />
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            @foreach ($servis->parts as $part)
                <dt class="text-on-surface-variant">{{ $part->nama_part_snapshot }} ({{ $part->jumlah }}x)</dt>
                <dd class="text-right font-semibold tabular-nums">Rp {{ number_format($part->harga_jual_snapshot * $part->jumlah, 0, ',', '.') }}</dd>
            @endforeach

            <dt class="text-on-surface-variant border-t border-outline-variant pt-2">Total Harga Jual Part</dt>
            <dd class="text-right font-semibold border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['total_part_jual'], 0, ',', '.') }}</dd>

            <dt class="text-on-surface-variant">Biaya Jasa ({{ $servis->persentase_jasa_snapshot }}%)</dt>
            <dd class="text-right font-semibold tabular-nums">Rp {{ number_format($ringkasan['biaya_jasa'], 0, ',', '.') }}</dd>

            <dt class="font-semibold text-on-surface border-t border-outline-variant pt-2">Total Tagihan</dt>
            <dd class="text-right font-bold text-on-surface border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['total_tagihan'], 0, ',', '.') }}</dd>

            <dt class="text-on-surface-variant">DP Dibayar</dt>
            <dd class="text-right font-semibold tabular-nums">- Rp {{ number_format($ringkasan['total_dp'], 0, ',', '.') }}</dd>

            <dt class="font-bold text-primary border-t border-outline-variant pt-2">Sisa Bayar</dt>
            <dd class="text-right font-bold text-primary border-t border-outline-variant pt-2 tabular-nums">Rp {{ number_format($ringkasan['sisa_bayar'], 0, ',', '.') }}</dd>
        </dl>

        <div class="border-t border-outline-variant pt-4 text-xs text-on-surface-variant">
            Garansi: <strong>{{ $servis->garansi_nilai }} {{ ucfirst($servis->garansi_satuan ?? 'hari') }}</strong>
            @if ($servis->garansi_mulai_at)
                (Dimulai sejak {{ $servis->garansi_mulai_at->format('d M Y H:i') }})
            @else
                (Mulai dihitung saat unit diserahkan &amp; selesai)
            @endif
        </div>
    </article>

    @if ($servis->tahap === \App\Enums\TahapServis::Penyerahan)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if ($servis->status_pembayaran !== \App\Enums\StatusPembayaran::Lunas)
                <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
                    <h2 class="text-base font-semibold text-on-surface">Catat Pembayaran Pelunasan</h2>
                    <form
                        id="pelunasan-form"
                        method="POST"
                        action="{{ route('admin.servis.penyerahan.pelunasan', $servis) }}"
                        novalidate
                        data-confirm-title="Konfirmasi Pelunasan"
                        data-confirm-message="Pastikan pembayaran pelunasan sudah diterima. Tandai servis ini sebagai Lunas?"
                        data-confirm-button="Ya, Catat Pelunasan"
                        data-confirm-variant="warning"
                        class="flex flex-col gap-3"
                    >
                        @csrf
                        <div>
                            <label for="nominal" class="block text-xs font-semibold text-on-surface">Nominal Pelunasan (Rp)</label>
                            <input id="nominal" name="nominal" type="number" min="0" value="{{ old('nominal', $ringkasan['sisa_bayar']) }}" required aria-describedby="error-nominal" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm tabular-nums">
                            <p id="error-nominal" class="mt-1 text-xs text-error hidden" role="alert"></p>
                        </div>
                        <div>
                            <label for="metode" class="block text-xs font-semibold text-on-surface">Metode Pembayaran</label>
                            <select id="metode" name="metode" required aria-describedby="error-metode" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                                @foreach ($metodes as $metode)
                                    <option value="{{ $metode->value }}" @selected(old('metode') === $metode->value)>{{ $metode->label() }}</option>
                                @endforeach
                            </select>
                            <p id="error-metode" class="mt-1 text-xs text-error hidden" role="alert"></p>
                        </div>
                        <div>
                            <label for="catatan" class="block text-xs font-semibold text-on-surface">Catatan (Opsional)</label>
                            <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}" aria-describedby="error-catatan" class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                            <p id="error-catatan" class="mt-1 text-xs text-error hidden" role="alert"></p>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold">
                                Catat Pelunasan &amp; Tandai Lunas
                            </button>
                        </div>
                    </form>
                </article>
            @endif

            <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-on-surface">Selesaikan Servis</h2>
                    <p class="mt-1 text-xs text-on-surface-variant">
                        Servis hanya dapat dipindahkan ke tahap <strong>Selesai</strong> setelah status pembayaran <strong>Lunas</strong>. Masa garansi dimulai dan data keuangan dikunci setelah selesai.
                    </p>
                </div>
                <form
                    method="POST"
                    action="{{ route('admin.servis.penyerahan.selesai', $servis) }}"
                    data-confirm-title="Konfirmasi Selesaikan Servis"
                    data-confirm-message="Apakah Anda yakin unit sudah diserahkan? Data keuangan akan dibekukan dan masa garansi akan dimulai."
                    data-confirm-button="Ya, Selesaikan"
                    data-confirm-variant="primary"
                    class="flex justify-end"
                >
                    @csrf
                    <button
                        type="submit"
                        @disabled($servis->status_pembayaran !== \App\Enums\StatusPembayaran::Lunas)
                        class="px-5 py-2.5 rounded-lg bg-success text-on-success text-sm font-semibold disabled:opacity-50"
                    >
                        Serahkan Unit &amp; Selesaikan Servis
                    </button>
                </form>
            </article>
        </div>
    @endif

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Pembayaran</h2>
        @if ($servis->pembayarans->isEmpty())
            <p class="text-sm text-on-surface-variant">Belum ada pembayaran tercatat.</p>
        @else
            <div class="divide-y divide-outline-variant text-sm">
                @foreach ($servis->pembayarans as $bayar)
                    <div class="py-2 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-semibold">{{ $bayar->jenis->label() }}</span>
                            <span class="text-xs text-on-surface-variant">({{ $bayar->metode->label() }}) • dicatat oleh {{ $bayar->dicatatOleh?->name }}</span>
                        </div>
                        <span class="font-semibold tabular-nums">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </article>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('pelunasan-form');
            if (!form) {
                return;
            }

            const nominalInput = document.getElementById('nominal');
            const nominalError = document.getElementById('error-nominal');
            const metodeInput = document.getElementById('metode');
            const metodeError = document.getElementById('error-metode');
            const catatanInput = document.getElementById('catatan');
            const catatanError = document.getElementById('error-catatan');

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

            function validateNominal() {
                if (!nominalInput) return true;
                const val = nominalInput.value;
                let msg = '';
                if (nominalInput.validity && nominalInput.validity.badInput) {
                    msg = 'Nominal pelunasan harus berupa angka bulat minimal 0.';
                } else if (val.trim() === '') {
                    msg = 'Nominal pelunasan wajib diisi.';
                } else {
                    const num = Number(val);
                    if (!Number.isInteger(num) || num < 0) {
                        msg = 'Nominal pelunasan harus berupa angka bulat minimal 0.';
                    }
                }
                setFieldError(nominalInput, nominalError, msg);
                return msg === '';
            }

            function validateMetode() {
                if (!metodeInput) return true;
                const msg = metodeInput.value.trim() === '' ? 'Metode pembayaran wajib dipilih.' : '';
                setFieldError(metodeInput, metodeError, msg);
                return msg === '';
            }

            function validateCatatan() {
                if (!catatanInput) return true;
                const val = catatanInput.value;
                let msg = '';
                if (val.length > 0 && val.trim() === '') {
                    msg = 'Catatan pembayaran pelunasan tidak boleh hanya berisi spasi.';
                } else if (val.length > 0 && /[^\p{L}0-9\s]/u.test(val)) {
                    msg = 'Catatan pembayaran pelunasan tidak boleh mengandung simbol.';
                }
                setFieldError(catatanInput, catatanError, msg);
                return msg === '';
            }

            if (nominalInput) {
                nominalInput.addEventListener('blur', function () {
                    nominalInput.dataset.touched = 'true';
                    validateNominal();
                });
                nominalInput.addEventListener('input', function () {
                    if (nominalInput.dataset.touched === 'true') {
                        validateNominal();
                    }
                });
            }

            if (metodeInput) {
                metodeInput.addEventListener('change', validateMetode);
            }

            if (catatanInput) {
                catatanInput.addEventListener('blur', function () {
                    catatanInput.dataset.touched = 'true';
                    validateCatatan();
                });
                catatanInput.addEventListener('input', function () {
                    const spaceOnly = catatanInput.value.length > 0 && catatanInput.value.trim() === '';
                    const hasSymbol = /[^\p{L}0-9\s]/u.test(catatanInput.value);
                    if (spaceOnly || hasSymbol || catatanInput.dataset.touched === 'true') {
                        validateCatatan();
                    }
                });
            }

            form.addEventListener('submit', function (event) {
                if (nominalInput) nominalInput.dataset.touched = 'true';
                if (catatanInput) catatanInput.dataset.touched = 'true';

                const ok1 = validateNominal();
                const ok2 = validateMetode();
                const ok3 = validateCatatan();

                if (!ok1 || !ok2 || !ok3) {
                    event.preventDefault();
                    const firstInvalid = form.querySelector('[aria-invalid="true"]');
                    if (firstInvalid && typeof firstInvalid.focus === 'function') {
                        firstInvalid.focus();
                    }
                }
            });
        });
    </script>
</x-admin-layout>
