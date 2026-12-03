<x-guest-layout title="Daftar Akun Pelanggan — HidayahService">
    <div class="mb-5 flex flex-col gap-1">
        <h1 class="text-xl font-bold text-on-surface">Daftar Akun Pelanggan</h1>
        <p class="text-sm text-on-surface-variant">Lengkapi data diri untuk memantau progres servis HP Anda.</p>
    </div>

    <form id="register-form" method="POST" action="{{ route('register') }}" novalidate class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-on-surface">Nama Lengkap</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">person</span>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Contoh: Dewi Lestari"
                    aria-describedby="error-name"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <p id="error-name" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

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
                    autocomplete="email"
                    placeholder="nama@gmail.com"
                    aria-describedby="error-email"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <p id="error-email" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="whatsapp" class="block text-xs font-semibold text-on-surface">Nomor WhatsApp</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">call</span>
                <input
                    id="whatsapp"
                    name="whatsapp"
                    type="tel"
                    inputmode="numeric"
                    value="{{ old('whatsapp') }}"
                    required
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                    aria-describedby="error-whatsapp"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <p id="error-whatsapp" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->get('whatsapp')" class="mt-1.5" />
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
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    aria-describedby="error-password"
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
            <p id="error-password" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-on-surface">Konfirmasi Password</label>
            <div class="relative mt-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-base text-outline" aria-hidden="true">lock_reset</span>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                    aria-describedby="error-password_confirmation"
                    class="block w-full rounded-lg border border-outline-variant bg-white pl-10 pr-3.5 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
            </div>
            <p id="error-password_confirmation" class="mt-1.5 text-sm text-error hidden" role="alert"></p>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition duration-120 hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <span class="material-symbols-outlined text-base" aria-hidden="true">person_add</span>
            <span>Daftar</span>
        </button>

        <p class="pt-1 text-center text-sm text-on-surface-variant">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk di sini</a>
        </p>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('register-form');
            if (!form) {
                return;
            }

            const fields = {
                name: {
                    input: document.getElementById('name'),
                    errorEl: document.getElementById('error-name'),
                    validateOnType: true,
                    validate: validateName,
                },
                email: {
                    input: document.getElementById('email'),
                    errorEl: document.getElementById('error-email'),
                    validateOnType: false,
                    validate: validateEmail,
                },
                whatsapp: {
                    input: document.getElementById('whatsapp'),
                    errorEl: document.getElementById('error-whatsapp'),
                    validateOnType: true,
                    validate: validateWhatsapp,
                },
                password: {
                    input: document.getElementById('password'),
                    errorEl: document.getElementById('error-password'),
                    validateOnType: false,
                    validate: validatePassword,
                },
                password_confirmation: {
                    input: document.getElementById('password_confirmation'),
                    errorEl: document.getElementById('error-password_confirmation'),
                    validateOnType: false,
                    validate: validatePasswordConfirmation,
                },
            };

            function validateName(value) {
                if (value.trim() === '') {
                    return 'Nama lengkap wajib diisi dan tidak boleh hanya spasi.';
                }

                const hasDigit = /\d/.test(value);
                const hasSymbol = /[^\p{L}\s\d]/u.test(value);

                if (hasDigit && hasSymbol) {
                    return 'Nama lengkap tidak boleh mengandung angka atau simbol.';
                }
                if (hasDigit) {
                    return 'Nama lengkap tidak boleh mengandung angka.';
                }
                if (hasSymbol) {
                    return 'Nama lengkap tidak boleh mengandung simbol.';
                }

                return '';
            }

            function validateEmail(value) {
                if (value.trim() === '') {
                    return 'Email wajib diisi dan tidak boleh hanya spasi.';
                }
                if (/\s/.test(value)) {
                    return 'Email tidak boleh mengandung spasi.';
                }

                const parts = value.split('@');
                if (parts.length !== 2 || parts[0].length === 0 || parts[1].length === 0) {
                    return 'Format email tidak valid. Gunakan email @gmail.com.';
                }

                const [localPart, domain] = parts;
                if (domain.toLowerCase() !== 'gmail.com') {
                    return 'Email hanya boleh menggunakan domain @gmail.com.';
                }

                if (
                    !/^[a-zA-Z0-9._%+-]+$/.test(localPart) ||
                    localPart.startsWith('.') ||
                    localPart.endsWith('.') ||
                    localPart.includes('..')
                ) {
                    return 'Format email @gmail.com tidak valid.';
                }

                return '';
            }

            function validateWhatsapp(value) {
                if (value.trim() === '') {
                    return 'Nomor telepon wajib diisi dan tidak boleh hanya spasi.';
                }

                const hasLetter = /\p{L}/u.test(value);
                const hasSymbol = /[^0-9\p{L}\s]/u.test(value);
                const hasSpace = /\s/.test(value);

                if (hasLetter && hasSymbol) {
                    return 'Nomor telepon tidak boleh mengandung huruf atau simbol.';
                }
                if (hasLetter) {
                    return 'Nomor telepon tidak boleh mengandung huruf.';
                }
                if (hasSymbol) {
                    return 'Nomor telepon tidak boleh mengandung simbol.';
                }
                if (hasSpace) {
                    return 'Nomor telepon tidak boleh mengandung spasi.';
                }
                if (!/^[0-9]+$/.test(value)) {
                    return 'Nomor telepon hanya boleh berisi angka.';
                }
                if (value.length > 13) {
                    return 'Nomor telepon maksimal 13 digit.';
                }

                return '';
            }

            function validatePassword(value) {
                if (value.trim() === '') {
                    return 'Password wajib diisi dan tidak boleh hanya spasi.';
                }
                if (value.length < 8) {
                    return 'Password minimal 8 karakter.';
                }

                return '';
            }

            function validatePasswordConfirmation(value) {
                if (value.trim() === '') {
                    return 'Konfirmasi password wajib diisi dan tidak boleh hanya spasi.';
                }
                if (value !== fields.password.input.value) {
                    return 'Konfirmasi password tidak cocok dengan password.';
                }

                return '';
            }

            function setFieldError(field, message) {
                const { input, errorEl } = field;
                if (!input || !errorEl) {
                    return;
                }

                if (message) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                    input.setAttribute('aria-invalid', 'true');
                    input.classList.remove('border-outline-variant', 'focus:border-primary', 'focus:ring-primary/20');
                    input.classList.add('border-error', 'focus:border-error', 'focus:ring-error/20');
                } else {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                    input.setAttribute('aria-invalid', 'false');
                    input.classList.remove('border-error', 'focus:border-error', 'focus:ring-error/20');
                    input.classList.add('border-outline-variant', 'focus:border-primary', 'focus:ring-primary/20');
                }
            }

            function validateField(key) {
                const field = fields[key];
                if (!field || !field.input) {
                    return true;
                }

                const message = field.validate(field.input.value);
                setFieldError(field, message);
                return message === '';
            }

            Object.keys(fields).forEach(function (key) {
                const field = fields[key];
                if (!field.input) {
                    return;
                }

                field.input.addEventListener('blur', function () {
                    field.input.dataset.touched = 'true';
                    validateField(key);
                });

                field.input.addEventListener('input', function () {
                    if (field.validateOnType || field.input.dataset.touched === 'true') {
                        validateField(key);
                    }

                    if (key === 'password' && fields.password_confirmation.input.dataset.touched === 'true') {
                        validateField('password_confirmation');
                    }
                });
            });

            form.addEventListener('submit', function (event) {
                let firstInvalidInput = null;
                let allValid = true;

                Object.keys(fields).forEach(function (key) {
                    const field = fields[key];
                    if (field.input) {
                        field.input.dataset.touched = 'true';
                    }

                    const isValid = validateField(key);
                    if (!isValid) {
                        allValid = false;
                        if (!firstInvalidInput && field.input) {
                            firstInvalidInput = field.input;
                        }
                    }
                });

                if (!allValid) {
                    event.preventDefault();
                    if (firstInvalidInput) {
                        firstInvalidInput.focus();
                    }
                }
            });
        });
    </script>
</x-guest-layout>
