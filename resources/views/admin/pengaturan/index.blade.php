<x-admin-layout title="Pengaturan Persentase — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Pengaturan Persentase</h1>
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

    <div class="rounded-lg border border-info/30 bg-info-container px-4 py-3 text-xs text-on-info-container">
        Perubahan persentase jasa, komisi, atau pembagian label kerugian hanya berlaku untuk servis baru.
    </div>

    <form
        method="POST"
        action="{{ route('admin.pengaturan.update') }}"
        data-confirm-title="Simpan Pengaturan Persentase"
        data-confirm-message="Apakah Anda yakin ingin memperbarui pengaturan persentase jasa, komisi, dan pembagian kerugian?"
        data-confirm-button="Ya, Simpan"
        data-confirm-variant="warning"
        class="flex flex-col gap-6"
    >
        @csrf
        @method('PUT')

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">Biaya Jasa & Pembagian Komisi</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="persentase_jasa" class="block text-xs font-semibold text-on-surface">Persentase Jasa (%)</label>
                    <input id="persentase_jasa" name="persentase_jasa" type="number" min="0" max="100" value="{{ old('persentase_jasa', $pengaturan->persentase_jasa) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                    <span class="text-xs text-on-surface-variant">Dari total harga jual part yang disetujui.</span>
                </div>
                <div>
                    <label for="komisi_teknisi" class="block text-xs font-semibold text-on-surface">Komisi Teknisi (%)</label>
                    <input id="komisi_teknisi" name="komisi_teknisi" type="number" min="0" max="100" value="{{ old('komisi_teknisi', $pengaturan->komisi_teknisi) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="komisi_layanan" class="block text-xs font-semibold text-on-surface">Komisi Layanan / Toko (%)</label>
                    <input id="komisi_layanan" name="komisi_layanan" type="number" min="0" max="100" value="{{ old('komisi_layanan', $pengaturan->komisi_layanan) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-2 text-sm">
                </div>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">Pembagian Beban Label Kerugian (KR, KB, KK)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="rounded-lg border border-outline-variant p-4 space-y-3">
                    <h3 class="font-semibold">KR — Kelalaian Ringan</h3>
                    <div>
                        <label class="block text-xs text-on-surface-variant">Porsi Teknisi (%)</label>
                        <input name="kr_teknisi" type="number" min="0" max="100" value="{{ old('kr_teknisi', $pengaturan->kr_teknisi) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-on-surface-variant">Porsi Layanan (%)</label>
                        <input name="kr_layanan" type="number" min="0" max="100" value="{{ old('kr_layanan', $pengaturan->kr_layanan) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                    </div>
                </div>

                <div class="rounded-lg border border-outline-variant p-4 space-y-3">
                    <h3 class="font-semibold">KB — Kelalaian Berat</h3>
                    <div>
                        <label class="block text-xs text-on-surface-variant">Porsi Teknisi (%)</label>
                        <input name="kb_teknisi" type="number" min="0" max="100" value="{{ old('kb_teknisi', $pengaturan->kb_teknisi) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-on-surface-variant">Porsi Layanan (%)</label>
                        <input name="kb_layanan" type="number" min="0" max="100" value="{{ old('kb_layanan', $pengaturan->kb_layanan) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                    </div>
                </div>

                <div class="rounded-lg border border-outline-variant p-4 space-y-3">
                    <h3 class="font-semibold">KK — Kecelakaan Kerja</h3>
                    <div>
                        <label class="block text-xs text-on-surface-variant">Porsi Teknisi (%)</label>
                        <input name="kk_teknisi" type="number" min="0" max="100" value="{{ old('kk_teknisi', $pengaturan->kk_teknisi) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-on-surface-variant">Porsi Layanan (%)</label>
                        <input name="kk_layanan" type="number" min="0" max="100" value="{{ old('kk_layanan', $pengaturan->kk_layanan) }}" required class="mt-1 block w-full rounded-lg border border-outline-variant px-3 py-1.5 text-sm">
                    </div>
                </div>
            </div>
        </article>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</x-admin-layout>
