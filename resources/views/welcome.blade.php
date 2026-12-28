<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Del Olympic - Platform Kompetisi Akademik & Olimpiade Terpercaya</title>

    <!-- Google Fonts: Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme-config')
    <style>
        /* Animasi Hover Dinamis & 3D (Gaya B) */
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
            left: 140%;
        }

        .btn-grad-flow {
            background-size: 200% 200%;
            background-position: 0% 50%;
            transition: background-position 0.5s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }
        .btn-grad-flow:hover {
            background-position: 100% 50%;
        }

        .btn-curtain-fill {
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .btn-curtain-fill::before {
            content: "";
            position: absolute;
            inset: 0;
            background: #071952;
            transform: translateY(100%);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: -1;
        }
        .btn-curtain-fill:hover::before {
            transform: translateY(0);
        }

        .card-banner-sheen::after {
            content: "";
            position: absolute;
            top: 0;
            left: -130%;
            width: 55%;
            height: 100%;
            background: linear-gradient(115deg, transparent 0%, rgba(255, 255, 255, 0.22) 50%, transparent 100%);
            transform: skewX(-20deg);
            transition: left 0.75s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
            z-index: 15;
        }
        .competition-card-3d:hover .card-banner-sheen::after {
            left: 150%;
        }

        .competition-card-3d {
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.25s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .competition-card-3d .card-spotlight {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .competition-card-3d:hover .card-spotlight {
            opacity: 1;
        }

        /* Kotak Filter 3D + Dropdown Glass-Ice */
        .filter-3d-card {
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.25s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .filter-3d-card .filter-spotlight {
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .filter-3d-card:hover .filter-spotlight {
            opacity: 1;
        }
        .glass-dd {
            transform-origin: top center;
            opacity: 0;
            transform: translateY(-6px) scale(0.97);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .glass-dd.open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .dd-chev {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dd-chev.open {
            transform: rotate(180deg);
        }

        /* Pengumuman & Timeline: Geser Samping (Drawer Cerah Soft Sky-Aqua) */
        .announcement-tl-item .tl-node {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }
        .announcement-tl-item:hover .tl-node,
        .announcement-tl-item.is-open .tl-node {
            transform: scale(1.3);
            box-shadow: 0 0 0 6px rgba(86, 182, 198, 0.28);
        }
        .announcement-slide-card {
            position: relative;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .announcement-tl-item:hover .announcement-slide-card,
        .announcement-tl-item.is-open .announcement-slide-card {
            transform: translateX(4px) translateY(-2px);
        }
        .announcement-slide-front {
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s ease;
        }
        .announcement-tl-item:hover .announcement-slide-front,
        .announcement-tl-item.is-open .announcement-slide-front {
            transform: translateX(-28px);
            opacity: 0.12;
        }
        .announcement-slide-overlay {
            position: absolute;
            inset: 0;
            transform: translateX(102%);
            transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .announcement-tl-item:hover .announcement-slide-overlay,
        .announcement-tl-item.is-open .announcement-slide-overlay {
            transform: translateX(0);
        }

        /* Header Daftar Lomba: Shimmer Badge + Aksen STEM Melayang Lembut */
        @keyframes badgeShimmerSlide {
            0% { left: -120%; }
            55%, 100% { left: 150%; }
        }
        .badge-shimmer {
            position: relative;
            overflow: hidden;
        }
        .badge-shimmer::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 50%;
            height: 100%;
            background: linear-gradient(110deg, transparent 0%, rgba(255, 255, 255, 0.7) 50%, transparent 100%);
            transform: skewX(-20deg);
            animation: badgeShimmerSlide 3.8s ease-in-out infinite;
            pointer-events: none;
        }
        @keyframes stemHeaderBob {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(5deg); }
        }
        .stem-bob-1 { animation: stemHeaderBob 5.2s ease-in-out infinite; }
        .stem-bob-2 { animation: stemHeaderBob 6.4s ease-in-out infinite reverse; }

        /* Hero Sinematik: Gradasi Teks Hidup + Tagline Dinamis */
        @keyframes heroKineticGrad {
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
            animation: heroKineticGrad 6s ease-in-out infinite;
        }
        @keyframes heroTaglinePop {
            0% { opacity: 0; transform: translateY(8px); filter: blur(3px); }
            100% { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        .hero-tagline-pop {
            animation: heroTaglinePop 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @media (prefers-reduced-motion: reduce) {
            .btn-sheen::after,
            .btn-curtain-fill::before,
            .card-banner-sheen::after,
            .competition-card-3d,
            .filter-3d-card,
            .glass-dd,
            .dd-chev,
            .btn-grad-flow,
            .announcement-tl-item .tl-node,
            .announcement-slide-card,
            .announcement-slide-front,
            .announcement-slide-overlay,
            .badge-shimmer::after,
            .stem-bob-1,
            .stem-bob-2,
            .text-kinetic-light,
            .hero-tagline-pop {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>
<body class="bg-white text-[#071952] antialiased min-h-screen flex flex-col justify-between selection:bg-[#071952] selection:text-[#EFE3CA]">

    @php
        $dashboardUrl = auth()->check()
            ? match (Auth::user()->role) {
                'admin'         => route('admin.dashboard'),
                'penyelenggara' => route('penyelenggara.dashboard'),
                'peserta'       => route('peserta.dashboard'),
                default         => route('home'),
            }
            : route('register');
    @endphp

    <!-- HERO SECTION WITH FULL-WIDTH GERBANG INSTITUT TEKNOLOGI DEL PHOTO -->
    <section class="relative min-h-screen flex flex-col justify-between overflow-hidden bg-[#071952] bg-cover bg-center bg-no-repeat"
             style="background-image: url('{{ asset('images/gerbang-del.jpg') }}');">
        <!-- Veil sinematik Deep Navy dari kiri agar teks putih & cyan menyala sementara gerbang IT Del di kanan tetap cerah -->
        <div class="pointer-events-none absolute inset-0 z-10 md:hidden"
             style="background: linear-gradient(180deg, rgba(7,25,82,0.55) 0%, rgba(7,25,82,0.82) 55%, rgba(7,25,82,0.72) 100%);"></div>
        <div class="pointer-events-none hidden md:block absolute inset-0 z-10"
             style="background: linear-gradient(95deg, rgba(7,25,82,0.88) 0%, rgba(7,25,82,0.68) 38%, rgba(7,25,82,0.22) 60%, rgba(7,25,82,0) 78%);"></div>

        <!-- FLOATING TOP NAVBAR: SPLIT ISLANDS (OPSI 3) -->
        <div class="relative z-30 w-full px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6">
            <header class="max-w-6xl mx-auto flex items-center justify-between gap-2 sm:gap-4">
                <!-- ISLAND 1: LOGO RESMI -->
                <a href="#" class="inline-flex items-center bg-white/85 backdrop-blur-xl px-4 sm:px-5 py-2 rounded-full shadow-lg shadow-[#071952]/15 border border-white/80 ring-1 ring-[#8ACBD0]/35 hover:bg-white/95 hover:-translate-y-0.5 transition-all duration-300 group">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo Del Olympic"
                        class="h-8 sm:h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                    >
                </a>

                <!-- ISLAND 2: MENU NAVIGASI TENGAH DENGAN SLIDING PILL -->
                <nav id="island-nav" class="hidden md:flex relative items-center bg-white/85 backdrop-blur-xl p-1.5 rounded-full shadow-lg shadow-[#071952]/15 border border-white/80 ring-1 ring-[#8ACBD0]/35 text-sm">
                    <div id="island-nav-pill" class="absolute top-1.5 bottom-1.5 left-0 rounded-full bg-[#071952] shadow-md shadow-[#071952]/25 transition-all duration-300 ease-out pointer-events-none"></div>
                    <a href="#" class="island-nav-link relative z-10 px-4 lg:px-5 py-1.5 rounded-full font-semibold text-white transition-colors duration-200">
                        Beranda
                    </a>
                    <a href="#daftar-lomba" class="island-nav-link relative z-10 px-4 lg:px-5 py-1.5 rounded-full font-medium text-[#071952]/80 transition-colors duration-200">
                        Kompetisi
                    </a>
                    <a href="#pengumuman" class="island-nav-link relative z-10 px-4 lg:px-5 py-1.5 rounded-full font-medium text-[#071952]/80 transition-colors duration-200">
                        Pengumuman
                    </a>
                </nav>

                <!-- ISLAND 3: KAPSUL AKSI AKUN & MENU MOBILE -->
                <div class="inline-flex items-center bg-white/85 backdrop-blur-xl p-1.5 rounded-full shadow-lg shadow-[#071952]/15 border border-white/80 ring-1 ring-[#8ACBD0]/35 gap-1.5">
                    @auth
                        <!-- Tombol Masuk ke Dashboard -->
                        <a href="{{ $dashboardUrl }}"
                           class="btn-sheen btn-grad-flow inline-flex items-center justify-center text-white font-bold text-xs sm:text-sm pl-1.5 pr-3.5 sm:pr-4 py-1.5 rounded-full shadow-md shadow-[#1A8CAE]/30 hover:shadow-lg hover:shadow-[#56B6C6]/45 hover:-translate-y-0.5 active:scale-95 gap-2 group"
                           style="background-image: linear-gradient(90deg, #0B3B8C, #1A8CAE, #56B6C6, #1A8CAE);">
                            <span class="w-6 h-6 rounded-full bg-white/20 ring-1 ring-white/40 text-white flex items-center justify-center text-xs font-bold uppercase">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span>Dashboard</span>
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>

                        <!-- Tombol Keluar (Logout) Ringkas -->
                        <form method="POST" action="{{ route('logout') }}" class="inline-flex m-0">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-full text-[#071952]/75 hover:bg-red-500 hover:text-white active:scale-95 transition-all duration-200 cursor-pointer"
                                    title="Keluar dari akun"
                                    aria-label="Keluar dari akun">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    @else
                        <!-- Tombol Daftar Akun -->
                        <a href="{{ route('register') }}"
                           class="btn-sheen btn-grad-flow inline-flex items-center justify-center text-white font-bold text-xs sm:text-sm px-4 py-1.5 rounded-full shadow-md shadow-[#1A8CAE]/30 hover:shadow-lg hover:shadow-[#56B6C6]/45 hover:-translate-y-0.5 active:scale-95 gap-1.5 group"
                           style="background-image: linear-gradient(90deg, #0B3B8C, #1A8CAE, #56B6C6, #1A8CAE);">
                            <svg class="w-4 h-4 text-white transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            <span>Daftar</span>
                        </a>

                        <!-- Tombol Masuk / Login -->
                        <a href="{{ route('login') }}"
                           class="btn-curtain-fill inline-flex items-center justify-center bg-transparent text-[#071952] hover:text-white font-semibold text-xs sm:text-sm px-3.5 sm:px-4 py-1.5 rounded-full border border-[#071952]/30 hover:border-[#071952] active:scale-95 transition-all duration-300 gap-1.5 group">
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span>Masuk</span>
                        </a>
                    @endauth

                    <!-- TOMBOL MENU MOBILE -->
                    <button type="button"
                            id="mobile-menu-toggle"
                            onclick="toggleWelcomeMobileMenu()"
                            class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full text-[#071952] hover:bg-[#EBF6F7] transition cursor-pointer"
                            aria-label="Buka menu navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- DROPDOWN NAVIGASI MOBILE -->
            <div id="welcome-mobile-menu" class="hidden md:hidden max-w-6xl mx-auto mt-2.5 bg-white/90 backdrop-blur-xl rounded-2xl shadow-lg border border-white/80 ring-1 ring-[#8ACBD0]/40 p-3 space-y-1 text-sm">
                <a href="#" onclick="toggleWelcomeMobileMenu(false)" class="block px-4 py-2 rounded-xl text-[#071952] hover:bg-[#EBF6F7] font-medium">Beranda</a>
                <a href="#daftar-lomba" onclick="toggleWelcomeMobileMenu(false)" class="block px-4 py-2 rounded-xl text-[#071952] hover:bg-[#EBF6F7] font-medium">Kompetisi</a>
                <a href="#pengumuman" onclick="toggleWelcomeMobileMenu(false)" class="block px-4 py-2 rounded-xl text-[#071952] hover:bg-[#EBF6F7] font-medium">Pengumuman</a>
            </div>
        </div>

        <!-- HERO CONTENT: SINEMATIK GELAP KIRI + TAGLINE HIDUP -->
        <div class="relative z-20 w-full my-auto py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-6 sm:px-14 lg:px-20">
                <div class="relative max-w-lg lg:max-w-[540px] text-left text-white">
                    <!-- Eyebrow Badge -->
                    <p id="hero-eyebrow" class="badge-shimmer inline-flex items-center gap-2 text-xs sm:text-[13px] font-semibold uppercase tracking-[0.12em] text-[#8ACBD0] bg-white/10 backdrop-blur-md border border-[#56B6C6]/45 px-4 py-1.5 rounded-full mb-4 shadow-md">
                        <span class="w-2 h-2 rounded-full bg-[#56B6C6] animate-pulse shrink-0"></span>
                        <span>INSTITUT TEKNOLOGI DEL &bull; KOMPETISI TAHUNAN</span>
                    </p>

                    <!-- Judul Utama -->
                    <h1 id="hero-title" class="font-display tracking-tight mb-4">
                        <span class="block text-3xl sm:text-4xl lg:text-[2.9rem] font-extrabold leading-tight text-white/95 drop-shadow-[0_2px_12px_rgba(7,25,82,0.45)]">Selamat Datang di</span>
                        <span class="block text-5xl sm:text-6xl lg:text-[4.5rem] font-black leading-[1.03] mt-0.5 text-kinetic-light drop-shadow-[0_4px_18px_rgba(7,25,82,0.45)]">Del Olympic</span>
                    </h1>

                    <!-- Tagline Hidup (Berganti Kalimat Otomatis) -->
                    <div id="hero-tagline" class="inline-flex items-center gap-2.5 bg-[#071952]/75 backdrop-blur-md border border-[#56B6C6]/45 px-4 py-2 rounded-xl mb-4 shadow-lg shadow-black/20">
                        <span class="text-sm text-[#56B6C6] shrink-0">&#10022;</span>
                        <span id="hero-dynamic-tagline" class="hero-tagline-pop text-sm sm:text-base font-extrabold uppercase tracking-[0.1em] text-[#EFE3CA]">
                            SHOW YOUR SKILLS.
                        </span>
                    </div>

                    <!-- Deskripsi Singkat -->
                    <p id="hero-description" class="text-sm sm:text-base text-white/90 font-medium leading-relaxed max-w-lg mb-7 drop-shadow-[0_1px_6px_rgba(7,25,82,0.5)]">
                        Ajang kompetisi sains dan teknologi tahunan terbesar di Institut Teknologi Del. Tunjukkan bakat terbaikmu dan raih momen kemenanganmu.
                    </p>

                    <!-- Tombol CTA Hero -->
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="{{ $dashboardUrl }}"
                           class="btn-sheen btn-grad-flow inline-flex items-center justify-center gap-2 rounded-full text-white font-bold text-sm px-6 py-3 shadow-lg shadow-[#56B6C6]/30 hover:shadow-xl hover:shadow-[#56B6C6]/50 hover:-translate-y-1 hover:scale-[1.03] active:scale-95 ring-0 hover:ring-4 hover:ring-[#56B6C6]/35 group"
                           style="background-image: linear-gradient(90deg, #1A8CAE, #56B6C6, #1A8CAE, #0B3B8C);">
                            <span>{{ auth()->check() ? 'Buka Dashboard' : 'Daftar Sekarang' }}</span>
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-2 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        <a href="#daftar-lomba"
                           class="btn-curtain-fill inline-flex items-center justify-center gap-0 hover:gap-2 rounded-full bg-white/15 backdrop-blur-md text-white hover:text-white border-2 border-white/75 hover:border-[#071952] font-semibold text-sm px-6 py-3 shadow-sm hover:shadow-xl hover:shadow-[#071952]/35 hover:-translate-y-1 hover:scale-[1.03] active:scale-95 transition-all duration-300 group">
                            <span>Jelajahi Kompetisi</span>
                            <svg class="w-0 opacity-0 group-hover:w-4 group-hover:opacity-100 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Spacer bawah agar penuh 1 layar -->
        <div class="relative z-10 h-6"></div>
    </section>

    <!-- MAIN BODY SECTION -->
    <main class="flex-grow">
        
        <!-- HEADER HALAMAN: DAFTAR LOMBA, PENCARIAN & FILTER (LATAR PUTIH BERSIH #FFFFFF) -->
        <section id="daftar-lomba" class="relative pt-14 pb-16 bg-white border-b border-[#E8DFCE]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header Halaman (Opsi 3: Soft Halo Glow + Aksen Simbol STEM) -->
                <div class="relative text-center max-w-2xl mx-auto mb-10 py-2">
                    <!-- Cahaya Halo Biru-Aqua Lembut -->
                    <div class="pointer-events-none absolute inset-x-10 -inset-y-4 rounded-full blur-2xl opacity-75"
                         style="background: radial-gradient(ellipse at center, rgba(138, 203, 208, 0.32) 0%, rgba(232, 242, 252, 0.28) 50%, transparent 75%);"></div>

                    <!-- Aksen Simbol STEM Samar Melayang -->
                    <span class="stem-bob-1 pointer-events-none hidden sm:block absolute left-2 top-3 font-mono text-xl font-bold text-[#1A8CAE]/25 select-none" aria-hidden="true">&Sigma;</span>
                    <span class="stem-bob-2 pointer-events-none hidden sm:block absolute left-12 bottom-2 font-mono text-xs font-bold text-[#071952]/20 select-none" aria-hidden="true">&lt;/&gt;</span>
                    <span class="stem-bob-2 pointer-events-none hidden sm:block absolute right-4 top-2 font-mono text-xl font-bold text-[#1A8CAE]/25 select-none" aria-hidden="true">&pi;</span>
                    <span class="stem-bob-1 pointer-events-none hidden sm:block absolute right-14 bottom-2 font-mono text-sm font-bold text-[#071952]/20 select-none" aria-hidden="true">&#9733;</span>

                    <div class="relative z-10">
                        <div class="badge-shimmer inline-flex items-center space-x-2 bg-white/90 text-[#071952] border border-[#96CBE0]/80 px-4 py-1.5 rounded-full text-xs font-semibold shadow-sm mb-3.5">
                            <span class="w-2 h-2 rounded-full bg-[#1A8CAE] animate-pulse"></span>
                            <span>Portal Resmi Kompetisi &amp; Olimpiade Akademik</span>
                        </div>

                        <!-- Judul Sesuai Ketentuan -->
                        <h2 class="text-3xl sm:text-4xl font-black tracking-tight font-display mb-3 bg-gradient-to-r from-[#071952] via-[#0B3B8C] to-[#1A8CAE] bg-clip-text text-transparent">
                            Daftar Lomba
                        </h2>

                        <!-- Deskripsi Sesuai Ketentuan -->
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl mx-auto" style="text-wrap: balance;">
                            Temukan berbagai kompetisi akademik dan tunjukkan kemampuan terbaikmu melalui berbagai ajang olimpiade.
                        </p>
                    </div>
                </div>

                <!-- FILTER & PENCARIAN BOX INTERAKTIF (SOFT SKY ICE + 3D TILT + GLASS-ICE DROPDOWN) -->
                <div id="filter-section"
                     class="filter-3d-card relative z-20 border border-[#96CBE0]/80 hover:border-[#56B6C6] rounded-2xl p-4 sm:p-6 shadow-md shadow-[#071952]/8 hover:shadow-xl hover:shadow-[#1A8CAE]/20 mb-10"
                     style="background: linear-gradient(135deg, #E8F2FC 0%, #F3F8FD 52%, #E6F5F8 100%);">
                    <!-- Spotlight Glow Layer (terklip rapi di dalam sudut rounded tanpa memotong dropdown) -->
                    <div class="pointer-events-none absolute inset-0 rounded-2xl overflow-hidden z-0">
                        <div id="filter-spotlight" class="filter-spotlight absolute inset-0"></div>
                    </div>

                    <div class="relative z-20 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <!-- Kolom Pencarian Lomba -->
                        <div class="md:col-span-5 relative">
                            <label for="search-input" class="block text-xs font-semibold text-[#071952] mb-1.5">Pencarian Lomba</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#1A8CAE]/75 group-focus-within:text-[#071952] group-focus-within:scale-110 transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <input
                                    type="text"
                                    id="search-input"
                                    placeholder="Cari DMSC, POSI, Del Tech, atau topik..."
                                    class="w-full pl-10 pr-10 py-2.5 bg-white/95 hover:bg-white border border-[#96CBE0]/80 hover:border-[#56B6C6] rounded-xl text-sm placeholder-slate-400 text-[#071952] shadow-2xs focus:outline-none focus:border-[#1A8CAE] focus:bg-white focus:ring-4 focus:ring-[#56B6C6]/25 transition-all duration-200"
                                    onkeyup="applyFilters()"
                                >
                                <button
                                    type="button"
                                    id="clear-search-btn"
                                    onclick="clearSearch()"
                                    class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#071952] cursor-pointer"
                                    title="Bersihkan pencarian"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Filter Kategori Kompetisi (Custom Glass-Ice Dropdown) -->
                        <div class="md:col-span-3 relative filter-dd-wrapper">
                            <label class="block text-xs font-semibold text-[#071952] mb-1.5">Kategori Kompetisi</label>
                            <input type="hidden" id="filter-category" value="all">
                            <button type="button"
                                    id="filter-category-trigger"
                                    onclick="toggleGlassDropdown('filter-category-menu', 'filter-category-chev')"
                                    class="w-full flex items-center justify-between gap-2 py-2.5 px-3.5 bg-white/95 hover:bg-white border border-[#96CBE0]/80 hover:border-[#56B6C6] rounded-xl text-sm font-medium text-[#071952] shadow-2xs hover:-translate-y-0.5 focus:outline-none focus:border-[#1A8CAE] focus:ring-4 focus:ring-[#56B6C6]/25 transition-all duration-200 cursor-pointer"
                                    aria-haspopup="listbox"
                                    aria-expanded="false">
                                <span id="filter-category-label" class="truncate">Semua Kategori</span>
                                <svg id="filter-category-chev" class="dd-chev w-4 h-4 text-[#1A8CAE] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="filter-category-menu"
                                 role="listbox"
                                 class="glass-dd absolute left-0 right-0 mt-2 bg-white/95 backdrop-blur-md rounded-xl shadow-xl shadow-[#071952]/15 border border-[#96CBE0]/80 ring-1 ring-white/80 p-1.5 z-50 space-y-0.5 text-sm">
                                <button type="button"
                                        data-value="all"
                                        data-label="Semua Kategori"
                                        onclick="selectGlassCategory('all', 'Semua Kategori')"
                                        class="cat-dd-opt w-full flex items-center justify-between px-3 py-2 rounded-lg bg-[#EAF4FC] text-[#071952] font-semibold transition cursor-pointer">
                                    <span class="truncate">Semua Kategori</span>
                                    <span class="dd-chk text-[#1A8CAE] font-bold">&#10003;</span>
                                </button>
                                @foreach ($categories ?? [] as $catKey => $catLabel)
                                    <button type="button"
                                            data-value="{{ $catKey }}"
                                            data-label="{{ $catLabel }}"
                                            onclick="selectGlassCategory(@js($catKey), @js($catLabel))"
                                            class="cat-dd-opt w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-[#EAF4FC] text-[#071952] transition cursor-pointer">
                                        <span class="truncate">{{ $catLabel }}</span>
                                        <span class="dd-chk hidden text-[#1A8CAE] font-bold">&#10003;</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Filter Status Pendaftaran (Custom Glass-Ice Dropdown + Titik Status) -->
                        <div class="md:col-span-3 relative filter-dd-wrapper">
                            <label class="block text-xs font-semibold text-[#071952] mb-1.5">Status Pendaftaran</label>
                            <input type="hidden" id="filter-status" value="all">
                            <button type="button"
                                    id="filter-status-trigger"
                                    onclick="toggleGlassDropdown('filter-status-menu', 'filter-status-chev')"
                                    class="w-full flex items-center justify-between gap-2 py-2.5 px-3.5 bg-white/95 hover:bg-white border border-[#96CBE0]/80 hover:border-[#56B6C6] rounded-xl text-sm font-medium text-[#071952] shadow-2xs hover:-translate-y-0.5 focus:outline-none focus:border-[#1A8CAE] focus:ring-4 focus:ring-[#56B6C6]/25 transition-all duration-200 cursor-pointer"
                                    aria-haspopup="listbox"
                                    aria-expanded="false">
                                <span id="filter-status-label" class="inline-flex items-center gap-2 truncate">
                                    <span class="w-2 h-2 rounded-full bg-[#1A8CAE] shrink-0"></span>
                                    <span class="truncate">Semua Status</span>
                                </span>
                                <svg id="filter-status-chev" class="dd-chev w-4 h-4 text-[#1A8CAE] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="filter-status-menu"
                                 role="listbox"
                                 class="glass-dd absolute left-0 right-0 mt-2 bg-white/95 backdrop-blur-md rounded-xl shadow-xl shadow-[#071952]/15 border border-[#96CBE0]/80 ring-1 ring-white/80 p-1.5 z-50 space-y-0.5 text-sm">
                                <button type="button" data-value="all" onclick="selectGlassStatus('all', 'Semua Status', 'bg-[#1A8CAE]')"
                                        class="st-dd-opt w-full flex items-center justify-between px-3 py-2 rounded-lg bg-[#EAF4FC] text-[#071952] font-semibold transition cursor-pointer">
                                    <span class="inline-flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-[#1A8CAE]"></span>Semua Status</span>
                                    <span class="dd-chk text-[#1A8CAE] font-bold">&#10003;</span>
                                </button>
                                <button type="button" data-value="buka" onclick="selectGlassStatus('buka', 'Pendaftaran Dibuka', 'bg-emerald-500')"
                                        class="st-dd-opt w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-emerald-50 text-[#071952] transition cursor-pointer">
                                    <span class="inline-flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Pendaftaran Dibuka</span>
                                    <span class="dd-chk hidden text-emerald-600 font-bold">&#10003;</span>
                                </button>
                                <button type="button" data-value="segera" onclick="selectGlassStatus('segera', 'Segera Dibuka', 'bg-amber-500')"
                                        class="st-dd-opt w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-amber-50 text-[#071952] transition cursor-pointer">
                                    <span class="inline-flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Segera Dibuka</span>
                                    <span class="dd-chk hidden text-amber-600 font-bold">&#10003;</span>
                                </button>
                                <button type="button" data-value="tutup" onclick="selectGlassStatus('tutup', 'Ditutup', 'bg-slate-400')"
                                        class="st-dd-opt w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-slate-100 text-[#071952] transition cursor-pointer">
                                    <span class="inline-flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-slate-400"></span>Ditutup</span>
                                    <span class="dd-chk hidden text-slate-500 font-bold">&#10003;</span>
                                </button>
                            </div>
                        </div>

                        <!-- Reset Button (Gradasi + Sheen + Putar) -->
                        <div class="md:col-span-1">
                            <button
                                type="button"
                                onclick="resetAllFilters()"
                                title="Reset Filter"
                                aria-label="Reset Filter"
                                class="btn-sheen btn-grad-flow w-full py-2.5 text-white font-bold rounded-xl flex items-center justify-center shadow-md shadow-[#1A8CAE]/30 hover:shadow-lg hover:shadow-[#56B6C6]/45 hover:-translate-y-0.5 hover:scale-[1.03] active:scale-95 transition-all duration-300 group cursor-pointer"
                                style="background-image: linear-gradient(90deg, #0B3B8C, #1A8CAE, #56B6C6, #1A8CAE);"
                            >
                                <svg class="w-4 h-4 transition-transform duration-500 group-hover:-rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Informasi Jumlah Lomba Yang Tersedia -->
                    <div class="relative z-10 mt-4 pt-4 border-t border-[#96CBE0]/45 flex flex-wrap items-center justify-between text-xs sm:text-sm text-slate-600">
                        <div class="flex items-center space-x-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span id="competition-count-info" class="font-medium text-slate-700">
                                Menampilkan <strong class="text-[#071952]" id="current-count">{{ ($competitions ?? collect())->count() }}</strong> dari {{ ($competitions ?? collect())->count() }} kompetisi yang tersedia
                            </span>
                        </div>
                        <div class="mt-2 sm:mt-0 text-slate-500/80 text-xs">
                            * Seluruh data perlombaan resmi terverifikasi panitia Del Olympic
                        </div>
                    </div>
                </div>

                <!-- EMPTY STATE NOTIFICATION -->
                <div id="no-results-state" class="hidden bg-[#FAF8F3] border border-[#8ACBD0]/50 rounded-2xl p-12 text-center max-w-lg mx-auto shadow-sm my-8">
                    <div class="w-16 h-16 bg-[#8ACBD0]/30 text-[#071952] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold font-display text-[#071952]">Tidak ada kompetisi yang cocok</h3>
                    <p class="text-sm text-slate-600 mt-2 mb-5">Coba gunakan kata kunci lain atau ubah pengaturan filter kategori dan status pendaftaran.</p>
                    <button onclick="resetAllFilters()" class="text-sm font-bold text-[#071952] bg-[#56B6C6] hover:bg-[#42A2B2] px-4 py-2 rounded-xl transition cursor-pointer">
                        Reset Semua Filter
                    </button>
                </div>

                <!-- GRID KARTU KOMPETISI DINAMIS DARI DATABASE (KARTU PUTIH BERSIH + AKSEN AQUA) -->
                <div id="cards-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @forelse ($competitions ?? [] as $competition)
                        @php
                            $accent = [
                                'overlay' => 'from-[#071952]/90 via-[#071952]/45',
                                'icon' => 'text-[#071952]',
                                'subtitle' => 'text-[#8ACBD0]',
                                'meta_icon' => 'text-[#071952]',
                                'fee_badge' => 'text-[#071952] bg-[#8ACBD0]/30',
                                'detail_btn' => 'hover:border-[#071952] hover:bg-[#EBF6F7] hover:text-[#071952]',
                            ];
                            $statusBadgeBg = match ($competition->status) {
                                'buka' => 'bg-emerald-600/95',
                                'segera' => 'bg-amber-600/95',
                                default => 'bg-slate-600/95',
                            };
                            $searchTokens = strtolower(implode(' ', array_filter([
                                $competition->short_title,
                                $competition->title,
                                $competition->organizer,
                                $competition->category_label,
                                $competition->education_label,
                                implode(' ', $competition->branches ?? []),
                            ])));
                            $themeImg = $competition->theme_image ?: 'images/dmsc-theme.svg';
                        @endphp

                        <article
                            class="competition-card competition-card-3d relative bg-white rounded-2xl border border-[#8ACBD0]/55 shadow-md shadow-[#071952]/5 hover:border-[#56B6C6] hover:shadow-xl hover:shadow-[#1A8CAE]/20 flex flex-col justify-between overflow-hidden group hover:-translate-y-1.5"
                            data-id="{{ $competition->slug }}"
                            data-title="{{ $searchTokens }}"
                            data-category="{{ $competition->category }}"
                            data-status="{{ $competition->status }}"
                        >
                            <!-- Spotlight glow layer yang mengikuti kursor -->
                            <div class="card-spotlight pointer-events-none absolute inset-0 z-20 rounded-2xl"></div>

                            <div>
                                <div class="card-banner-sheen relative h-48 sm:h-52 bg-[#071952] overflow-hidden">
                                    <img
                                        src="{{ asset($themeImg) }}"
                                        alt="{{ $competition->short_title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-t {{ $accent['overlay'] }} to-transparent"></div>

                                    <div class="absolute inset-0 p-5 flex flex-col justify-between z-10">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusBadgeBg }} text-white shadow-xs backdrop-blur-xs">
                                                <span class="w-1.5 h-1.5 rounded-full bg-white mr-1.5 {{ $competition->status === 'buka' ? 'animate-pulse' : '' }}"></span>
                                                {{ $competition->statusLabel() }}
                                            </span>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#8ACBD0]/90 text-[#071952] backdrop-blur-xs truncate max-w-[160px]">
                                                {{ $competition->category_label }}
                                            </span>
                                        </div>

                                        <div class="flex items-center space-x-3">
                                            <div class="w-12 h-12 rounded-xl bg-white/95 backdrop-blur-xs {{ $accent['icon'] }} flex items-center justify-center font-bold text-lg shadow-md font-display shrink-0 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6">
                                                {{ $competition->icon_symbol ?: '★' }}
                                            </div>
                                            <div class="text-white min-w-0">
                                                <div class="text-[11px] uppercase font-semibold tracking-wider {{ $accent['subtitle'] }} truncate">
                                                    {{ $competition->subtitle ?: 'Kompetisi Resmi' }}
                                                </div>
                                                <div class="text-2xl font-extrabold font-display leading-tight drop-shadow-sm truncate">
                                                    {{ $competition->short_title }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-6">
                                    <h3 class="text-lg font-bold font-display text-[#071952] group-hover:text-[#2A7F9E] transition">
                                        {{ $competition->title }}
                                    </h3>
                                    <p class="text-xs font-medium text-slate-500 mt-0.5 mb-3">
                                        {{ $competition->organizer }}
                                    </p>
                                    <p class="text-sm text-slate-600 line-clamp-2 leading-relaxed mb-5">
                                        {{ $competition->description }}
                                    </p>

                                    <div class="space-y-2.5 pt-2 border-t border-[#EBF6F7] text-xs text-slate-600">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-slate-500 shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                Peserta
                                            </span>
                                            <span class="font-semibold text-[#071952] text-right">{{ $competition->education_label }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-slate-500 shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                Batas Pendaftaran
                                            </span>
                                            <span class="font-semibold text-[#071952]">{{ $competition->registration_end?->translatedFormat('d F Y') ?? 'Akan diumumkan' }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-slate-500 shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Biaya Registrasi
                                            </span>
                                            <span class="font-bold {{ $accent['fee_badge'] }} px-2 py-0.5 rounded">{{ $competition->formattedFee() }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-slate-500 shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                                Total Apresiasi
                                            </span>
                                            <span class="font-semibold text-[#071952] text-right">{{ $competition->total_prize_summary ?: 'E-Sertifikat & Piagam Resmi' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="relative z-30 p-6 pt-0 bg-white">
                                <div class="grid grid-cols-2 gap-3 pt-4 border-t border-[#EBF6F7]">
                                    <button
                                        onclick="openDetailModal(@js($competition->slug))"
                                        class="btn-curtain-fill w-full text-center py-2.5 px-3 rounded-xl border border-[#8ACBD0] bg-[#FAF8F3] hover:border-[#071952] text-[#071952] hover:text-white text-xs font-semibold hover:-translate-y-0.5 hover:shadow-md hover:shadow-[#071952]/20 active:scale-95 transition-all duration-300 cursor-pointer"
                                    >
                                        Detail Lomba
                                    </button>
                                    <button
                                        onclick="openRegisterModal(@js($competition->short_title.' - '.$competition->title))"
                                        class="btn-sheen w-full text-center py-2.5 px-3 rounded-xl bg-[#56B6C6] hover:bg-[#1A8CAE] text-[#071952] hover:text-white text-xs font-bold shadow-xs hover:shadow-lg hover:shadow-[#1A8CAE]/35 hover:-translate-y-0.5 hover:scale-[1.03] active:scale-95 transition-all duration-300 cursor-pointer"
                                    >
                                        Daftar Sekarang
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-[#FAF8F3] border border-[#8ACBD0]/50 rounded-2xl p-10 text-center text-sm text-slate-600">
                            Belum ada kompetisi yang dipublikasikan saat ini. Silakan periksa kembali nanti.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SECTION PENGUMUMAN & TIMELINE (SOFT SKY-AQUA + DRAWER GESER SAMPING) -->
        <section id="pengumuman" class="py-16 border-b border-[#96CBE0]/60"
                 style="background: linear-gradient(160deg, #E7F4FA 0%, #D9EFF6 50%, #CCE9F2 100%);">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#071952] bg-white/85 backdrop-blur-xs px-3.5 py-1 rounded-full border border-white shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-[#1A8CAE] animate-pulse"></span>
                        <span>Informasi Resmi</span>
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold font-display text-[#071952] mt-3">Pengumuman &amp; Timeline Penting</h2>
                    <p class="text-sm text-[#071952]/80 font-medium mt-2">Arahkan kursor (atau ketuk di HP) pada tiap pengumuman untuk membuka narasi lengkapnya.</p>
                </div>

                <div class="space-y-4 relative pl-7 sm:pl-9 before:content-[''] before:absolute before:left-2.5 sm:before:left-3.5 before:top-4 before:bottom-4 before:w-0.5 before:bg-gradient-to-b before:from-[#071952] before:via-[#1A8CAE] before:to-[#8ACBD0]">
                    @forelse ($announcements ?? [] as $announcement)
                        @php
                            $badgeClass = match ($announcement->category) {
                                'penting' => 'text-rose-700 bg-rose-50 border border-rose-200/80',
                                'jadwal' => 'text-[#0B4F7A] bg-[#E8F4FC] border border-[#96CBE0]/80',
                                'hasil' => 'text-amber-800 bg-amber-50 border border-amber-200/80',
                                default => 'text-[#116E69] bg-[#E6F6F5] border border-[#8ACBD0]/80',
                            };
                            $nodeColor = match ($announcement->category) {
                                'penting' => 'bg-rose-500',
                                'jadwal' => 'bg-[#1A8CAE]',
                                'hasil' => 'bg-amber-500',
                                default => 'bg-emerald-500',
                            };
                        @endphp
                        <div class="announcement-tl-item relative" onclick="this.classList.toggle('is-open')">
                            <span class="tl-node absolute -left-7 sm:-left-9 top-6 w-3.5 h-3.5 rounded-full {{ $nodeColor }} ring-4 ring-white shadow-xs"></span>

                            <article class="announcement-slide-card bg-white/95 rounded-2xl p-5 sm:p-6 border border-[#96CBE0]/75 hover:border-[#1A8CAE] shadow-md shadow-[#071952]/8 hover:shadow-xl hover:shadow-[#1A8CAE]/20 min-h-[116px] flex items-center cursor-pointer">
                                <!-- Sisi Depan: Judul, Badge & Tanggal -->
                                <div class="announcement-slide-front w-full flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                            <span class="text-xs font-semibold {{ $badgeClass }} inline-block px-2.5 py-0.5 rounded-full">
                                                {{ $announcement->categoryLabel() }}
                                            </span>
                                            @if ($announcement->competition)
                                                <span class="text-xs font-semibold text-[#1A8CAE]">
                                                    {{ $announcement->competition->short_title }}
                                                </span>
                                            @endif
                                        </div>
                                        <h4 class="text-base font-bold font-display text-[#071952] leading-snug">
                                            {{ $announcement->title }}
                                        </h4>
                                    </div>

                                    <div class="flex items-center gap-2.5 shrink-0">
                                        @if ($announcement->published_at)
                                            <span class="text-xs font-medium text-slate-500 bg-[#EEF6FB] border border-[#96CBE0]/45 px-3 py-1 rounded-lg">
                                                {{ $announcement->published_at->translatedFormat('d M Y') }}
                                            </span>
                                        @endif
                                        <span class="hidden sm:inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#E8F4FC] text-[#1A8CAE]">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </span>
                                    </div>
                                </div>

                                <!-- Sisi Geser Samping (Drawer Cerah Soft Sky-Aqua, Bukan Biru Tua) -->
                                <div class="announcement-slide-overlay rounded-2xl px-5 sm:px-6 py-4 border-l-4 border-l-[#1A8CAE] flex flex-col justify-center"
                                     style="background: linear-gradient(120deg, #E3F3FB 0%, #F2FAFD 55%, #DCF3F6 100%);">
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold uppercase tracking-wider text-[#1A8CAE]">
                                                {{ $announcement->categoryLabel() }}
                                            </span>
                                            @if ($announcement->competition)
                                                <span class="text-xs font-semibold text-[#071952]/70">&bull; {{ $announcement->competition->short_title }}</span>
                                            @endif
                                        </div>
                                        @if ($announcement->published_at)
                                            <span class="text-xs font-medium text-[#071952]/60">
                                                {{ $announcement->published_at->translatedFormat('d M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#071952] font-medium leading-relaxed">
                                        {{ $announcement->body }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="announcement-tl-item relative">
                            <span class="tl-node absolute -left-7 sm:-left-9 top-6 w-3.5 h-3.5 rounded-full bg-[#1A8CAE] ring-4 ring-white shadow-xs"></span>
                            <div class="bg-white/95 rounded-2xl p-6 border border-[#96CBE0]/75 shadow-md shadow-[#071952]/8">
                                <div class="text-xs font-semibold text-[#071952] bg-[#E8F4FC] inline-block px-2.5 py-0.5 rounded-full mb-2">Informasi Umum</div>
                                <h4 class="font-bold text-[#071952] mb-1.5">Pendaftaran &amp; Verifikasi Berkas</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Lengkapi biodata peserta, unggah berkas persyaratan, dan pantau status verifikasi melalui dashboard akun.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER RESMI DEL OLYMPIC (KONSTELASI STEM INTERAKTIF + BRAND LOCKUP) -->
    <footer id="del-footer"
            class="relative overflow-hidden text-white/80 text-sm pt-12 pb-8 border-t border-[#56B6C6]/25"
            style="background: radial-gradient(circle at 12% 20%, rgba(26, 140, 174, 0.22) 0%, transparent 45%), radial-gradient(circle at 88% 82%, rgba(86, 182, 198, 0.18) 0%, transparent 45%), #071952;">
        <!-- Canvas Konstelasi STEM Interaktif -->
        <canvas id="footer-stem-canvas" class="pointer-events-none absolute inset-0 w-full h-full z-0" aria-hidden="true"></canvas>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 pb-8 border-b border-white/15">
                <div class="md:col-span-2">
                    <!-- Brand Lockup Logo Lebih Elegan -->
                    <a href="#" class="inline-flex items-center gap-3.5 mb-4 group">
                        <div class="bg-white/95 p-2 rounded-2xl shadow-lg shadow-[#56B6C6]/25 ring-2 ring-[#56B6C6]/40 group-hover:ring-[#8ACBD0] group-hover:-translate-y-0.5 transition-all duration-300">
                            <img src="{{ asset('images/logo.png') }}" alt="Del Olympic" class="h-9 w-auto object-contain">
                        </div>
                        <div>
                            <div class="text-lg font-extrabold font-display tracking-tight text-white flex items-center gap-2">
                                <span>Del Olympic</span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#56B6C6]/20 text-[#8ACBD0] border border-[#56B6C6]/35">2026</span>
                            </div>
                            <div class="text-xs text-[#8ACBD0]/90 font-medium">Institut Teknologi Del</div>
                        </div>
                    </a>
                    <p class="text-xs text-[#EFE3CA]/85 leading-relaxed max-w-sm">
                        Platform resmi informasi dan pendaftaran kompetisi olimpiade akademik Institut Teknologi Del. Mendorong generasi berkarakter MarTuhan, Marroha, Marbisuk berprestasi di tingkat nasional dan global.
                    </p>
                    <p class="text-xs text-white/60 mt-4">
                        Jl. Sisingamangaraja, Sitoluama, Laguboti, Kabupaten Toba, Sumatera Utara 22381
                    </p>
                </div>

                <div>
                    <h5 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Daftar Kompetisi</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="javascript:void(0)" onclick="quickSelectCategory('sains')" class="hover:text-[#EFE3CA] transition">DMSC (Matematika & Sains)</a></li>
                        <li><a href="javascript:void(0)" onclick="quickSelectCategory('olimpiade')" class="hover:text-[#EFE3CA] transition">POSI x Del Collaboration</a></li>
                        <li><a href="javascript:void(0)" onclick="quickSelectCategory('teknologi')" class="hover:text-[#EFE3CA] transition">Del Tech (Teknologi & IT)</a></li>
                        <li><a href="#pengumuman" class="hover:text-[#EFE3CA] transition">Pengumuman & Timeline</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Kontak & Bantuan</h5>
                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-[#56B6C6] mr-2 flex-shrink-0"></span>
                            <a href="mailto:olympic@del.ac.id" class="hover:text-[#EFE3CA] transition">Email: olympic@del.ac.id</a>
                        </li>
                        <li class="flex items-start">
                            <span class="w-2 h-2 rounded-full bg-[#56B6C6] mr-2 mt-1.5 flex-shrink-0"></span>
                            <div class="space-y-1">
                                <span class="block">WhatsApp:</span>
                                <a href="https://wa.me/6287860463635" target="_blank" rel="noopener noreferrer" class="block text-[#EFE3CA] hover:text-[#8ACBD0] transition">Yesika Saragih (+62 878-6046-3635)</a>
                                <a href="https://wa.me/6281361507704" target="_blank" rel="noopener noreferrer" class="block text-[#EFE3CA] hover:text-[#8ACBD0] transition">Kelvin Marpaung (+62 813-6150-7704)</a>
                                <a href="https://wa.me/6282164537166" target="_blank" rel="noopener noreferrer" class="block text-[#EFE3CA] hover:text-[#8ACBD0] transition">Kezia Pasaribu (+62 821-6453-7166)</a>
                                <a href="https://wa.me/6281396305139" target="_blank" rel="noopener noreferrer" class="block text-[#EFE3CA] hover:text-[#8ACBD0] transition">Jaya Simbolon (+62 813-9630-5139)</a>
                            </div>
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-[#56B6C6] mr-2 flex-shrink-0"></span>
                            <span>Instagram: @delolympic.official</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-white/60">
                <p>&copy; 2026 Del Olympic - Institut Teknologi Del. Seluruh hak cipta dilindungi.</p>
                <div class="flex space-x-4 mt-3 sm:mt-0">
                    <a href="#" class="hover:text-[#EFE3CA]">Kebijakan Privasi</a>
                    <span>&bull;</span>
                    <a href="#" class="hover:text-[#EFE3CA]">Syarat & Ketentuan</a>
                    <span>&bull;</span>
                    <a href="#" class="hover:text-[#EFE3CA]">Buku Panduan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- MODAL DETAIL LOMBA INTERAKTIF -->
    <div id="detail-modal" class="fixed inset-0 z-50 hidden bg-[#071952]/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-[#8ACBD0]/60 relative animate-in fade-in zoom-in-95 duration-200">
            <button onclick="closeDetailModal()" class="absolute top-5 right-5 text-[#071952] hover:bg-[#8ACBD0]/40 bg-[#FAF6EE] rounded-full p-1.5 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div id="modal-content">
                <!-- Injected via JavaScript -->
            </div>
        </div>
    </div>

    <!-- MODAL PILIHAN AKSES PENDAFTARAN LOMBA -->
    <div id="register-modal" class="fixed inset-0 z-50 hidden bg-[#071952]/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-[#8ACBD0]/60 relative animate-in fade-in zoom-in-95 duration-200">
            <button onclick="closeRegisterModal()" class="absolute top-5 right-5 text-[#071952] hover:bg-[#8ACBD0]/40 bg-[#FAF6EE] rounded-full p-1.5 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="w-14 h-14 rounded-2xl bg-[#EBF6F7] text-[#071952] flex items-center justify-center mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>

            <h3 class="text-xl font-bold font-display text-[#071952]">
                Pendaftaran Kompetisi
            </h3>
            <p id="register-target-competition" class="text-xs font-semibold text-[#2A7F9E] mt-1 mb-3">
                Pilihan Kompetisi
            </p>

            @auth
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                    Anda sedang masuk sebagai <strong class="text-[#071952]">{{ Auth::user()->name }}</strong> ({{ ucfirst(Auth::user()->role) }}). Anda dapat langsung melanjutkan pendaftaran melalui dashboard Anda.
                </p>

                <div class="space-y-3">
                    <a href="{{ $dashboardUrl }}" class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-2xl bg-[#56B6C6] hover:bg-[#42A2B2] text-[#071952] font-bold text-sm shadow-sm transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#071952]/10 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#071952]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold">Lanjutkan di Dashboard</div>
                                <div class="text-[11px] text-[#071952]/80 font-medium">Pilih & ikuti lomba melalui dashboard Anda</div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-[#071952] group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @else
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6">
                    Untuk mendaftar dan mengikuti kompetisi ini, silakan daftarkan akun baru atau masuk ke akun Anda terlebih dahulu.
                </p>

                <div class="space-y-3">
                    <!-- Pilihan 1: Daftar Akun Baru -->
                    <a href="{{ route('register', ['role' => 'peserta']) }}" class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-2xl bg-[#56B6C6] hover:bg-[#42A2B2] text-[#071952] font-bold text-sm shadow-sm transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#071952]/10 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#071952]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold">Daftar Akun Baru</div>
                                <div class="text-[11px] text-[#071952]/80 font-medium">Buat akun untuk mendaftar lomba</div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-[#071952] group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <!-- Pilihan 2: Masuk ke Akun -->
                    <a href="{{ route('login') }}" class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-2xl bg-[#071952] hover:bg-[#05113A] text-white font-semibold text-sm shadow-sm transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#8ACBD0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold">Masuk ke Akun</div>
                                <div class="text-[11px] text-[#EFE3CA]/85 font-normal">Sudah memiliki akun terdaftar</div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-[#8ACBD0] group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC UNTUK SEARCH, FILTER & MODAL -->
    <script>
        const competitionData = @json($competitionModalData ?? []);

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        // Real-time filter and search function
        function applyFilters() {
            const searchQuery = document.getElementById('search-input').value.toLowerCase().trim();
            const selectedCategory = document.getElementById('filter-category').value;
            const selectedStatus = document.getElementById('filter-status').value;
            const clearBtn = document.getElementById('clear-search-btn');

            if (searchQuery.length > 0) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }

            const cards = document.querySelectorAll('.competition-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const titleText = card.getAttribute('data-title') || '';
                const category = card.getAttribute('data-category') || '';
                const status = card.getAttribute('data-status') || '';

                const matchesSearch = searchQuery === '' || titleText.includes(searchQuery);
                const matchesCategory = selectedCategory === 'all' || category === selectedCategory;
                const matchesStatus = selectedStatus === 'all' || status === selectedStatus;

                if (matchesSearch && matchesCategory && matchesStatus) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            // Update visible counter
            const currentCountEl = document.getElementById('current-count');
            if (currentCountEl) {
                currentCountEl.textContent = visibleCount;
            }

            // Show or hide empty state
            const noResultsState = document.getElementById('no-results-state');
            const cardsContainer = document.getElementById('cards-container');

            if (visibleCount === 0) {
                noResultsState.classList.remove('hidden');
                cardsContainer.classList.add('hidden');
            } else {
                noResultsState.classList.add('hidden');
                cardsContainer.classList.remove('hidden');
            }
        }

        function clearSearch() {
            document.getElementById('search-input').value = '';
            applyFilters();
            document.getElementById('search-input').focus();
        }

        let glassDropdownOpen = false;

        function closeGlassDropdowns() {
            glassDropdownOpen = false;
            document.querySelectorAll('.glass-dd').forEach(menu => menu.classList.remove('open'));
            document.querySelectorAll('.dd-chev').forEach(chev => chev.classList.remove('open'));
            document.querySelectorAll('#filter-category-trigger, #filter-status-trigger').forEach(btn => {
                btn.setAttribute('aria-expanded', 'false');
            });
        }

        function toggleGlassDropdown(menuId, chevId) {
            const menu = document.getElementById(menuId);
            const chev = document.getElementById(chevId);
            if (!menu || !chev) return;
            const isOpen = menu.classList.contains('open');
            closeGlassDropdowns();
            if (!isOpen) {
                glassDropdownOpen = true;
                menu.classList.add('open');
                chev.classList.add('open');
                const triggerId = menuId.replace('-menu', '-trigger');
                const trigger = document.getElementById(triggerId);
                if (trigger) trigger.setAttribute('aria-expanded', 'true');
                const filterBox = document.getElementById('filter-section');
                if (filterBox) filterBox.style.transform = 'translateY(-3px)';
            }
        }

        function selectGlassCategory(value, label, shouldFilter = true) {
            const input = document.getElementById('filter-category');
            const labelEl = document.getElementById('filter-category-label');
            if (input) input.value = value;
            if (labelEl) labelEl.textContent = label;

            document.querySelectorAll('.cat-dd-opt').forEach(opt => {
                const isSelected = opt.getAttribute('data-value') === value;
                opt.classList.toggle('bg-[#EAF4FC]', isSelected);
                opt.classList.toggle('font-semibold', isSelected);
                const chk = opt.querySelector('.dd-chk');
                if (chk) chk.classList.toggle('hidden', !isSelected);
            });

            closeGlassDropdowns();
            if (shouldFilter) applyFilters();
        }

        function selectGlassStatus(value, label, dotClass, shouldFilter = true) {
            const input = document.getElementById('filter-status');
            const labelEl = document.getElementById('filter-status-label');
            if (input) input.value = value;
            if (labelEl) {
                labelEl.innerHTML = `<span class="w-2 h-2 rounded-full ${dotClass} shrink-0"></span><span class="truncate">${escapeHtml(label)}</span>`;
            }

            document.querySelectorAll('.st-dd-opt').forEach(opt => {
                const isSelected = opt.getAttribute('data-value') === value;
                opt.classList.toggle('bg-[#EAF4FC]', isSelected);
                opt.classList.toggle('font-semibold', isSelected);
                const chk = opt.querySelector('.dd-chk');
                if (chk) chk.classList.toggle('hidden', !isSelected);
            });

            closeGlassDropdowns();
            if (shouldFilter) applyFilters();
        }

        function resetAllFilters() {
            document.getElementById('search-input').value = '';
            selectGlassCategory('all', 'Semua Kategori', false);
            selectGlassStatus('all', 'Semua Status', 'bg-[#1A8CAE]', false);
            applyFilters();
        }

        function quickSelectCategory(cat) {
            const matchedOpt = Array.from(document.querySelectorAll('.cat-dd-opt'))
                .find(opt => opt.getAttribute('data-value') === cat);
            const label = matchedOpt ? (matchedOpt.getAttribute('data-label') || 'Semua Kategori') : 'Semua Kategori';
            selectGlassCategory(cat, label, true);
            const filterSec = document.getElementById('daftar-lomba');
            if (filterSec) {
                filterSec.scrollIntoView({ behavior: 'smooth' });
            }
        }

        let activeDetailKey = null;

        // Modal Detail Logic
        function openDetailModal(compKey) {
            const data = competitionData[compKey];
            if (!data) return;
            activeDetailKey = compKey;

            const modalContent = document.getElementById('modal-content');
            modalContent.innerHTML = `
                <div class="inline-block bg-[#8ACBD0]/35 text-[#071952] text-[11px] font-bold px-2.5 py-0.5 rounded-full mb-2">
                    ${escapeHtml(data.category)}
                </div>
                <h3 class="text-xl font-bold font-display text-[#071952] leading-snug mb-1">
                    ${escapeHtml(data.title)}
                </h3>
                <p class="text-xs text-slate-500 mb-4">${escapeHtml(data.organizer)}</p>
                
                <p class="text-xs text-slate-700 leading-relaxed mb-4 bg-[#FAF6EE] p-3 rounded-xl border border-[#8ACBD0]/40">
                    ${escapeHtml(data.description)}
                </p>

                <div class="space-y-2 text-xs border-y border-[#EBF6F7] py-3 mb-4">
                    <div class="flex justify-between gap-2"><span class="text-slate-500">Peserta:</span> <strong class="text-[#071952] text-right">${escapeHtml(data.target)}</strong></div>
                    <div class="flex justify-between gap-2"><span class="text-slate-500">Masa Pendaftaran:</span> <strong class="text-[#071952] text-right">${escapeHtml(data.registrationPeriod)}</strong></div>
                    <div class="flex justify-between gap-2"><span class="text-slate-500">Tanggal Pelaksanaan:</span> <strong class="text-[#071952] text-right">${escapeHtml(data.eventDate)}</strong></div>
                    <div class="flex justify-between gap-2"><span class="text-slate-500">Biaya Pendaftaran:</span> <strong class="text-emerald-700 text-right">${escapeHtml(data.fee)}</strong></div>
                </div>

                <div class="mb-4">
                    <h5 class="text-xs font-bold text-[#071952] mb-1.5">Penghargaan & Hadiah:</h5>
                    <ul class="text-xs text-slate-600 list-disc list-inside space-y-1">
                        ${(data.prizes || []).map(p => `<li>${escapeHtml(p)}</li>`).join('')}
                    </ul>
                </div>

                <div class="mb-5">
                    <h5 class="text-xs font-bold text-[#071952] mb-1">Silabus Materi:</h5>
                    <p class="text-xs text-slate-600">${escapeHtml(data.syllabus)}</p>
                </div>

                <div class="flex space-x-3 pt-2">
                    <button onclick="closeDetailModal()" class="w-1/2 py-2.5 border border-[#8ACBD0] bg-[#FAF8F3] rounded-xl text-xs font-semibold text-[#071952] hover:bg-[#EBF6F7] transition cursor-pointer">
                        Tutup
                    </button>
                    <button onclick="closeDetailModal(); openRegisterModal(competitionData[activeDetailKey]?.title || 'Kompetisi Del Olympic')" class="w-1/2 py-2.5 bg-[#56B6C6] hover:bg-[#42A2B2] text-[#071952] rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                        Daftar Lomba Ini
                    </button>
                </div>
            `;

            document.getElementById('detail-modal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detail-modal').classList.add('hidden');
        }

        // Modal Register Logic
        function openRegisterModal(competitionName) {
            document.getElementById('register-target-competition').textContent = "Pilihan: " + competitionName;
            document.getElementById('register-modal').classList.remove('hidden');
        }

        function closeRegisterModal() {
            document.getElementById('register-modal').classList.add('hidden');
        }

        function submitDummyRegistration() {
            alert("Terima kasih! Data pendaftaran awal berhasil dicatat. Petunjuk pembayaran dan kelengkapan dokumen telah dikirimkan ke nomor kontak yang Anda isi.");
            closeRegisterModal();
        }

        function openLoginNotice(e) {
            e.preventDefault();
            alert("Fitur Masuk / Login akan segera dibuka pada tahap rilis pendaftaran gelombang pertama!");
        }

        function toggleWelcomeMobileMenu(forceState) {
            const menu = document.getElementById('welcome-mobile-menu');
            if (!menu) return;
            if (typeof forceState === 'boolean') {
                menu.classList.toggle('hidden', !forceState);
            } else {
                menu.classList.toggle('hidden');
            }
        }

        // Close modal when clicking outside modal box
        window.onclick = function(event) {
            const detailModal = document.getElementById('detail-modal');
            const registerModal = document.getElementById('register-modal');
            if (event.target === detailModal) {
                closeDetailModal();
            }
            if (event.target === registerModal) {
                closeRegisterModal();
            }
        };

        // Efek 3D Tilt & Spotlight mengikuti kursor untuk Kartu Daftar Lomba (Gaya B)
        (function initCompetitionCard3D() {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const supportsHover = window.matchMedia('(hover: hover)').matches;
            if (prefersReducedMotion || !supportsHover) return;

            document.querySelectorAll('.competition-card-3d').forEach(function (card) {
                const spotlight = card.querySelector('.card-spotlight');

                card.addEventListener('mousemove', function (e) {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const cx = rect.width / 2;
                    const cy = rect.height / 2;
                    const rx = ((y - cy) / cy) * -4.5;
                    const ry = ((x - cx) / cx) * 4.5;

                    card.style.transform = `perspective(900px) translateY(-6px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
                    if (spotlight) {
                        spotlight.style.background = `radial-gradient(260px circle at ${x}px ${y}px, rgba(86, 182, 198, 0.16), transparent 70%)`;
                    }
                });

                card.addEventListener('mouseleave', function () {
                    card.style.transform = '';
                    if (spotlight) {
                        spotlight.style.background = 'none';
                    }
                });
            });
        })();
        // Sliding Pill Indicator untuk Floating Split Islands Navbar (Opsi 3)
        (function initIslandNavbar() {
            const nav = document.getElementById('island-nav');
            const pill = document.getElementById('island-nav-pill');
            if (!nav || !pill) return;

            const links = Array.from(nav.querySelectorAll('.island-nav-link'));
            if (!links.length) return;

            let activeLink = links[0];

            function movePill(target) {
                if (!target || target.offsetWidth === 0) return;
                pill.style.width = `${target.offsetWidth}px`;
                pill.style.transform = `translateX(${target.offsetLeft}px)`;

                links.forEach(function (link) {
                    const isCurrent = link === target;
                    link.classList.toggle('text-white', isCurrent);
                    link.classList.toggle('font-semibold', isCurrent);
                    link.classList.toggle('text-[#071952]/80', !isCurrent);
                    link.classList.toggle('font-medium', !isCurrent);
                });
            }

            links.forEach(function (link) {
                link.addEventListener('mouseenter', function () {
                    movePill(link);
                });
                link.addEventListener('click', function () {
                    activeLink = link;
                    movePill(activeLink);
                });
            });

            nav.addEventListener('mouseleave', function () {
                movePill(activeLink);
            });

            window.addEventListener('resize', function () {
                movePill(activeLink);
            });

            // Inisialisasi posisi awal setelah font/layout siap
            requestAnimationFrame(function () {
                movePill(activeLink);
            });
            window.addEventListener('load', function () {
                movePill(activeLink);
            });
        })();

        // Efek 3D Tilt & Spotlight + Tutup Dropdown Glass-Ice untuk Kotak Filter
        (function initFilterSection3D() {
            document.addEventListener('click', function (e) {
                if (!e.target.closest('.filter-dd-wrapper')) {
                    closeGlassDropdowns();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeGlassDropdowns();
                }
            });

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const supportsHover = window.matchMedia('(hover: hover)').matches;
            const box = document.getElementById('filter-section');
            const spot = document.getElementById('filter-spotlight');
            if (!box || prefersReducedMotion || !supportsHover) return;

            box.addEventListener('mousemove', function (e) {
                if (glassDropdownOpen || (document.activeElement && document.activeElement.id === 'search-input')) {
                    box.style.transform = 'translateY(-3px)';
                    return;
                }
                const rect = box.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const cx = rect.width / 2;
                const cy = rect.height / 2;
                const rx = ((y - cy) / cy) * -2.2;
                const ry = ((x - cx) / cx) * 2.2;

                box.style.transform = `perspective(1100px) translateY(-4px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
                if (spot) {
                    spot.style.background = `radial-gradient(340px circle at ${x}px ${y}px, rgba(255, 255, 255, 0.55), transparent 70%)`;
                }
            });

            box.addEventListener('mouseleave', function () {
                if (!glassDropdownOpen) {
                    box.style.transform = '';
                }
                if (spot) {
                    spot.style.background = 'none';
                }
            });
        })();

        // Konstelasi Simbol STEM Interaktif di Footer (Gaya 2)
        (function initFooterStemConstellation() {
            const footer = document.getElementById('del-footer');
            const canvas = document.getElementById('footer-stem-canvas');
            if (!footer || !canvas) return;

            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const symbols = ['∑', 'π', '</>', '{ }', '01', '∞', 'Δ', 'E=mc²', 'λ', '∫', 'f(x)', '√x', 'H₂O', '0xFF'];
            let particles = [];
            let width = 0;
            let height = 0;
            let mouse = { x: -999, y: -999 };
            let isVisible = false;
            let rafId = null;

            function setupCanvas() {
                const rect = footer.getBoundingClientRect();
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = rect.width;
                height = rect.height;
                canvas.width = Math.max(1, Math.floor(width * dpr));
                canvas.height = Math.max(1, Math.floor(height * dpr));
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const count = width < 640 ? 14 : 24;
                particles = Array.from({ length: count }, function (_, i) {
                    return {
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.5) * 0.42,
                        vy: (Math.random() - 0.5) * 0.42,
                        sym: symbols[i % symbols.length],
                        size: 11 + Math.floor(Math.random() * 6),
                        alpha: 0.14 + Math.random() * 0.14
                    };
                });
            }

            function drawFrame(moveParticles) {
                ctx.clearRect(0, 0, width, height);

                for (let i = 0; i < particles.length; i++) {
                    const p = particles[i];
                    if (moveParticles) {
                        p.x += p.vx;
                        p.y += p.vy;
                        if (p.x < 12 || p.x > width - 24) p.vx *= -1;
                        if (p.y < 18 || p.y > height - 12) p.vy *= -1;
                    }

                    const distM = Math.hypot(p.x - mouse.x, p.y - mouse.y);
                    if (distM < 130) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(138, 203, 208, ${((1 - distM / 130) * 0.34).toFixed(3)})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }

                    for (let j = i + 1; j < particles.length; j++) {
                        const q = particles[j];
                        const d = Math.hypot(p.x - q.x, p.y - q.y);
                        if (d < 115) {
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(86, 182, 198, ${((1 - d / 115) * 0.14).toFixed(3)})`;
                            ctx.lineWidth = 0.8;
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(q.x, q.y);
                            ctx.stroke();
                        }
                    }

                    ctx.font = `600 ${p.size}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace`;
                    ctx.fillStyle = distM < 130
                        ? 'rgba(138, 203, 208, 0.58)'
                        : `rgba(138, 203, 208, ${p.alpha.toFixed(2)})`;
                    ctx.fillText(p.sym, p.x, p.y);
                }
            }

            function loop() {
                if (!isVisible) return;
                drawFrame(true);
                rafId = requestAnimationFrame(loop);
            }

            footer.addEventListener('mousemove', function (e) {
                const r = footer.getBoundingClientRect();
                mouse.x = e.clientX - r.left;
                mouse.y = e.clientY - r.top;
            });

            footer.addEventListener('mouseleave', function () {
                mouse.x = -999;
                mouse.y = -999;
            });

            window.addEventListener('resize', function () {
                setupCanvas();
                if (prefersReducedMotion) drawFrame(false);
            });

            setupCanvas();

            if (prefersReducedMotion) {
                drawFrame(false);
                return;
            }

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        isVisible = entry.isIntersecting;
                        if (isVisible) {
                            cancelAnimationFrame(rafId);
                            loop();
                        } else {
                            cancelAnimationFrame(rafId);
                        }
                    });
                }, { threshold: 0.05 });
                observer.observe(footer);
            } else {
                isVisible = true;
                loop();
            }
        })();

        // Tagline Hero Dinamis (Berganti Kalimat Halus)
        (function initHeroDynamicTagline() {
            const el = document.getElementById('hero-dynamic-tagline');
            if (!el) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                el.textContent = 'SHOW YOUR SKILLS. OWN YOUR MOMENT.';
                return;
            }

            const phrases = [
                'SHOW YOUR SKILLS.',
                'OWN YOUR MOMENT.',
                'BUILD THE FUTURE.'
            ];
            let idx = 0;

            setInterval(function () {
                idx = (idx + 1) % phrases.length;
                el.classList.remove('hero-tagline-pop');
                void el.offsetWidth;
                el.textContent = phrases[idx];
                el.classList.add('hero-tagline-pop');
            }, 2800);
        })();
    </script>
</body>
</html>
