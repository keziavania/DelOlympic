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
    @include('partials.theme-config')

    <style>
        .bg-campus {
            background-image: url('{{ asset('images/del-campus.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .register-card {
            box-shadow: 0 20px 50px rgba(7, 25, 82, 0.08), 0 4px 16px rgba(7, 25, 82, 0.04);
        }

        .role-card-3d {
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.25s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .role-card-3d .role-spotlight {
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .role-card-3d:hover .role-spotlight {
            opacity: 1;
        }
        .btn-sheen {
            position: relative;
            overflow: hidden;
        }
        .btn-sheen::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(110deg, transparent 0%, rgba(255, 255, 255, 0.45) 50%, transparent 100%);
            transform: skewX(-22deg);
            transition: left 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .btn-sheen:hover::after {
            left: 145%;
        }
        .btn-grad-flow {
            background-size: 200% 200%;
            background-position: 0% 50%;
            transition: background-position 0.5s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }
        .btn-grad-flow:hover {
            background-position: 100% 50%;
        }
        @keyframes kineticGrad {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .text-kinetic-light {
            background-image: linear-gradient(90deg, #FFFFFF, #A7E3EA, #56B6C6, #EFE3CA, #FFFFFF);
            background-size: 250% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: kineticGrad 6s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .role-card-3d,
            .btn-sheen::after,
            .btn-grad-flow,
            .text-kinetic-light {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen antialiased text-[#071952] bg-[#FAF6EE] selection:bg-[#071952] selection:text-[#EFE3CA] relative">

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
    {{-- TAMPILAN 1: PILIHAN PERAN (SINEMATIK DARK STEM 3D — OPSI 2)               --}}
    {{-- ========================================================================= --}}
    <div id="view-role-selection"
         class="{{ $showFormInitially ? 'hidden' : 'flex' }} min-h-screen flex-col items-center justify-center px-4 py-14 sm:px-6 lg:px-8 relative overflow-hidden"
         style="background: radial-gradient(circle at 18% 20%, rgba(26, 140, 174, 0.28) 0%, transparent 48%), radial-gradient(circle at 82% 82%, rgba(86, 182, 198, 0.22) 0%, transparent 48%), #071952;">

        <!-- Canvas Konstelasi STEM Interaktif -->
        <canvas id="role-stem-canvas" class="pointer-events-none absolute inset-0 w-full h-full z-0" aria-hidden="true"></canvas>

        <!-- Tombol Kembali ke Beranda (Frosted Dark Glass) -->
        <a href="{{ url('/') }}"
           class="fixed top-5 left-5 z-50 inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white/12 hover:bg-white/20 backdrop-blur-xl text-white text-xs sm:text-sm font-semibold shadow-lg shadow-black/20 border border-white/25 hover:border-[#8ACBD0]/70 transition-all transform hover:-translate-y-0.5 group">
            <svg class="w-4 h-4 text-[#8ACBD0] transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>

        <div class="w-full max-w-4xl mx-auto relative z-10 animate-fade-in-up">
            <!-- Header Brand & Title -->
            <div class="text-center mb-10 sm:mb-12">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white/95 backdrop-blur-md shadow-lg shadow-[#56B6C6]/25 ring-2 ring-[#56B6C6]/40 hover:ring-[#8ACBD0] hover:-translate-y-0.5 transition-all duration-300 group mb-5">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo Del Olympic"
                         class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-105">
                    <span class="h-5 w-px bg-[#8ACBD0]/60"></span>
                    <span class="text-xs font-extrabold tracking-wide text-[#071952] pr-1">Del Olympic</span>
                </a>

                <h1 class="text-3xl sm:text-5xl font-black font-display tracking-tight text-kinetic-light">
                    Selamat Datang
                </h1>
                <p class="mt-2.5 text-sm sm:text-base text-white/75 font-medium">
                    Silakan pilih peran untuk melanjutkan pendaftaran akun Del Olympic
                </p>
            </div>

            <!-- Grid 2 Kartu Peran 3D -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 max-w-3xl mx-auto" style="perspective: 1100px;">
                {{-- KARTU PESERTA --}}
                <div class="role-card-3d relative bg-white/95 backdrop-blur-xl rounded-3xl p-8 sm:p-9 border border-white/80 hover:border-[#56B6C6] shadow-xl shadow-black/25 hover:shadow-2xl hover:shadow-[#56B6C6]/30 flex flex-col justify-between text-center overflow-hidden group">
                    <div class="role-spotlight absolute inset-0 z-10 rounded-3xl"></div>
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#1A8CAE] to-[#56B6C6]"></div>

                    <div class="relative z-20 flex flex-col items-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#E8F4FC] text-[#0B4F7A] border border-[#96CBE0]/70 mb-5">
                            Pelajar &amp; Mahasiswa
                        </span>
                        <div class="w-18 h-18 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#E8F4FC] to-[#D4EEF4] text-[#071952] flex items-center justify-center mb-5 shadow-sm transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6">
                            <svg class="w-9 h-9 sm:w-10 sm:h-10 text-[#1A8CAE]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-extrabold font-display text-[#071952] mb-2">Peserta</h2>
                        <p class="text-sm text-slate-600 leading-relaxed max-w-xs mb-7">
                            Daftar sebagai peserta untuk mengikuti olimpiade sains, matematika, kompetisi IT, dan raih prestasi membanggakan.
                        </p>
                    </div>

                    <div class="relative z-20 w-full">
                        <button type="button"
                                onclick="selectRoleAndOpenForm('peserta')"
                                class="btn-sheen btn-grad-flow w-full py-3.5 px-6 rounded-2xl text-white font-bold text-sm shadow-lg shadow-[#1A8CAE]/35 hover:shadow-xl hover:shadow-[#56B6C6]/50 hover:-translate-y-0.5 active:scale-95 flex items-center justify-center gap-2 cursor-pointer group/btn"
                                style="background-image: linear-gradient(90deg, #0B3B8C, #1A8CAE, #56B6C6, #1A8CAE);">
                            <span>Daftar sebagai Peserta</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- KARTU PENYELENGGARA --}}
                <div class="role-card-3d relative bg-white/95 backdrop-blur-xl rounded-3xl p-8 sm:p-9 border border-white/80 hover:border-[#8ACBD0] shadow-xl shadow-black/25 hover:shadow-2xl hover:shadow-[#56B6C6]/30 flex flex-col justify-between text-center overflow-hidden group">
                    <div class="role-spotlight absolute inset-0 z-10 rounded-3xl"></div>
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#071952] via-[#0D3575] to-[#1A8CAE]"></div>

                    <div class="relative z-20 flex flex-col items-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#EEF2FA] text-[#071952] border border-[#071952]/15 mb-5">
                            Panitia &amp; Institusi
                        </span>
                        <div class="w-18 h-18 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#071952] to-[#1A8CAE] text-white flex items-center justify-center mb-5 shadow-md shadow-[#071952]/25 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-9 h-9 sm:w-10 sm:h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-extrabold font-display text-[#071952] mb-2">Penyelenggara</h2>
                        <p class="text-sm text-slate-600 leading-relaxed max-w-xs mb-7">
                            Daftar sebagai penyelenggara untuk membuat ajang lomba, mengelola peserta, memverifikasi data, dan mengumumkan hasil.
                        </p>
                    </div>

                    <div class="relative z-20 w-full">
                        <button type="button"
                                onclick="selectRoleAndOpenForm('penyelenggara')"
                                class="btn-sheen btn-grad-flow w-full py-3.5 px-6 rounded-2xl text-white font-bold text-sm shadow-lg shadow-[#071952]/35 hover:shadow-xl hover:shadow-[#1A8CAE]/50 hover:-translate-y-0.5 active:scale-95 flex items-center justify-center gap-2 cursor-pointer group/btn"
                                style="background-image: linear-gradient(90deg, #071952, #0D3575, #1A8CAE, #0D3575);">
                            <span>Daftar sebagai Penyelenggara</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover/btn:translate-x-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tautan Masuk ke Akun Terpadu (Bersih & Tidak Dobel) -->
            <div class="mt-8 text-center">
                <p class="inline-flex flex-wrap items-center justify-center gap-1.5 text-sm text-white/80 bg-white/8 backdrop-blur-md border border-white/15 px-5 py-2.5 rounded-full">
                    <span>Sudah punya akun Del Olympic?</span>
                    <a href="{{ route('login') }}" class="font-bold text-[#8ACBD0] hover:text-white transition-colors inline-flex items-center gap-1 group">
                        <span>Masuk ke Akun</span>
                        <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                    </a>
                </p>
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
                <div class="absolute inset-0 bg-gradient-to-br from-[#071952]/90 via-[#071952]/75 to-[#0D2B7A]/85 pointer-events-none"></div>

                <div></div>

                <div class="relative z-10 space-y-4 my-auto">
                    <h1 class="text-3xl xl:text-4xl font-bold font-display leading-tight">
                        Mulai Langkah<br>
                        Juaramu di <span class="text-[#8ACBD0]">Del Olympic</span>
                    </h1>
                    <p class="text-[#EFE3CA]/90 text-base leading-relaxed max-w-sm">
                        Bergabunglah dengan ribuan talenta muda di kompetisi olimpiade akademik Institut Teknologi Del.
                    </p>
                </div>

                <div class="relative z-10 text-[#EFE3CA]/70 text-xs">
                    © {{ date('Y') }} Del Olympic — Institut Teknologi Del
                </div>
            </div>
        </div>

        {{-- SISI KANAN: Kartu Langkah 1 (Lega & Bersih) --}}
        <div class="w-full lg:w-[58%] flex flex-col items-center justify-center min-h-screen bg-[#FAF6EE] px-4 py-10 sm:px-8">
            <div class="w-full max-w-[460px] animate-fade-in-up">

                {{-- Tombol kembali ke pilih peran --}}
                <div class="mb-4">
                    <button type="button"
                            onclick="showRoleSelection()"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-[#071952]/75 hover:text-[#071952] transition group cursor-pointer">
                        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Ganti Pilihan Peran</span>
                    </button>
                </div>

                {{-- Card Putih Utama --}}
                <div class="bg-white rounded-3xl px-7 py-8 sm:px-10 sm:py-10 register-card border border-[#8ACBD0]/45">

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

        // 3D Tilt & Spotlight untuk Kartu Peran + Konstelasi STEM Interaktif (Opsi 2)
        (function initRoleSelectionEffects() {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const supportsHover = window.matchMedia('(hover: hover)').matches;

            if (!prefersReducedMotion && supportsHover) {
                document.querySelectorAll('.role-card-3d').forEach(function (card) {
                    const spot = card.querySelector('.role-spotlight');
                    card.addEventListener('mousemove', function (e) {
                        const r = card.getBoundingClientRect();
                        const x = e.clientX - r.left;
                        const y = e.clientY - r.top;
                        const rx = ((y - r.height / 2) / (r.height / 2)) * -4;
                        const ry = ((x - r.width / 2) / (r.width / 2)) * 4;
                        card.style.transform = `translateY(-6px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
                        if (spot) {
                            spot.style.background = `radial-gradient(280px circle at ${x}px ${y}px, rgba(86, 182, 198, 0.16), transparent 70%)`;
                        }
                    });
                    card.addEventListener('mouseleave', function () {
                        card.style.transform = '';
                        if (spot) spot.style.background = 'none';
                    });
                });
            }

            const container = document.getElementById('view-role-selection');
            const canvas = document.getElementById('role-stem-canvas');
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
