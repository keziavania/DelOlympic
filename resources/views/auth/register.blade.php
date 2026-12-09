<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun — Del Olympic</title>

    <!-- Google Fonts: Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.35s ease-out forwards',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%':   { opacity: '0', transform: 'translateY(12px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Poppins', sans-serif; }

        .bg-campus {
            background-image: url('{{ asset('images/del-campus.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .input-field:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .register-card {
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.07), 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .role-card {
            transition: all 0.25s ease-in-out;
        }
        .role-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px rgba(22, 96, 235, 0.15);
        }

        .btn-loading {
            pointer-events: none;
            opacity: 0.8;
        }
    </style>
</head>

<body class="min-h-screen antialiased text-slate-800 bg-[#f8fafc] selection:bg-blue-600 selection:text-white relative">

    @php
        $initialRole = old('role', $selectedRole ?? request('role'));
        $showFormInitially = ($initialRole !== null && in_array($initialRole, ['peserta', 'penyelenggara'], true))
            || $errors->any()
            || session()->has('error');
        $activeRole = in_array($initialRole, ['peserta', 'penyelenggara'], true) ? $initialRole : 'peserta';
        $prefillName = old('name', $draft['name'] ?? '');
        $prefillEmail = old('email', $draft['email'] ?? '');
    @endphp

    {{-- ========================================================================= --}}
    {{-- TAMPILAN 1: PILIHAN PERAN (PESERTA & PENYELENGGARA)                       --}}
    {{-- ========================================================================= --}}
    <div id="view-role-selection" class="{{ $showFormInitially ? 'hidden' : 'flex' }} min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6 lg:px-8 relative overflow-hidden">

        <a href="{{ url('/') }}"
           class="fixed top-5 left-5 z-50 inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 hover:text-blue-600 text-xs sm:text-sm font-semibold shadow-md shadow-slate-900/5 border border-slate-200 transition-all transform hover:-translate-y-0.5 group">
            <svg class="w-4 h-4 text-blue-600 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>

        <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-100/60 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-indigo-100/50 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-full max-w-4xl mx-auto relative z-10 animate-fade-in-up">
            <div class="text-center mb-10 sm:mb-12">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center group mb-6">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo Del Olympic"
                         class="h-12 sm:h-14 w-auto object-contain transition-transform group-hover:scale-105">
                </a>
                <h1 class="text-3xl sm:text-4xl font-extrabold font-display text-slate-900 tracking-tight">
                    Selamat Datang
                </h1>
                <p class="mt-2.5 text-base text-slate-500">
                    Silakan pilih peran untuk melanjutkan pendaftaran
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 max-w-3xl mx-auto">
                {{-- KARTU PESERTA --}}
                <div class="role-card bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 hover:border-blue-500 shadow-sm flex flex-col justify-between text-center group">
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold font-display text-slate-900 mb-2.5">Peserta</h2>
                        <p class="text-sm text-slate-500 leading-relaxed max-w-xs mb-8">
                            Daftar sebagai peserta untuk mengikuti olimpiade sains, matematika, kompetisi IT, dan raih prestasi membanggakan.
                        </p>
                    </div>
                    <div class="space-y-3 w-full">
                        <button type="button"
                                onclick="selectRoleAndOpenForm('peserta')"
                                class="w-full py-3.5 px-6 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/25 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 cursor-pointer">
                            <span>Daftar sebagai Peserta</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                        <a href="{{ route('login') }}"
                           class="w-full inline-flex items-center justify-center py-3.5 px-6 rounded-2xl bg-[#525f7f] hover:bg-[#434e6b] text-white font-semibold text-sm transition-all">
                            Masuk ke Akun
                        </a>
                    </div>
                </div>

                {{-- KARTU PENYELENGGARA --}}
                <div class="role-card bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 hover:border-blue-500 shadow-sm flex flex-col justify-between text-center group">
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold font-display text-slate-900 mb-2.5">Penyelenggara</h2>
                        <p class="text-sm text-slate-500 leading-relaxed max-w-xs mb-8">
                            Daftar sebagai penyelenggara untuk membuat ajang lomba, mengelola peserta, memverifikasi data, dan mengumumkan hasil.
                        </p>
                    </div>
                    <div class="space-y-3 w-full">
                        <button type="button"
                                onclick="selectRoleAndOpenForm('penyelenggara')"
                                class="w-full py-3.5 px-6 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/25 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 cursor-pointer">
                            <span>Daftar sebagai Penyelenggara</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                        <a href="{{ route('login') }}"
                           class="w-full inline-flex items-center justify-center py-3.5 px-6 rounded-2xl bg-[#525f7f] hover:bg-[#434e6b] text-white font-semibold text-sm transition-all">
                            Masuk ke Akun
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- TAMPILAN 2: LANGKAH 1 — BUAT AKUN (GOOGLE ATAU EMAIL AKTIF)               --}}
    {{-- ========================================================================= --}}
    <div id="view-registration-form" class="{{ $showFormInitially ? 'flex' : 'hidden' }} min-h-screen relative">

        {{-- SISI KIRI: Foto Kampus + Branding --}}
        <div class="hidden lg:block lg:w-[42%] relative">
            <div class="sticky top-0 h-screen w-full bg-campus overflow-hidden flex flex-col justify-between p-10 xl:p-14 text-white">
                <div class="absolute inset-0 bg-gradient-to-br from-[#0b1c3d]/90 via-[#1660eb]/55 to-[#0b1c3d]/85 pointer-events-none"></div>

                <div></div>

                <div class="relative z-10 space-y-4 my-auto">
                    <h1 class="text-3xl xl:text-4xl font-bold font-display leading-tight">
                        Mulai Langkah<br>
                        Juaramu di <span class="text-blue-300">Del Olympic</span>
                    </h1>
                    <p class="text-blue-100/90 text-base leading-relaxed max-w-sm">
                        Bergabunglah dengan ribuan talenta muda di kompetisi olimpiade akademik Institut Teknologi Del.
                    </p>
                </div>

                <div class="relative z-10 text-blue-200/75 text-xs">
                    © {{ date('Y') }} Del Olympic — Institut Teknologi Del
                </div>
            </div>
        </div>

        {{-- SISI KANAN: Kartu Langkah 1 (Lega & Bersih) --}}
        <div class="w-full lg:w-[58%] flex flex-col items-center justify-center min-h-screen bg-[#f8fafc] px-4 py-10 sm:px-8">
            <div class="w-full max-w-[460px] animate-fade-in-up">

                {{-- Tombol kembali ke pilih peran --}}
                <div class="mb-4">
                    <button type="button"
                            onclick="showRoleSelection()"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-500 hover:text-blue-600 transition group cursor-pointer">
                        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Ganti Pilihan Peran</span>
                    </button>
                </div>

                {{-- Card Putih Utama --}}
                <div class="bg-white rounded-3xl px-7 py-8 sm:px-10 sm:py-10 register-card border border-slate-100">

                    {{-- Indikator 2 Langkah --}}
                    <div class="flex items-center gap-3 mb-7">
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shadow-sm shadow-blue-600/30">
                                1
                            </span>
                            <span class="text-sm font-semibold text-blue-600">Buat Akun</span>
                        </div>
                        <div class="flex-1 h-px bg-slate-200"></div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="w-7 h-7 rounded-full bg-slate-100 text-slate-400 text-xs font-semibold flex items-center justify-center">
                                2
                            </span>
                            <span id="step2-label" class="text-sm font-medium text-slate-400">
                                {{ $activeRole === 'penyelenggara' ? 'Data Lembaga' : 'Biodata Siswa' }}
                            </span>
                        </div>
                    </div>

                    {{-- Header --}}
                    <div class="mb-6">
                        <h2 id="form-title" class="text-2xl sm:text-[26px] font-bold font-display text-slate-900 tracking-tight">
                            {{ $activeRole === 'penyelenggara' ? 'Daftar sebagai Penyelenggara' : 'Daftar sebagai Peserta' }}
                        </h2>
                        <p id="form-subtitle" class="text-slate-500 text-sm mt-1.5">
                            {{ $activeRole === 'penyelenggara' ? 'Buat akun penanggung jawab untuk mulai mendaftarkan lembaga.' : 'Buat akun untuk mulai mendaftar olimpiade.' }}
                        </p>
                    </div>

                    {{-- Flash Error --}}
                    @if (session('error'))
                        <div class="mb-5 flex items-start gap-2.5 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-4 py-3 text-xs leading-relaxed">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    {{-- Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-5 flex items-start gap-2.5 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-4 py-3 text-xs">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Tombol Lanjutkan dengan Google --}}
                    <a id="btn-google-register"
                       href="{{ route('auth.google.redirect', ['role' => $activeRole, 'intent' => 'register']) }}"
                       class="w-full flex items-center justify-center gap-3 py-3 px-4 rounded-xl bg-white hover:bg-slate-50 active:bg-slate-100 border border-slate-200 text-slate-700 text-sm font-semibold shadow-2xs transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45c-.28 1.49-1.12 2.75-2.38 3.6v2.99h3.85c2.25-2.07 3.57-5.12 3.57-8.62z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.85-2.99c-1.07.72-2.44 1.15-4.08 1.15-3.14 0-5.8-2.12-6.75-4.97H1.27v3.08C3.24 21.28 7.3 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.25 14.28A7.22 7.22 0 014.87 12c0-.79.14-1.56.38-2.28V6.64H1.27A11.99 11.99 0 000 12c0 1.94.46 3.77 1.27 5.36l3.98-3.08z"/>
                            <path fill="#EA4335" d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.3 0 3.24 2.72 1.27 6.64l3.98 3.08C6.2 6.87 8.86 4.75 12 4.75z"/>
                        </svg>
                        <span>Lanjutkan dengan Google</span>
                    </a>

                    {{-- Divider --}}
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="bg-white px-3 text-slate-400">atau daftar dengan email</span>
                        </div>
                    </div>

                    {{-- Form Langkah 1 --}}
                    <form id="form-register-step1"
                          method="POST"
                          action="{{ route('register.step1') }}"
                          class="space-y-4"
                          novalidate>
                        @csrf

                        <input type="hidden" name="role" id="input-role" value="{{ $activeRole }}">

                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="name" id="label-name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ $activeRole === 'penyelenggara' ? 'Nama Penanggung Jawab' : 'Nama Lengkap' }} <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                autocomplete="name"
                                value="{{ $prefillName }}"
                                required
                                placeholder="{{ $activeRole === 'penyelenggara' ? 'Nama lengkap penanggung jawab' : 'Sesuai ijazah / NISN' }}"
                                class="input-field w-full px-4 py-3 rounded-xl border {{ $errors->has('name') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                            >
                        </div>

                        {{-- Email Aktif --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Email Aktif <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                value="{{ $prefillEmail }}"
                                required
                                placeholder="nama@gmail.com"
                                class="input-field w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                            >
                            <p class="mt-1.5 text-xs text-slate-500">
                                Link verifikasi akan dikirim ke email ini.
                            </p>
                        </div>

                        {{-- Kata Sandi & Konfirmasi Sandi --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                                    Kata Sandi <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        autocomplete="new-password"
                                        required
                                        placeholder="Min. 8 karakter"
                                        class="input-field w-full pl-3.5 pr-10 py-3 rounded-xl border {{ $errors->has('password') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                    <button
                                        type="button"
                                        onclick="togglePasswordVisibility('password', 'icon-eye-1', 'icon-eye-off-1')"
                                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan kata sandi">
                                        <svg id="icon-eye-1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg id="icon-eye-off-1" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                                    Konfirmasi Sandi <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        autocomplete="new-password"
                                        required
                                        placeholder="Ulangi sandi"
                                        class="input-field w-full pl-3.5 pr-10 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                    <button
                                        type="button"
                                        onclick="togglePasswordVisibility('password_confirmation', 'icon-eye-2', 'icon-eye-off-2')"
                                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                                        <svg id="icon-eye-2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <svg id="icon-eye-off-2" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Checkbox Persetujuan --}}
                        <div class="pt-1">
                            <label class="flex items-start gap-2.5 cursor-pointer select-none">
                                <input
                                    id="terms"
                                    name="terms"
                                    type="checkbox"
                                    value="1"
                                    {{ old('terms', $draft ? '1' : '') ? 'checked' : '' }}
                                    required
                                    class="w-4 h-4 mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer accent-blue-600 shrink-0"
                                >
                                <span class="text-xs text-slate-600 leading-relaxed">
                                    Saya menyetujui <span class="text-blue-600 font-medium">Syarat &amp; Ketentuan</span> serta <span class="text-blue-600 font-medium">Kebijakan Privasi</span>.
                                </span>
                            </label>
                        </div>

                        {{-- Tombol Lanjutkan --}}
                        <button
                            type="submit"
                            id="btn-submit"
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-6 mt-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-600/25 transition transform hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer">
                            <svg id="btn-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                            </svg>
                            <span id="btn-text">Lanjutkan</span>
                        </button>
                    </form>
                </div>

                {{-- Footer link di bawah card --}}
                <p class="mt-6 text-center text-sm text-slate-600">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline ml-1">
                        Masuk
                    </a>
                </p>

                <p class="mt-4 text-center text-xs text-slate-400 lg:hidden">
                    © {{ date('Y') }} Del Olympic — Institut Teknologi Del
                </p>
            </div>
        </div>
    </div>

    <script>
        const googleRedirectBaseUrl = @json(route('auth.google.redirect'));

        function selectRoleAndOpenForm(role) {
            setRoleForm(role);
            document.getElementById('view-role-selection').classList.add('hidden');
            document.getElementById('view-role-selection').classList.remove('flex');

            const formView = document.getElementById('view-registration-form');
            formView.classList.remove('hidden');
            formView.classList.add('flex');

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function showRoleSelection() {
            const formView = document.getElementById('view-registration-form');
            formView.classList.add('hidden');
            formView.classList.remove('flex');

            const roleView = document.getElementById('view-role-selection');
            roleView.classList.remove('hidden');
            roleView.classList.add('flex');

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function setRoleForm(role) {
            document.getElementById('input-role').value = role;

            const formTitle = document.getElementById('form-title');
            const formSubtitle = document.getElementById('form-subtitle');
            const step2Label = document.getElementById('step2-label');
            const labelName = document.getElementById('label-name');
            const inputName = document.getElementById('name');
            const googleBtn = document.getElementById('btn-google-register');

            if (googleBtn) {
                googleBtn.href = `${googleRedirectBaseUrl}?role=${encodeURIComponent(role)}&intent=register`;
            }

            if (role === 'penyelenggara') {
                formTitle.textContent = 'Daftar sebagai Penyelenggara';
                formSubtitle.textContent = 'Buat akun penanggung jawab untuk mulai mendaftarkan lembaga.';
                step2Label.textContent = 'Data Lembaga';
                labelName.innerHTML = 'Nama Penanggung Jawab <span class="text-red-500">*</span>';
                inputName.placeholder = 'Nama lengkap penanggung jawab';
            } else {
                formTitle.textContent = 'Daftar sebagai Peserta';
                formSubtitle.textContent = 'Buat akun untuk mulai mendaftar olimpiade.';
                step2Label.textContent = 'Biodata Siswa';
                labelName.innerHTML = 'Nama Lengkap <span class="text-red-500">*</span>';
                inputName.placeholder = 'Sesuai ijazah / NISN';
            }
        }

        function togglePasswordVisibility(inputId, eyeId, eyeOffId) {
            const input = document.getElementById(inputId);
            const iconShow = document.getElementById(eyeId);
            const iconHide = document.getElementById(eyeOffId);

            if (input.type === 'password') {
                input.type = 'text';
                iconShow.classList.add('hidden');
                iconHide.classList.remove('hidden');
            } else {
                input.type = 'password';
                iconShow.classList.remove('hidden');
                iconHide.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            setRoleForm(@json($activeRole));
        });

        document.getElementById('form-register-step1').addEventListener('submit', function () {
            const btn = document.getElementById('btn-submit');
            const spinner = document.getElementById('btn-spinner');
            const text = document.getElementById('btn-text');

            btn.classList.add('btn-loading');
            spinner.classList.remove('hidden');
            text.textContent = 'Memeriksa...';
        });
    </script>

    @include('partials.whatsapp-helpdesk')
</body>
</html>
