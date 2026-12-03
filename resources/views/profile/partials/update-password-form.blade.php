<section>
    <header>
        <h2 class="text-base font-semibold text-on-surface">
            Ubah Password
        </h2>

        <p class="mt-1 text-xs text-on-surface-variant">
            Gunakan password minimal 8 karakter untuk menjaga keamanan akun Anda.
        </p>
    </header>

    <form id="password-update-form" method="post" action="{{ route('password.update') }}" novalidate class="mt-5 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-semibold text-on-surface">Password Saat Ini</label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                required
                autocomplete="current-password"
                aria-describedby="error-current-password"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <p id="error-current-password" class="mt-1 text-xs text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-semibold text-on-surface">Password Baru</label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                aria-describedby="error-new-password"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <p id="error-new-password" class="mt-1 text-xs text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-semibold text-on-surface">Konfirmasi Password Baru</label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
                aria-describedby="error-confirm-password"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <p id="error-confirm-password" class="mt-1 text-xs text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                <span class="material-symbols-outlined text-base" aria-hidden="true">lock_reset</span>
                <span>Simpan Password</span>
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-semibold text-success"
                >Password berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
