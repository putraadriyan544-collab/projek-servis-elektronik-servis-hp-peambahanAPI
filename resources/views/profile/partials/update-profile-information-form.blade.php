<section>
    <header>
        <h2 class="text-base font-semibold text-on-surface">
            Informasi Profil
        </h2>

        <p class="mt-1 text-xs text-on-surface-variant">
            Perbarui nama lengkap dan alamat email akun Anda.
        </p>
    </header>

    <form id="profile-update-form" method="post" action="{{ route('profile.update') }}" novalidate class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-semibold text-on-surface">Nama Lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                aria-describedby="error-profile-name"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <p id="error-profile-name" class="mt-1 text-xs text-error hidden" role="alert"></p>
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-on-surface">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                aria-describedby="error-profile-email"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <p id="error-profile-email" class="mt-1 text-xs text-error hidden" role="alert"></p>
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                <span class="material-symbols-outlined text-base" aria-hidden="true">save</span>
                <span>Simpan Profil</span>
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-semibold text-success"
                >Profil berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
