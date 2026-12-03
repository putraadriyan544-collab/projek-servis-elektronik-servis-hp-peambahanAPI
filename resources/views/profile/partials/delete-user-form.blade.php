<section class="space-y-4">
    <header>
        <h2 class="text-base font-semibold text-error">
            Hapus Akun
        </h2>

        <p class="mt-1 text-xs text-on-surface-variant">
            Setelah akun dihapus, semua data terkait akan terhapus secara permanen. Pastikan Anda sudah menyimpan data penting sebelum melanjutkan.
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-error text-on-error text-xs font-semibold hover:opacity-95"
    >
        <span class="material-symbols-outlined text-base" aria-hidden="true">delete_forever</span>
        <span>Hapus Akun</span>
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form
            id="delete-user-form"
            method="post"
            action="{{ route('profile.destroy') }}"
            novalidate
            data-confirm-title="Konfirmasi Penghapusan Akun Permanen"
            data-confirm-message="Tindakan ini bersifat permanen dan tidak dapat dibatalkan. Apakah Anda yakin ingin menghapus akun ini sekarang?"
            data-confirm-button="Ya, Hapus Akun"
            data-confirm-variant="danger"
            class="p-6 flex flex-col gap-4"
        >
            @csrf
            @method('delete')

            <div>
                <h2 class="text-base font-bold text-on-surface">
                    Apakah Anda yakin ingin menghapus akun?
                </h2>

                <p class="mt-1 text-xs text-on-surface-variant">
                    Masukkan password Anda untuk mengonfirmasi penghapusan akun secara permanen.
                </p>
            </div>

            <div>
                <label for="delete_account_password" class="block text-xs font-semibold text-on-surface">Password Konfirmasi</label>

                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    required
                    placeholder="Masukkan password Anda"
                    aria-describedby="error-delete-password"
                    class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm text-on-surface focus:border-error focus:outline-none focus:ring-2 focus:ring-error/20"
                >

                <p id="error-delete-password" class="mt-1 text-xs text-error hidden" role="alert"></p>
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-4 py-2 rounded-lg border border-outline-variant bg-white text-xs font-semibold text-on-surface hover:bg-surface-low"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg bg-error text-on-error text-xs font-semibold hover:opacity-95"
                >
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
