@php
    $layoutComponent = 'app-layout';
    $layoutTitle = 'Profil Akun — HidayahService';

    if ($user->hasRole('admin')) {
        $layoutComponent = 'admin-layout';
        $layoutTitle = 'Profil Admin — HidayahService';
    } elseif ($user->hasRole('teknisi')) {
        $layoutComponent = 'teknisi-layout';
        $layoutTitle = 'Profil Teknisi — HidayahService';
    } elseif ($user->hasRole('pelanggan')) {
        $layoutComponent = 'pelanggan-layout';
        $layoutTitle = 'Profil Pelanggan — HidayahService';
    }
@endphp

<x-dynamic-component :component="$layoutComponent" :title="$layoutTitle">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-on-surface">Profil Akun</h1>
            <p class="text-xs text-on-surface-variant">Kelola informasi akun, password, dan keamanan akun Anda.</p>
        </div>
    </x-slot>

    <div class="flex flex-col gap-6 {{ $layoutComponent === 'app-layout' ? 'max-w-4xl mx-auto px-4 py-6' : '' }}">
        <article class="rounded-xl bg-white border border-outline-variant p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </article>

        <article class="rounded-xl bg-white border border-error/30 p-6">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </article>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

            // 1. Validasi Informasi Profil
            const profileForm = document.getElementById('profile-update-form');
            if (profileForm) {
                const nameInput = document.getElementById('name');
                const nameError = document.getElementById('error-profile-name');
                const emailInput = document.getElementById('email');
                const emailError = document.getElementById('error-profile-email');

                function validateProfileName() {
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

                function validateProfileEmail() {
                    if (!emailInput) return true;
                    const val = emailInput.value;
                    let msg = '';
                    if (val.trim() === '') {
                        msg = 'Email wajib diisi dan tidak boleh hanya spasi.';
                    } else if (/\s/.test(val)) {
                        msg = 'Email tidak boleh mengandung spasi.';
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                        msg = 'Format email tidak valid.';
                    }
                    setFieldError(emailInput, emailError, msg);
                    return msg === '';
                }

                if (nameInput) {
                    nameInput.addEventListener('blur', function () {
                        nameInput.dataset.touched = 'true';
                        validateProfileName();
                    });
                    nameInput.addEventListener('input', function () {
                        const spaceOnly = nameInput.value.length > 0 && nameInput.value.trim() === '';
                        const invalidChar = /[^\p{L}\s]/u.test(nameInput.value);
                        if (spaceOnly || invalidChar || nameInput.dataset.touched === 'true') {
                            validateProfileName();
                        }
                    });
                }

                if (emailInput) {
                    emailInput.addEventListener('blur', function () {
                        emailInput.dataset.touched = 'true';
                        validateProfileEmail();
                    });
                    emailInput.addEventListener('input', function () {
                        if (emailInput.dataset.touched === 'true') {
                            validateProfileEmail();
                        }
                    });
                }

                profileForm.addEventListener('submit', function (event) {
                    if (nameInput) nameInput.dataset.touched = 'true';
                    if (emailInput) emailInput.dataset.touched = 'true';

                    const ok1 = validateProfileName();
                    const ok2 = validateProfileEmail();
                    if (!ok1 || !ok2) {
                        event.preventDefault();
                        const firstInvalid = profileForm.querySelector('[aria-invalid="true"]');
                        if (firstInvalid && typeof firstInvalid.focus === 'function') {
                            firstInvalid.focus();
                        }
                    }
                });
            }

            // 2. Validasi Ubah Password
            const passwordForm = document.getElementById('password-update-form');
            if (passwordForm) {
                const currentInput = document.getElementById('update_password_current_password');
                const currentError = document.getElementById('error-current-password');
                const newInput = document.getElementById('update_password_password');
                const newError = document.getElementById('error-new-password');
                const confirmInput = document.getElementById('update_password_password_confirmation');
                const confirmError = document.getElementById('error-confirm-password');

                function validateCurrentPassword() {
                    if (!currentInput) return true;
                    const msg = currentInput.value.trim() === ''
                        ? 'Password saat ini wajib diisi dan tidak boleh hanya spasi.'
                        : '';
                    setFieldError(currentInput, currentError, msg);
                    return msg === '';
                }

                function validateNewPassword() {
                    if (!newInput) return true;
                    const val = newInput.value;
                    let msg = '';
                    if (val.trim() === '') {
                        msg = 'Password baru wajib diisi dan tidak boleh hanya spasi.';
                    } else if (val.length < 8) {
                        msg = 'Password baru minimal 8 karakter.';
                    }
                    setFieldError(newInput, newError, msg);
                    return msg === '';
                }

                function validateConfirmPassword() {
                    if (!confirmInput) return true;
                    const val = confirmInput.value;
                    let msg = '';
                    if (val.trim() === '') {
                        msg = 'Konfirmasi password baru wajib diisi dan tidak boleh hanya spasi.';
                    } else if (newInput && val !== newInput.value) {
                        msg = 'Konfirmasi password baru tidak cocok.';
                    }
                    setFieldError(confirmInput, confirmError, msg);
                    return msg === '';
                }

                [
                    { input: currentInput, fn: validateCurrentPassword },
                    { input: newInput, fn: validateNewPassword },
                    { input: confirmInput, fn: validateConfirmPassword },
                ].forEach(function (item) {
                    if (!item.input) return;
                    item.input.addEventListener('blur', function () {
                        item.input.dataset.touched = 'true';
                        item.fn();
                    });
                    item.input.addEventListener('input', function () {
                        if (item.input.dataset.touched === 'true') {
                            item.fn();
                        }
                        if (item.input === newInput && confirmInput && confirmInput.dataset.touched === 'true') {
                            validateConfirmPassword();
                        }
                    });
                });

                passwordForm.addEventListener('submit', function (event) {
                    if (currentInput) currentInput.dataset.touched = 'true';
                    if (newInput) newInput.dataset.touched = 'true';
                    if (confirmInput) confirmInput.dataset.touched = 'true';

                    const ok1 = validateCurrentPassword();
                    const ok2 = validateNewPassword();
                    const ok3 = validateConfirmPassword();
                    if (!ok1 || !ok2 || !ok3) {
                        event.preventDefault();
                        const firstInvalid = passwordForm.querySelector('[aria-invalid="true"]');
                        if (firstInvalid && typeof firstInvalid.focus === 'function') {
                            firstInvalid.focus();
                        }
                    }
                });
            }

            // 3. Validasi Hapus Akun (sebelum modal konfirmasi permanen)
            const deleteForm = document.getElementById('delete-user-form');
            if (deleteForm) {
                const deletePasswordInput = document.getElementById('delete_account_password');
                const deletePasswordError = document.getElementById('error-delete-password');

                function validateDeletePassword() {
                    if (!deletePasswordInput) return true;
                    const msg = deletePasswordInput.value.trim() === ''
                        ? 'Password wajib diisi dan tidak boleh hanya spasi.'
                        : '';
                    setFieldError(deletePasswordInput, deletePasswordError, msg);
                    return msg === '';
                }

                if (deletePasswordInput) {
                    deletePasswordInput.addEventListener('blur', function () {
                        deletePasswordInput.dataset.touched = 'true';
                        validateDeletePassword();
                    });
                    deletePasswordInput.addEventListener('input', function () {
                        if (deletePasswordInput.dataset.touched === 'true') {
                            validateDeletePassword();
                        }
                    });
                }

                deleteForm.addEventListener('submit', function (event) {
                    if (deletePasswordInput) {
                        deletePasswordInput.dataset.touched = 'true';
                    }
                    if (!validateDeletePassword()) {
                        event.preventDefault();
                        event.stopImmediatePropagation();
                        if (deletePasswordInput) {
                            deletePasswordInput.focus();
                        }
                    }
                });
            }
        });
    </script>
</x-dynamic-component>
