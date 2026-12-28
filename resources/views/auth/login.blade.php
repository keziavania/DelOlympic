<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Del Olympic</title>

    <!-- Google Fonts: Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme-config')

    <style>
        .login-card {
            box-shadow: 0 24px 60px rgba(3, 12, 42, 0.35), 0 6px 20px rgba(7, 25, 82, 0.18);
        }

        .account-dropdown {
            box-shadow: 0 18px 40px -8px rgba(7, 25, 82, 0.14), 0 4px 12px rgba(7, 25, 82, 0.06);
        }
    </style>
</head>

<body class="min-h-screen antialiased text-[#071952] bg-[#071952] selection:bg-[#071952] selection:text-[#EFE3CA] relative">

    @php
        $rememberedAccounts = $rememberedAccounts ?? [];
        $hasRememberedAccounts = count($rememberedAccounts) > 0;
        $rememberChecked = old('_token') ? (bool) old('remember') : true;
    @endphp

    <div id="login-stem-bg"
         class="flex min-h-screen flex-col items-center justify-center px-4 py-16 sm:px-6 lg:px-8 relative overflow-hidden"
         style="background: radial-gradient(circle at 18% 20%, rgba(26, 140, 174, 0.28) 0%, transparent 48%), radial-gradient(circle at 82% 82%, rgba(86, 182, 198, 0.22) 0%, transparent 48%), #071952;">

        <!-- Canvas Konstelasi STEM Interaktif -->
        <canvas id="login-stem-canvas" class="pointer-events-none absolute inset-0 w-full h-full z-0" aria-hidden="true"></canvas>

        <!-- Tombol Kembali ke Beranda (Frosted Dark Glass) -->
        <a href="{{ url('/') }}"
           class="fixed top-5 left-5 z-50 inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white/12 hover:bg-white/20 backdrop-blur-xl text-white text-xs sm:text-sm font-semibold shadow-lg shadow-black/20 border border-white/25 hover:border-[#8ACBD0]/70 transition-all transform hover:-translate-y-0.5 group">
            <svg class="w-4 h-4 text-[#8ACBD0] transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>

        {{-- ========== FORM LOGIN TERPUSAT ========== --}}
        <div class="w-full max-w-[460px] relative z-10 animate-fade-in-up">

            {{-- Card Login --}}
            <div class="bg-white rounded-3xl px-7 py-8 sm:px-9 sm:py-9 login-card border border-white/80">

                {{-- Baris Header Kartu: Logo --}}
                <div class="flex items-center justify-between gap-3 mb-7 pb-5 border-b border-slate-100">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 group min-w-0">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Logo Del Olympic"
                             class="h-9 w-auto object-contain transition-transform group-hover:scale-105 shrink-0">
                        <div class="min-w-0">
                            <div class="text-sm font-bold font-display text-[#071952] leading-tight truncate">DEL OLYMPIC</div>
                            <div class="text-[10px] font-medium tracking-wider text-slate-500 uppercase truncate">Institut Teknologi Del</div>
                        </div>
                    </a>
                </div>

                    {{-- Header form --}}
                    <div class="mb-6">
                        <h2 class="text-2xl sm:text-[28px] font-extrabold font-display text-[#071952] tracking-tight">
                            Masuk ke Akun
                        </h2>
                        <p class="mt-1.5 text-slate-500 text-sm">
                            {{ $hasRememberedAccounts ? 'Pilih akun tersimpan atau masuk dengan email Anda.' : 'Gunakan email dan kata sandi yang telah terdaftar.' }}
                        </p>
                    </div>

                    {{-- Alert Sukses --}}
                    @if (session('success'))
                        <div class="mb-5 flex items-start gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3 text-xs sm:text-sm">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Alert Error Umum --}}
                    @if (session('error'))
                        <div class="mb-5 flex items-start gap-2.5 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-xs sm:text-sm">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if (session('rejected_reapply_url'))
                        <div class="mb-5 bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl px-4 py-3 text-xs sm:text-sm space-y-2">
                            <p class="font-semibold">Pendaftaran Penyelenggara Ditolak</p>
                            <p class="text-amber-800">{{ $errors->first('email') }}</p>
                            <a href="{{ session('rejected_reapply_url') }}"
                               class="inline-flex items-center gap-1.5 font-semibold text-blue-700 hover:text-blue-800 hover:underline">
                                <span>Daftar Ulang Sekarang →</span>
                            </a>
                        </div>
                    @endif

                    {{-- Tombol Masuk dengan Google --}}
                    <a href="{{ route('auth.google.redirect', ['intent' => 'login']) }}"
                       class="w-full flex items-center justify-center gap-3 py-3 px-4 rounded-xl bg-white hover:bg-slate-50 active:bg-slate-100 border border-slate-200 text-slate-700 text-sm font-semibold shadow-2xs transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45c-.28 1.49-1.12 2.75-2.38 3.6v2.99h3.85c2.25-2.07 3.57-5.12 3.57-8.62z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.85-2.99c-1.07.72-2.44 1.15-4.08 1.15-3.14 0-5.8-2.12-6.75-4.97H1.27v3.08C3.24 21.28 7.3 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.25 14.28A7.22 7.22 0 014.87 12c0-.79.14-1.56.38-2.28V6.64H1.27A11.99 11.99 0 000 12c0 1.94.46 3.77 1.27 5.36l3.98-3.08z"/>
                            <path fill="#EA4335" d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.3 0 3.24 2.72 1.27 6.64l3.98 3.08C6.2 6.87 8.86 4.75 12 4.75z"/>
                        </svg>
                        <span>Lanjutkan dengan Google</span>
                    </a>

                    <div class="relative my-5">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="bg-white px-3 text-slate-400">atau masuk dengan email</span>
                        </div>
                    </div>

                    {{-- Form Masuk --}}
                    <form id="form-login"
                          method="POST"
                          action="{{ route('login.post') }}"
                          autocomplete="on"
                          class="space-y-4"
                          novalidate>
                        @csrf
                        <input type="hidden" name="use_quick_login" id="use_quick_login" value="0">

                        {{-- Field Email + Dropdown Akun Tersimpan --}}
                        <div id="email-field-wrapper" class="relative">
                            <label for="email"
                                   class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    autocomplete="username"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="nama@gmail.com"
                                    class="input-field w-full pl-10 {{ $hasRememberedAccounts ? 'pr-10' : 'pr-4' }} py-3 rounded-xl border
                                           {{ $errors->has('email') ? 'border-red-400 bg-red-50 text-red-900' : 'border-slate-200 bg-slate-50/80 text-slate-900' }}
                                           text-sm placeholder-slate-400
                                           focus:border-blue-500 focus:bg-white
                                           transition duration-150"
                                >
                                @if ($hasRememberedAccounts)
                                    <button type="button"
                                            id="btn-toggle-accounts"
                                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-blue-600 transition cursor-pointer"
                                            title="Pilih akun tersimpan"
                                            aria-label="Tampilkan daftar akun tersimpan">
                                        <svg id="chevron-accounts" class="w-4 h-4 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            {{-- Floating Dropdown Akun Pernah Masuk di Perangkat Ini --}}
                            <div id="remembered-accounts-dropdown"
                                 class="hidden absolute left-0 right-0 top-full mt-1.5 z-40 bg-white rounded-2xl border border-slate-200/90 account-dropdown overflow-hidden">
                                <div class="px-3.5 py-2.5 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                                    <span class="text-[11px] font-semibold text-slate-500">
                                        Akun pernah masuk di perangkat ini
                                    </span>
                                </div>

                                <div id="remembered-accounts-list" class="divide-y divide-slate-100 max-h-60 overflow-y-auto">
                                    {{-- Diisi oleh JS dari daftar akun tersimpan --}}
                                </div>

                                <div class="px-3.5 py-2 bg-slate-50/70 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-slate-500">
                                    <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                    </svg>
                                    <span>Pilih akun untuk isi email &amp; kata sandi otomatis</span>
                                </div>
                            </div>

                            @error('email')
                                <p class="mt-1.5 flex items-center gap-1.5 text-red-600 text-xs font-medium">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Field Kata Sandi --}}
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password"
                                       class="block text-sm font-semibold text-slate-700">
                                    Kata Sandi
                                </label>
                                <a href="{{ route('password.request') }}"
                                   class="text-xs font-medium text-blue-600 hover:text-blue-700 hover:underline transition">
                                    Lupa kata sandi?
                                </a>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                    placeholder="••••••••"
                                    class="input-field w-full pl-10 pr-11 py-3 rounded-xl border
                                           {{ $errors->has('password') ? 'border-red-400 bg-red-50 text-red-900' : 'border-slate-200 bg-slate-50/80 text-slate-900' }}
                                           text-sm placeholder-slate-400
                                           focus:border-blue-500 focus:bg-white
                                           transition duration-150"
                                >

                                {{-- Badge Terisi Otomatis saat memilih akun tersimpan --}}
                                <div id="quick-login-badge"
                                     class="hidden absolute inset-y-0 right-10 flex items-center pointer-events-none">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100/90 text-blue-700 border border-blue-200/70">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Terisi otomatis</span>
                                    </span>
                                </div>

                                {{-- Tombol show/hide password --}}
                                <button
                                    type="button"
                                    id="toggle-password"
                                    onclick="togglePassword()"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition cursor-pointer"
                                    aria-label="Tampilkan / sembunyikan kata sandi">
                                    <svg id="icon-eye" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="icon-eye-off" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>

                            @error('password')
                                <p class="mt-1.5 flex items-center gap-1.5 text-red-600 text-xs font-medium">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Checkbox Ingat Saya di Perangkat Ini --}}
                        <div class="flex items-center justify-between pt-0.5">
                            <label class="flex items-center gap-2.5 cursor-pointer group select-none">
                                <input
                                    id="remember"
                                    name="remember"
                                    type="checkbox"
                                    value="1"
                                    {{ $rememberChecked ? 'checked' : '' }}
                                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 focus:ring-2 cursor-pointer accent-blue-600"
                                >
                                <span class="text-sm text-slate-600 group-hover:text-slate-800 transition">
                                    Ingat saya di perangkat ini
                                </span>
                            </label>
                        </div>

                        {{-- Tombol Masuk --}}
                        <button
                            type="submit"
                            id="btn-submit"
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-6 mt-1
                                   bg-blue-600 hover:bg-blue-700 active:bg-blue-800
                                   text-white text-sm font-semibold rounded-xl
                                   shadow-lg shadow-blue-600/25
                                   transition duration-150 transform hover:-translate-y-0.5 active:translate-y-0
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer">
                            <svg id="btn-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                            </svg>
                            <span id="btn-text">Masuk</span>
                        </button>
                    </form>

                    {{-- Link Daftar Sekarang (Rata Tengah di Bawah Tombol Masuk) --}}
                    <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs sm:text-sm text-slate-500">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                           class="font-bold text-[#071952] hover:text-[#2A7F9E] hover:underline transition ml-1">
                            Daftar sekarang
                        </a>
                    </div>
                </div>

                <p class="mt-6 text-center text-xs text-white/60">
                    © {{ date('Y') }} Del Olympic — Institut Teknologi Del
                </p>

        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const forgetAccountUrl = @json(route('login.remembered.forget'));
        let rememberedAccounts = @json($rememberedAccounts);

        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const quickLoginInput = document.getElementById('use_quick_login');
        const quickLoginBadge = document.getElementById('quick-login-badge');
        const togglePasswordBtn = document.getElementById('toggle-password');
        const dropdown = document.getElementById('remembered-accounts-dropdown');
        const dropdownList = document.getElementById('remembered-accounts-list');
        const toggleAccountsBtn = document.getElementById('btn-toggle-accounts');
        const chevronAccounts = document.getElementById('chevron-accounts');
        const emailWrapper = document.getElementById('email-field-wrapper');

        const QUICK_PASSWORD_MASK = '••••••••••••';
        let activeQuickEmail = null;

        function getInitials(name, email) {
            const source = (name || email || 'U').trim();
            const parts = source.split(/\s+/).filter(Boolean);
            if (parts.length >= 2) {
                return (parts[0][0] + parts[1][0]).toUpperCase();
            }
            return source.slice(0, 2).toUpperCase();
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function enableQuickLoginVisual(email) {
            activeQuickEmail = email.toLowerCase();
            quickLoginInput.value = '1';
            passwordInput.type = 'password';
            passwordInput.value = QUICK_PASSWORD_MASK;
            passwordInput.removeAttribute('required');
            passwordInput.classList.add('bg-blue-50/70', 'border-blue-200', 'pr-36');
            passwordInput.classList.remove('pr-11');
            quickLoginBadge.classList.remove('hidden');
            togglePasswordBtn.classList.add('opacity-40');
            togglePasswordBtn.title = 'Klik kolom kata sandi untuk mengetik sandi secara manual';
        }

        function disableQuickLoginVisual(clearPassword = false) {
            if (quickLoginInput.value === '1' || activeQuickEmail !== null) {
                activeQuickEmail = null;
                quickLoginInput.value = '0';
                passwordInput.setAttribute('required', 'required');
                passwordInput.classList.remove('bg-blue-50/70', 'border-blue-200', 'pr-36');
                passwordInput.classList.add('pr-11');
                quickLoginBadge.classList.add('hidden');
                togglePasswordBtn.classList.remove('opacity-40');
                togglePasswordBtn.title = '';
                if (clearPassword && passwordInput.value === QUICK_PASSWORD_MASK) {
                    passwordInput.value = '';
                }
            }
        }

        function renderRememberedAccounts(filterText = '') {
            if (!rememberedAccounts.length) {
                closeDropdown();
                if (toggleAccountsBtn) {
                    toggleAccountsBtn.classList.add('hidden');
                }
                return;
            }

            const query = filterText.trim().toLowerCase();
            const matches = rememberedAccounts.filter((acc) => {
                if (!query) return true;
                return acc.email.toLowerCase().includes(query)
                    || (acc.name || '').toLowerCase().includes(query);
            });

            if (!matches.length) {
                closeDropdown();
                return;
            }

            dropdownList.innerHTML = matches.map((acc, index) => {
                const initials = escapeHtml(getInitials(acc.name, acc.email));
                const avatarColors = [
                    'from-blue-600 to-sky-500',
                    'from-indigo-600 to-blue-500',
                    'from-sky-500 to-cyan-500',
                    'from-emerald-500 to-teal-500',
                ];
                const colorClass = avatarColors[index % avatarColors.length];
                const avatarHtml = acc.avatar
                    ? `<img src="${escapeHtml(acc.avatar)}" alt="${escapeHtml(acc.name)}" referrerpolicy="no-referrer" class="w-9 h-9 rounded-full object-cover ring-1 ring-slate-200 flex-shrink-0">`
                    : `<div class="w-9 h-9 rounded-full bg-gradient-to-br ${colorClass} text-white font-display font-bold text-xs flex items-center justify-center flex-shrink-0">${initials}</div>`;

                const badgeHtml = acc.has_quick_login
                    ? `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold ${acc.provider === 'google' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700'} flex-shrink-0">Tersimpan</span>`
                    : '';

                const isSelected = emailInput.value.trim().toLowerCase() === acc.email.toLowerCase();

                return `
                    <div class="group flex items-center justify-between gap-2 px-3.5 py-2.5 transition cursor-pointer ${isSelected ? 'bg-blue-50/80' : 'hover:bg-blue-50/60'}"
                         data-account-email="${escapeHtml(acc.email)}">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            ${avatarHtml}
                            <div class="min-w-0">
                                <div class="text-xs sm:text-[13px] font-semibold text-slate-900 truncate">${escapeHtml(acc.name)}</div>
                                <div class="text-[11px] text-slate-500 truncate">${escapeHtml(acc.email)}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 flex-shrink-0">
                            ${badgeHtml}
                            <button type="button"
                                    data-forget-email="${escapeHtml(acc.email)}"
                                    title="Hapus akun dari perangkat ini"
                                    aria-label="Hapus ${escapeHtml(acc.email)} dari perangkat ini"
                                    class="p-1 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            // Pasang event klik pilih akun & hapus akun
            dropdownList.querySelectorAll('[data-account-email]').forEach((row) => {
                row.addEventListener('click', (event) => {
                    if (event.target.closest('[data-forget-email]')) {
                        return;
                    }
                    const email = row.getAttribute('data-account-email');
                    const account = rememberedAccounts.find((a) => a.email.toLowerCase() === email.toLowerCase());
                    if (account) {
                        selectRememberedAccount(account);
                    }
                });
            });

            dropdownList.querySelectorAll('[data-forget-email]').forEach((btn) => {
                btn.addEventListener('click', (event) => {
                    event.stopPropagation();
                    const email = btn.getAttribute('data-forget-email');
                    forgetRememberedAccount(email);
                });
            });
        }

        function openDropdown() {
            if (!rememberedAccounts.length) return;
            renderRememberedAccounts(emailInput.value);
            if (!dropdownList.children.length) return;
            dropdown.classList.remove('hidden');
            if (chevronAccounts) {
                chevronAccounts.classList.add('rotate-180');
            }
        }

        function closeDropdown() {
            dropdown.classList.add('hidden');
            if (chevronAccounts) {
                chevronAccounts.classList.remove('rotate-180');
            }
        }

        function selectRememberedAccount(account) {
            emailInput.value = account.email;
            closeDropdown();

            if (account.has_quick_login) {
                enableQuickLoginVisual(account.email);
                const btn = document.getElementById('btn-submit');
                btn.classList.add('ring-4', 'ring-blue-300');
                setTimeout(() => btn.classList.remove('ring-4', 'ring-blue-300'), 550);
            } else {
                disableQuickLoginVisual(true);
                passwordInput.focus();
            }
        }

        async function forgetRememberedAccount(email) {
            try {
                await fetch(forgetAccountUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ email }),
                });
            } catch (err) {
                // Tetap perbarui tampilan lokal walau jaringan gagal
            }

            rememberedAccounts = rememberedAccounts.filter(
                (acc) => acc.email.toLowerCase() !== email.toLowerCase()
            );

            if (activeQuickEmail && activeQuickEmail === email.toLowerCase()) {
                disableQuickLoginVisual(true);
            }

            if (rememberedAccounts.length) {
                renderRememberedAccounts(emailInput.value);
            } else {
                closeDropdown();
                if (toggleAccountsBtn) {
                    toggleAccountsBtn.classList.add('hidden');
                }
            }
        }

        // Buka dropdown saat input email diklik/fokus
        emailInput.addEventListener('focus', () => {
            if (rememberedAccounts.length) {
                openDropdown();
            }
        });

        emailInput.addEventListener('click', () => {
            if (rememberedAccounts.length) {
                openDropdown();
            }
        });

        emailInput.addEventListener('input', () => {
            const currentEmail = emailInput.value.trim().toLowerCase();
            if (activeQuickEmail && currentEmail !== activeQuickEmail) {
                disableQuickLoginVisual(true);
            }
            if (rememberedAccounts.length) {
                openDropdown();
            }
        });

        // Jika user mulai mengetik manual di kolom kata sandi, matikan mode quick-login
        passwordInput.addEventListener('focus', () => {
            if (quickLoginInput.value === '1') {
                disableQuickLoginVisual(true);
            }
        });

        passwordInput.addEventListener('input', () => {
            if (quickLoginInput.value === '1') {
                disableQuickLoginVisual(false);
            }
        });

        if (toggleAccountsBtn) {
            toggleAccountsBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                if (dropdown.classList.contains('hidden')) {
                    emailInput.focus();
                    renderRememberedAccounts('');
                    if (dropdownList.children.length) {
                        dropdown.classList.remove('hidden');
                        if (chevronAccounts) chevronAccounts.classList.add('rotate-180');
                    }
                } else {
                    closeDropdown();
                }
            });
        }

        document.addEventListener('click', (event) => {
            if (!emailWrapper.contains(event.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDropdown();
            }
        });

        function togglePassword() {
            if (quickLoginInput.value === '1') {
                disableQuickLoginVisual(true);
                passwordInput.focus();
                return;
            }

            const iconShow = document.getElementById('icon-eye');
            const iconHide = document.getElementById('icon-eye-off');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                iconShow.classList.add('hidden');
                iconHide.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                iconShow.classList.remove('hidden');
                iconHide.classList.add('hidden');
            }
        }

        document.getElementById('form-login').addEventListener('submit', function () {
            const btn = document.getElementById('btn-submit');
            const spinner = document.getElementById('btn-spinner');
            const text = document.getElementById('btn-text');

            const email = emailInput.value.trim();
            const isQuick = quickLoginInput.value === '1';
            const password = passwordInput.value.trim();

            if (!email || (!isQuick && !password)) return;

            // Jika masuk cepat aktif, jangan kirim karakter mask sebagai password
            if (isQuick) {
                passwordInput.value = '';
            }

            btn.classList.add('btn-loading');
            spinner.classList.remove('hidden');
            text.textContent = 'Memproses...';
        });

        @if ($errors->any())
            emailInput.focus();
        @endif

        (function initLoginStemConstellation() {
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const container = document.getElementById('login-stem-bg');
            const canvas = document.getElementById('login-stem-canvas');
            if (!container || !canvas) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const symbols = ['∑', 'π', '</>', '{ }', '01', '∞', 'Δ', 'E=mc²', 'λ', '∫', 'f(x)', '√x', 'H₂O'];
            let particles = [];
            let width = 0;
            let height = 0;
            let mouse = { x: -999, y: -999 };

            function setup() {
                const rect = container.getBoundingClientRect();
                if (rect.width === 0 || rect.height === 0) return;
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = rect.width;
                height = rect.height;
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const count = width < 640 ? 16 : 28;
                particles = Array.from({ length: count }, function (_, i) {
                    return {
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.5) * 0.42,
                        vy: (Math.random() - 0.5) * 0.42,
                        sym: symbols[i % symbols.length],
                        size: 12 + Math.floor(Math.random() * 6),
                        alpha: 0.14 + Math.random() * 0.14
                    };
                });
            }

            function draw(move) {
                if (container.classList.contains('hidden')) return;
                ctx.clearRect(0, 0, width, height);
                for (let i = 0; i < particles.length; i++) {
                    const p = particles[i];
                    if (move) {
                        p.x += p.vx;
                        p.y += p.vy;
                        if (p.x < 12 || p.x > width - 24) p.vx *= -1;
                        if (p.y < 18 || p.y > height - 12) p.vy *= -1;
                    }
                    const dm = Math.hypot(p.x - mouse.x, p.y - mouse.y);
                    if (dm < 140) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(138, 203, 208, ${((1 - dm / 140) * 0.34).toFixed(3)})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }
                    for (let j = i + 1; j < particles.length; j++) {
                        const q = particles[j];
                        const d = Math.hypot(p.x - q.x, p.y - q.y);
                        if (d < 125) {
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(86, 182, 198, ${((1 - d / 125) * 0.14).toFixed(3)})`;
                            ctx.lineWidth = 0.8;
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(q.x, q.y);
                            ctx.stroke();
                        }
                    }
                    ctx.font = `600 ${p.size}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace`;
                    ctx.fillStyle = dm < 140
                        ? 'rgba(138, 203, 208, 0.58)'
                        : `rgba(138, 203, 208, ${p.alpha.toFixed(2)})`;
                    ctx.fillText(p.sym, p.x, p.y);
                }
            }

            function loop() {
                draw(true);
                requestAnimationFrame(loop);
            }

            container.addEventListener('mousemove', function (e) {
                const r = container.getBoundingClientRect();
                mouse.x = e.clientX - r.left;
                mouse.y = e.clientY - r.top;
            });
            container.addEventListener('mouseleave', function () {
                mouse.x = -999;
                mouse.y = -999;
            });
            window.addEventListener('resize', function () {
                setup();
                if (prefersReducedMotion) draw(false);
            });

            setup();
            if (prefersReducedMotion) {
                draw(false);
            } else {
                loop();
            }
        })();
    </script>
</body>
</html>
