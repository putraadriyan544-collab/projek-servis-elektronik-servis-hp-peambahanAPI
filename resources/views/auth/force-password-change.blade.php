<x-guest-layout title="Wajib Ganti Password — HidayahService">
    <div class="mb-5 flex flex-col gap-2">
        <div class="inline-flex items-center gap-2 text-warning">
            <span class="material-symbols-outlined text-xl" aria-hidden="true">shield_lock</span>
            <h1 class="text-xl font-bold text-on-surface">Wajib Ganti Password</h1>
        </div>
        <p class="text-sm text-on-surface-variant">
            Demi keamanan akun Anda, ganti password sementara sebelum melanjutkan ke sistem.
        </p>
    </div>

    <form method="POST" action="{{ route('password.force.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div x-data="{ show: false }">
            <label for="password" class="block text-xs font-semibold text-on-surface">Password Baru</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">lock</span>
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    required
                    autofocus
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-11 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                <button
                    type="button"
                    @click="show = !show"
                    aria-label="Tampilkan atau sembunyikan password"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-on-surface-variant hover:text-primary"
                >
                    <span class="material-symbols-outlined text-lg" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-on-surface">Konfirmasi Password Baru</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">lock_reset</span>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition duration-120 hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <span class="material-symbols-outlined text-base" aria-hidden="true">check_circle</span>
            <span>Simpan Password Baru</span>
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" data-confirm-logout class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm font-medium text-on-surface-variant hover:text-on-surface underline">
            Keluar dari akun
        </button>
    </form>
</x-guest-layout>
