<x-guest-layout title="Masuk — HidayahService">
    <div class="mb-5 flex flex-col gap-1">
        <h1 class="text-xl font-bold text-on-surface">Masuk ke Akun</h1>
        <p class="text-sm text-on-surface-variant">Gunakan email dan password yang terdaftar.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-on-surface">Email</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">mail</span>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="Masukkan email Anda"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block text-xs font-semibold text-on-surface">Password</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">lock</span>
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda"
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

        <div class="flex items-center">
            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary/20"
            >
            <label for="remember_me" class="ms-2 text-sm text-on-surface-variant">Ingat saya</label>
        </div>

        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition duration-120 hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <span class="material-symbols-outlined text-base" aria-hidden="true">login</span>
            <span>Masuk</span>
        </button>

        <p class="pt-1 text-center text-sm text-on-surface-variant">
            Pelanggan baru?
            <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar</a>
        </p>
    </form>
</x-guest-layout>
