<x-admin-layout title="Manajemen Akun — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Manajemen Akun</h1>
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

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4" x-data="{ role: '{{ old('role', 'teknisi') }}' }">
        <h2 class="text-base font-semibold text-on-surface">Tambah Akun Baru</h2>
        <form id="akun-create-form" method="POST" action="{{ route('admin.akun.store') }}" novalidate class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf

            <div>
                <label for="role" class="block text-xs font-semibold text-on-surface">Peran Pengguna</label>
                <select id="role" name="role" x-model="role" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    <option value="teknisi">Teknisi</option>
                    <option value="pelanggan">Pelanggan</option>
                </select>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-on-surface">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Dimas Pratama" aria-describedby="error-name" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                <p id="error-name" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-on-surface">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@contoh.com" aria-describedby="error-email" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                <p id="error-email" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>

            <div x-show="role === 'teknisi'">
                <label for="jabatan" class="block text-xs font-semibold text-on-surface">Jabatan Teknisi</label>
                <select id="jabatan" name="jabatan" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                    @foreach ($jabatans as $jabatan)
                        <option value="{{ $jabatan->value }}" @selected(old('jabatan') === $jabatan->value)>{{ $jabatan->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="whatsapp" class="block text-xs font-semibold text-on-surface">
                    No. WhatsApp <span x-show="role === 'pelanggan'" class="text-error">(Wajib)</span>
                </label>
                <input id="whatsapp" name="whatsapp" type="tel" inputmode="numeric" value="{{ old('whatsapp') }}" placeholder="08xxxxxxxxxx" aria-describedby="error-whatsapp" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                <p id="error-whatsapp" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-on-surface">Password Sementara</label>
                <input id="password" name="password" type="password" required placeholder="Minimal 8 karakter" aria-describedby="error-password" class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm">
                <p id="error-password" class="mt-1 text-xs text-error hidden" role="alert"></p>
            </div>

            <div class="md:col-span-3 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">person_add</span>
                    <span>Simpan Akun</span>
                </button>
            </div>
        </form>
    </section>

    <section class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.akun.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $roleFilter === '' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant' }}">Semua</a>
        <a href="{{ route('admin.akun.index', ['role' => 'teknisi']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $roleFilter === 'teknisi' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant' }}">Teknisi</a>
        <a href="{{ route('admin.akun.index', ['role' => 'pelanggan']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $roleFilter === 'pelanggan' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface border-outline-variant' }}">Pelanggan</a>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Jabatan Teknisi</th>
                        <th class="px-4 py-3">No. WhatsApp</th>
                        <th class="px-4 py-3">Status Akun</th>
                        <th class="px-4 py-3">Status Password</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($akuns as $akun)
                        <tr>
                            <td class="px-4 py-3 font-semibold {{ ! $akun->is_active ? 'text-on-surface-variant line-through' : '' }}">{{ $akun->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $akun->email }}</td>
                            <td class="px-4 py-3 capitalize">{{ $akun->roles->first()?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $akun->jabatan?->label() ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $akun->whatsapp ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs">
                                @if ($akun->is_active)
                                    <x-status-badge variant="success" icon="check_circle" label="Aktif" />
                                @else
                                    <x-status-badge variant="error" icon="block" label="Nonaktif" />
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($akun->must_change_password)
                                    <span class="text-warning font-semibold">Wajib Ganti</span>
                                @else
                                    <span class="text-success font-semibold">Aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <form
                                    method="POST"
                                    action="{{ route('admin.akun.toggle-status', $akun) }}"
                                    data-confirm-title="{{ $akun->is_active ? 'Konfirmasi Nonaktifkan Akun' : 'Konfirmasi Aktifkan Akun' }}"
                                    data-confirm-message="{{ $akun->is_active ? "Apakah Anda yakin ingin menonaktifkan akun {$akun->name}?" : "Apakah Anda yakin ingin mengaktifkan kembali akun {$akun->name}?" }}"
                                    data-confirm-button="{{ $akun->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}"
                                    data-confirm-variant="{{ $akun->is_active ? 'danger' : 'primary' }}"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold {{ $akun->is_active ? 'text-error hover:underline' : 'text-primary hover:underline' }}">
                                        {{ $akun->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-sm text-on-surface-variant">Belum ada akun teknisi atau pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($akuns->hasPages())
            <div class="p-4 border-t border-outline-variant">
                {{ $akuns->links() }}
            </div>
        @endif
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('akun-create-form');
            if (!form) {
                return;
            }

            const roleSelect = document.getElementById('role');
            const nameInput = document.getElementById('name');
            const nameError = document.getElementById('error-name');
            const emailInput = document.getElementById('email');
            const emailError = document.getElementById('error-email');
            const whatsappInput = document.getElementById('whatsapp');
            const whatsappError = document.getElementById('error-whatsapp');
            const passwordInput = document.getElementById('password');
            const passwordError = document.getElementById('error-password');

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

            function validateName() {
                if (!nameInput) return true;
                const val = nameInput.value;
                let msg = '';
                if (val.trim() === '') {
                    msg = 'Nama lengkap wajib diisi dan tidak boleh hanya spasi.';
                } else {
                    const hasDigit = /\d/.test(val);
                    const hasSymbol = /[^\p{L}\s\d]/u.test(val);
                    if (hasDigit && hasSymbol) {
                        msg = 'Nama lengkap tidak boleh mengandung angka atau simbol.';
                    } else if (hasDigit) {
                        msg = 'Nama lengkap tidak boleh mengandung angka.';
                    } else if (hasSymbol) {
                        msg = 'Nama lengkap tidak boleh mengandung simbol.';
                    }
                }
                setFieldError(nameInput, nameError, msg);
                return msg === '';
            }

            function validateEmail() {
                if (!emailInput) return true;
                const val = emailInput.value;
                let msg = '';
                if (val.trim() === '') {
                    msg = 'Email wajib diisi dan tidak boleh hanya spasi.';
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    msg = 'Format email tidak valid.';
                }
                setFieldError(emailInput, emailError, msg);
                return msg === '';
            }

            function validateWhatsapp() {
                if (!whatsappInput) return true;
                const val = whatsappInput.value;
                const isPelanggan = roleSelect && roleSelect.value === 'pelanggan';
                let msg = '';

                if (val.length === 0) {
                    if (isPelanggan) {
                        msg = 'No. WhatsApp wajib diisi untuk akun pelanggan.';
                    }
                } else if (val.trim() === '') {
                    msg = 'No. WhatsApp tidak boleh hanya berisi spasi.';
                } else {
                    const hasLetter = /\p{L}/u.test(val);
                    const hasSymbol = /[^0-9\p{L}\s]/u.test(val);
                    const hasSpace = /\s/.test(val);

                    if (hasLetter && hasSymbol) {
                        msg = 'No. WhatsApp tidak boleh mengandung huruf atau simbol.';
                    } else if (hasLetter) {
                        msg = 'No. WhatsApp tidak boleh mengandung huruf.';
                    } else if (hasSymbol) {
                        msg = 'No. WhatsApp tidak boleh mengandung simbol.';
                    } else if (hasSpace) {
                        msg = 'No. WhatsApp tidak boleh mengandung spasi.';
                    } else if (!/^[0-9]+$/.test(val)) {
                        msg = 'No. WhatsApp hanya boleh berisi angka.';
                    } else if (val.length > 13) {
                        msg = 'No. WhatsApp maksimal 13 digit.';
                    }
                }

                setFieldError(whatsappInput, whatsappError, msg);
                return msg === '';
            }

            function validatePassword() {
                if (!passwordInput) return true;
                const val = passwordInput.value;
                let msg = '';
                if (val.trim() === '') {
                    msg = 'Password wajib diisi dan tidak boleh hanya spasi.';
                } else if (val.length < 8) {
                    msg = 'Password minimal 8 karakter.';
                }
                setFieldError(passwordInput, passwordError, msg);
                return msg === '';
            }

            if (nameInput) {
                nameInput.addEventListener('blur', function () {
                    nameInput.dataset.touched = 'true';
                    validateName();
                });
                nameInput.addEventListener('input', function () {
                    const spaceOnly = nameInput.value.length > 0 && nameInput.value.trim() === '';
                    const invalidChar = /[^\p{L}\s]/u.test(nameInput.value);
                    if (spaceOnly || invalidChar || nameInput.dataset.touched === 'true') {
                        validateName();
                    }
                });
            }

            if (emailInput) {
                emailInput.addEventListener('blur', function () {
                    emailInput.dataset.touched = 'true';
                    validateEmail();
                });
                emailInput.addEventListener('input', function () {
                    if (emailInput.dataset.touched === 'true') {
                        validateEmail();
                    }
                });
            }

            if (whatsappInput) {
                whatsappInput.addEventListener('blur', function () {
                    whatsappInput.dataset.touched = 'true';
                    validateWhatsapp();
                });
                whatsappInput.addEventListener('input', function () {
                    const invalidWa = whatsappInput.value.length > 0 && (/[^0-9]/.test(whatsappInput.value) || whatsappInput.value.length > 13);
                    if (invalidWa || whatsappInput.dataset.touched === 'true') {
                        validateWhatsapp();
                    }
                });
            }

            if (passwordInput) {
                passwordInput.addEventListener('blur', function () {
                    passwordInput.dataset.touched = 'true';
                    validatePassword();
                });
                passwordInput.addEventListener('input', function () {
                    if (passwordInput.dataset.touched === 'true') {
                        validatePassword();
                    }
                });
            }

            if (roleSelect) {
                roleSelect.addEventListener('change', function () {
                    if (whatsappInput && (whatsappInput.dataset.touched === 'true' || whatsappInput.value.length > 0)) {
                        validateWhatsapp();
                    }
                });
            }

            form.addEventListener('submit', function (event) {
                if (nameInput) nameInput.dataset.touched = 'true';
                if (emailInput) emailInput.dataset.touched = 'true';
                if (whatsappInput) whatsappInput.dataset.touched = 'true';
                if (passwordInput) passwordInput.dataset.touched = 'true';

                const ok1 = validateName();
                const ok2 = validateEmail();
                const ok3 = validateWhatsapp();
                const ok4 = validatePassword();

                if (!ok1 || !ok2 || !ok3 || !ok4) {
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
