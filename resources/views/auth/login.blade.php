<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Central Dental Care</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo-central-dental.jpg') }}?v=2">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('logo-central-dental.jpg') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('logo-central-dental.jpg') }}?v=2">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full bg-[#F2F8FD] font-sans text-[#0A2240] antialiased selection:bg-[#0E71D4] selection:text-white">
<main class="grid min-h-screen w-full md:grid-cols-10">
    <section class="relative flex flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-[#0A4D9B] via-[#0E71D4] to-[#0BA4C5] px-6 py-8 text-center text-white sm:px-10 sm:py-10 md:col-span-5 md:px-8 md:py-10 lg:px-12 lg:py-12 xl:col-span-6 xl:px-16 xl:py-14">
        <div class="pointer-events-none absolute -top-24 -left-24 size-96 rounded-full bg-[#22C3DC]/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 -bottom-24 size-[28rem] rounded-full bg-[#0BA4C5]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute top-1/2 left-1/2 size-[26rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#22C3DC]/10 blur-3xl"></div>

        <div class="pointer-events-none absolute -top-16 -left-16 size-56 rounded-full bg-gradient-to-br from-[#7CE7F7]/15 via-[#0BA4C5]/5 to-transparent ring-1 ring-[#7CE7F7]/15 sm:size-72"></div>
        <div class="pointer-events-none absolute top-10 left-8 size-16 rounded-full bg-gradient-to-tr from-[#7CE7F7]/15 to-transparent shadow-[inset_-12px_-10px_24px_rgba(124,231,247,0.20)] sm:top-14 sm:left-12 sm:size-24"></div>
        <div class="pointer-events-none absolute top-28 left-28 hidden size-8 rounded-full bg-[#7CE7F7]/15 sm:block"></div>

        <svg class="pointer-events-none absolute -top-10 -right-10 size-60 text-[#7CE7F7]/15 sm:size-80" viewBox="0 0 260 260" fill="none" aria-hidden="true">
            <circle cx="150" cy="110" r="95" stroke="currentColor" stroke-width="1.2" stroke-dasharray="6 6"/>
            <circle cx="150" cy="110" r="68" stroke="currentColor" stroke-width="1"/>
            <path d="M175 48A58 58 0 1 0 218 145A46 46 0 1 1 175 48Z" fill="currentColor" fill-opacity="0.45"/>
            <circle cx="88" cy="155" r="7" fill="currentColor" fill-opacity="0.5"/>
        </svg>

        <div class="pointer-events-none absolute -right-20 -bottom-20 size-72 rounded-full border border-[#7CE7F7]/15 bg-gradient-to-tl from-[#7CE7F7]/15 via-[#0BA4C5]/5 to-transparent sm:size-96"></div>
        <div class="pointer-events-none absolute right-12 bottom-12 size-32 rounded-full bg-gradient-to-tl from-[#7CE7F7]/12 to-transparent shadow-[inset_16px_16px_32px_rgba(124,231,247,0.18)] sm:right-16 sm:bottom-16 sm:size-44"></div>
        <div class="pointer-events-none absolute right-64 bottom-24 hidden size-12 rounded-full bg-gradient-to-br from-[#7CE7F7]/20 to-transparent sm:block"></div>

        <svg class="pointer-events-none absolute bottom-6 left-6 size-40 text-[#7CE7F7]/15 sm:bottom-10 sm:left-10 sm:size-56" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <circle cx="85" cy="115" r="70" stroke="currentColor" stroke-width="1"/>
            <path d="M65 60A52 52 0 1 0 130 148A42 42 0 1 1 65 60Z" fill="currentColor" fill-opacity="0.4"/>
            <circle cx="138" cy="72" r="5" fill="currentColor" fill-opacity="0.6"/>
            <circle cx="152" cy="92" r="2.5" fill="currentColor" fill-opacity="0.45"/>
        </svg>

        <div class="relative z-10 mx-auto flex max-w-xl flex-col items-center">
            <div class="relative mb-5 flex items-center justify-center sm:mb-7 lg:mb-8">
                <div class="absolute -inset-4 rounded-full bg-[#7CE7F7]/15 blur-xl"></div>
                <img
                    src="{{ asset('logo-central-dental.jpg') }}"
                    alt="Logo Central Dental Care"
                    class="relative size-24 rounded-full bg-[#EFECEB] object-contain p-2.5 shadow-2xl ring-4 ring-[#7CE7F7]/35 sm:size-32 sm:p-3 lg:size-44"
                >
            </div>

            <span class="text-[11px] font-extrabold tracking-[0.26em] text-[#7CE7F7] uppercase sm:text-xs">
                @central.dentalcare
            </span>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-5xl">
                Central Dental Care
            </h1>
            <div class="mt-3 h-1 w-14 rounded-full bg-gradient-to-r from-transparent via-[#7CE7F7] to-transparent sm:mt-4 sm:w-16"></div>

            <p class="mt-3.5 text-xs leading-relaxed font-medium text-[#D4F0FB] sm:mt-5 sm:text-sm lg:text-base">
                Sistem informasi manajemen klinik gigi terpadu untuk pencatatan rekam medis odontogram, penjadwalan kontrol pasien, serta pengelolaan administrasi dan keuangan klinik secara akurat dan modern.
            </p>
        </div>
    </section>

    <section class="relative flex flex-col items-center justify-center overflow-hidden bg-[#F2F8FD] px-5 py-8 sm:px-10 sm:py-10 md:col-span-5 md:px-6 lg:px-8 xl:col-span-4 xl:px-12">
        <div class="pointer-events-none absolute -top-20 -right-20 size-80 rounded-full bg-[#22C3DC]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-20 size-80 rounded-full bg-[#0BA4C5]/15 blur-3xl"></div>
        <div class="pointer-events-none absolute top-1/2 left-1/2 size-96 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#7CE7F7]/15 blur-3xl"></div>

        <div class="relative z-10 mx-auto w-full max-w-md">
            <div class="rounded-3xl border border-[#C4DFF5] bg-white/95 p-6 shadow-xl shadow-[#0B4A8B]/8 backdrop-blur-xs sm:p-8">
                <div class="border-b border-[#D6E8F8] pb-4 sm:pb-5">
                    <h2 class="text-xl font-extrabold tracking-tight text-[#0A2240] sm:text-2xl">Selamat Datang</h2>
                    <p class="mt-1 text-xs font-medium text-[#4B6884]">
                        Masuk menggunakan akun <span class="font-bold text-[#0D3562]">Admin</span> atau <span class="font-bold text-[#0D3562]">Perawat Gigi</span> Anda.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    id="form-login"
                    class="mt-5 space-y-4 sm:mt-6"
                    data-retry-after="{{ (int) session('retry_after', 0) }}"
                    novalidate
                >
                    @csrf
                    <div>
                        <label class="mb-1.5 block text-xs font-extrabold tracking-wide text-[#0D3562] uppercase" for="username">
                            Username
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-[#0E71D4]">
                                <x-icon name="user" class="size-4" />
                            </span>
                            <input
                                class="w-full rounded-xl border border-[#B6D4EE] bg-[#F7FBFE] py-2.5 pr-4 pl-10 text-sm font-semibold text-[#0A2240] placeholder:font-normal placeholder:text-[#7C98B3] transition focus:border-[#0E71D4] focus:bg-white focus:ring-3 focus:ring-[#0E71D4]/15 focus:outline-none @error('username') !border-red-500 !bg-red-50/30 focus:!ring-red-500/15 @enderror"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username Anda"
                                autocomplete="username"
                                required
                                @if (! $errors->has('password')) autofocus @endif
                            >
                        </div>
                        <p id="err-username" class="mt-1.5 flex items-start gap-1.5 text-xs leading-relaxed font-semibold text-red-600 {{ $errors->has('username') ? '' : 'hidden' }}" role="alert">
                            <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                            </svg>
                            <span id="err-username-text">{{ $errors->first('username') }}</span>
                        </p>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-extrabold tracking-wide text-[#0D3562] uppercase" for="password">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-[#0E71D4]">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                </svg>
                            </span>
                            <input
                                class="w-full rounded-xl border border-[#B6D4EE] bg-[#F7FBFE] py-2.5 pr-11 pl-10 text-sm font-semibold text-[#0A2240] placeholder:font-normal placeholder:text-[#7C98B3] transition focus:border-[#0E71D4] focus:bg-white focus:ring-3 focus:ring-[#0E71D4]/15 focus:outline-none @error('password') !border-red-500 !bg-red-50/30 focus:!ring-red-500/15 @enderror"
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                                @error('password') autofocus @enderror
                            >
                            <button
                                type="button"
                                id="btn-toggle-password"
                                class="absolute inset-y-0 right-0 inline-flex w-11 cursor-pointer items-center justify-center text-[#5F7E9B] transition hover:text-[#0D3562]"
                                aria-label="Tampilkan kata sandi"
                                title="Tampilkan kata sandi"
                            >
                                <svg id="icon-eye-open" class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                                <svg id="icon-eye-off" class="hidden size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                </svg>
                            </button>
                        </div>

                        <p id="err-password" class="mt-1.5 flex items-start gap-1.5 text-xs leading-relaxed font-semibold text-red-600 {{ $errors->has('password') ? '' : 'hidden' }}" role="alert">
                            <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                            </svg>
                            <span id="err-password-text">{{ $errors->first('password') }}</span>
                        </p>

                        <p id="capslock-notice" class="mt-1.5 hidden items-center gap-1.5 text-xs font-semibold text-[#0E71D4]" role="status">
                            <svg class="size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                            </svg>
                            <span>Perhatian: Tombol Caps Lock sedang aktif.</span>
                        </p>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            id="btn-login"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0A8FB5] px-5 py-3 text-sm font-extrabold text-white shadow-md shadow-[#0E71D4]/25 focus:ring-3 focus:ring-[#0E71D4]/30 focus:outline-none disabled:cursor-not-allowed disabled:opacity-70"
                        >
                            <svg id="btn-login-spinner" class="hidden size-4 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                            </svg>
                            <span id="btn-login-text">Masuk ke Sistem</span>
                            <span id="btn-login-arrow">
                                <x-icon name="arrow-right" class="size-4" />
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<script>
(() => {
    const form = document.getElementById('form-login');
    const userEl = document.getElementById('username');
    const passEl = document.getElementById('password');
    const toggleBtn = document.getElementById('btn-toggle-password');
    const eyeOpen = document.getElementById('icon-eye-open');
    const eyeOff = document.getElementById('icon-eye-off');
    const capsNotice = document.getElementById('capslock-notice');
    const btnLogin = document.getElementById('btn-login');
    const btnSpinner = document.getElementById('btn-login-spinner');
    const btnText = document.getElementById('btn-login-text');
    const btnArrow = document.getElementById('btn-login-arrow');
    if (!form || !userEl || !passEl) return;

    const setFieldError = (inputEl, errBoxId, errTextId, message) => {
        const box = document.getElementById(errBoxId);
        const txt = document.getElementById(errTextId);
        if (!box || !txt) return;
        if (message) {
            txt.textContent = message;
            box.classList.remove('hidden');
            inputEl.classList.add('!border-red-500', '!bg-red-50/30', 'focus:!ring-red-500/15');
        } else {
            txt.textContent = '';
            box.classList.add('hidden');
            inputEl.classList.remove('!border-red-500', '!bg-red-50/30', 'focus:!ring-red-500/15');
        }
    };

    if (toggleBtn && eyeOpen && eyeOff) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = passEl.type === 'password';
            passEl.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeOff.classList.toggle('hidden', !isHidden);
            const label = isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
            toggleBtn.setAttribute('aria-label', label);
            toggleBtn.setAttribute('title', label);
            passEl.focus();
            const len = passEl.value.length;
            if (passEl.setSelectionRange) passEl.setSelectionRange(len, len);
        });
    }

    if (capsNotice) {
        const checkCaps = e => {
            if (typeof e.getModifierState !== 'function') return;
            const active = e.getModifierState('CapsLock');
            capsNotice.classList.toggle('hidden', !active);
            capsNotice.classList.toggle('flex', active);
        };
        passEl.addEventListener('keydown', checkCaps);
        passEl.addEventListener('keyup', checkCaps);
        passEl.addEventListener('click', checkCaps);
        passEl.addEventListener('blur', () => {
            capsNotice.classList.add('hidden');
            capsNotice.classList.remove('flex');
        });
    }

    const hasPassErr = @json($errors->has('password'));
    const hasUserErr = @json($errors->has('username'));
    if (hasPassErr) {
        passEl.focus();
    } else if (hasUserErr) {
        userEl.focus();
        const len = userEl.value.length;
        if (userEl.setSelectionRange) userEl.setSelectionRange(len, len);
    }

    let retryRemaining = parseInt(form.dataset.retryAfter || '0', 10);
    const activeErrTextEl = hasPassErr
        ? document.getElementById('err-password-text')
        : (hasUserErr ? document.getElementById('err-username-text') : null);

    if (!retryRemaining && activeErrTextEl) {
        const match = activeErrTextEl.textContent.match(/(\d+)\s*detik/i);
        if (match) retryRemaining = parseInt(match[1], 10);
    }

    if (retryRemaining > 0 && activeErrTextEl && btnLogin && btnText) {
        const targetInput = hasPassErr ? passEl : userEl;
        const targetBoxId = hasPassErr ? 'err-password' : 'err-username';
        const targetTextId = hasPassErr ? 'err-password-text' : 'err-username-text';

        const updateCountdownUi = sec => {
            btnLogin.disabled = true;
            btnText.textContent = `Tunggu ${sec} Detik...`;
            activeErrTextEl.textContent = `Terlalu banyak percobaan masuk yang gagal. Silakan tunggu ${sec} detik lalu coba lagi.`;
        };

        updateCountdownUi(retryRemaining);
        const timer = setInterval(() => {
            retryRemaining -= 1;
            if (retryRemaining > 0) {
                updateCountdownUi(retryRemaining);
            } else {
                clearInterval(timer);
                btnLogin.disabled = false;
                btnText.textContent = 'Masuk ke Sistem';
                setFieldError(targetInput, targetBoxId, targetTextId, '');
                targetInput.focus();
            }
        }, 1000);
    }

    form.addEventListener('submit', e => {
        if (btnLogin?.disabled) {
            e.preventDefault();
            return;
        }

        let firstInvalid = null;

        if (!userEl.value.trim()) {
            setFieldError(userEl, 'err-username', 'err-username-text', 'Silakan isi username Anda terlebih dahulu.');
            firstInvalid = userEl;
        } else {
            setFieldError(userEl, 'err-username', 'err-username-text', '');
        }

        if (!passEl.value) {
            setFieldError(passEl, 'err-password', 'err-password-text', 'Silakan masukkan kata sandi Anda terlebih dahulu.');
            if (!firstInvalid) firstInvalid = passEl;
        } else {
            setFieldError(passEl, 'err-password', 'err-password-text', '');
        }

        if (firstInvalid) {
            e.preventDefault();
            firstInvalid.focus();
            return;
        }

        if (btnLogin && btnText) {
            btnLogin.disabled = true;
            btnText.textContent = 'Memverifikasi...';
            btnSpinner?.classList.remove('hidden');
            btnArrow?.classList.add('hidden');
        }
    });

    userEl.addEventListener('input', () => {
        if (retryRemaining <= 0 && userEl.value.trim()) {
            setFieldError(userEl, 'err-username', 'err-username-text', '');
        }
    });
    passEl.addEventListener('input', () => {
        if (retryRemaining <= 0 && passEl.value) {
            setFieldError(passEl, 'err-password', 'err-password-text', '');
        }
    });
})();
</script>
</body>
</html>
