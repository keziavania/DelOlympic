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
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        del: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc7fb',
                            400: '#38a8f8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            primary: '#1660eb',
                            dark: '#0b1c3d'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3EAD9;
            color: #1B4532;
        }
        h1, h2, h3, h4, .font-display {
            font-family: 'Poppins', sans-serif;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #EFE5D6;
        }
        ::-webkit-scrollbar-thumb {
            background: #B8A68E;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #1B4532;
        }
    </style>
</head>
<body class="bg-[#F3EAD9] text-[#1B4532] antialiased min-h-screen flex flex-col justify-between selection:bg-[#1B4532] selection:text-[#FBF7F0]">

    <!-- HERO SECTION WITH CREMA CLÁSICA PLAZA DEL BRUSH-STROKE SPLIT (FULL VIEWPORT HEIGHT) -->
    <section class="relative min-h-screen flex flex-col justify-between overflow-hidden bg-[#EFE4D2] bg-cover bg-center bg-no-repeat"
             style="background-image: url('{{ asset('images/hero-plaza-split-crema.jpg') }}');">
        <!-- Overlay krem hangat khusus layar HP agar teks tetap kontras di layar sempit -->
        <div class="md:hidden absolute inset-0 bg-[#F3EAD9]/88 pointer-events-none z-10"></div>

        <!-- FLOATING TOP NAVBAR BERBENTUK KAPSUL / PILL -->
        <div class="relative z-30 w-full px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6">
            <header class="max-w-6xl mx-auto bg-[#FBF7F0]/95 backdrop-blur-md rounded-full shadow-lg shadow-black/10 border border-[#E2D5C1] px-5 sm:px-8 py-2.5 sm:py-3 transition">
                <div class="flex items-center justify-between">
                    <!-- LOGO RESMI -->
                    <a href="#" class="flex items-center group">
                        <img 
                            src="{{ asset('images/logo.png') }}" 
                            alt="Logo Del Olympic" 
                            class="h-9 sm:h-11 w-auto object-contain transition-transform group-hover:scale-105"
                        >
                    </a>

                    <!-- MENU NAVIGASI -->
                    <nav class="hidden md:flex items-center space-x-2 lg:space-x-4 text-sm">
                        <a href="#" class="bg-[#EFE4D2] text-[#1B4532] font-semibold px-5 py-1.5 rounded-full transition shadow-2xs">
                            Beranda
                        </a>
                        <a href="#daftar-lomba" class="text-[#354E42] hover:text-[#1B4532] font-medium px-4 py-1.5 rounded-full hover:bg-[#F3EAD9]/70 transition">
                            Kompetisi
                        </a>
                        <a href="#pengumuman" class="text-[#354E42] hover:text-[#1B4532] font-medium px-4 py-1.5 rounded-full hover:bg-[#F3EAD9]/70 transition">
                            Pengumuman
                        </a>
                    </nav>

                    <!-- TOMBOL AKSI: DAFTAR & MASUK ATAU DASHBOARD & LOGOUT -->
                    @auth
                        @php
                            $dashboardUrl = match (Auth::user()->role) {
                                'admin'         => route('admin.dashboard'),
                                'penyelenggara' => route('penyelenggara.dashboard'),
                                'peserta'       => route('peserta.dashboard'),
                                default         => route('home'),
                            };
                        @endphp
                        <div class="flex items-center space-x-2 sm:space-x-3">
                            <!-- Tombol Masuk ke Dashboard -->
                            <a href="{{ $dashboardUrl }}" class="inline-flex items-center justify-center bg-[#1B4532] hover:bg-[#133324] text-[#FBF7F0] font-medium text-xs sm:text-sm px-4 sm:px-5 py-2 sm:py-2.5 rounded-full shadow-md shadow-[#1B4532]/20 transition-all duration-150 space-x-2 group">
                                <span class="w-6 h-6 rounded-full bg-white/20 text-[#FBF7F0] flex items-center justify-center text-xs font-bold uppercase">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span>Ke Dashboard</span>
                                <svg class="w-4 h-4 text-[#EFE4D2] group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>

                            <!-- Tombol Keluar (Logout) -->
                            <form method="POST" action="{{ route('logout') }}" class="inline-block m-0">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center bg-[#F3EAD9] hover:bg-red-50 text-[#1B4532] hover:text-red-700 font-medium text-xs sm:text-sm px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-full border border-[#DFD1BC] hover:border-red-200 transition-all duration-150 space-x-1.5 group cursor-pointer" title="Keluar dari akun">
                                    <svg class="w-4 h-4 text-[#354E42] group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center space-x-2 sm:space-x-3">
                            <!-- Tombol Daftar Akun -->
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center bg-[#1B4532] hover:bg-[#133324] text-[#FBF7F0] font-medium text-xs sm:text-sm px-4 sm:px-5 py-2 sm:py-2.5 rounded-full shadow-md shadow-[#1B4532]/20 transition-all duration-150 space-x-1.5 group">
                                <!-- Icon User Plus / Register -->
                                <svg class="w-4 h-4 text-[#EFE4D2] group-hover:scale-105 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                <span>Daftar</span>
                            </a>

                            <!-- Tombol Masuk / Login -->
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center bg-[#10291D] hover:bg-[#0B1E15] text-[#FBF7F0] font-medium text-xs sm:text-sm px-4 sm:px-5 py-2 sm:py-2.5 rounded-full shadow-md shadow-black/20 transition-all duration-150 space-x-1.5 group">
                                <!-- Icon Log In -->
                                <svg class="w-4 h-4 text-[#D5E2DB] group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                <span>Masuk</span>
                            </a>
                        </div>
                    @endauth

                    <!-- TOMBOL MENU MOBILE -->
                    <button type="button"
                            id="mobile-menu-toggle"
                            onclick="toggleWelcomeMobileMenu()"
                            class="md:hidden ml-2 p-2 rounded-full text-[#1B4532] hover:bg-[#EFE4D2] transition cursor-pointer"
                            aria-label="Buka menu navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- DROPDOWN NAVIGASI MOBILE -->
            <div id="welcome-mobile-menu" class="hidden md:hidden max-w-6xl mx-auto mt-2 bg-[#FBF7F0]/95 backdrop-blur-md rounded-2xl shadow-lg border border-[#E2D5C1] p-3 space-y-1 text-sm">
                <a href="#" onclick="toggleWelcomeMobileMenu(false)" class="block px-4 py-2 rounded-xl bg-[#EFE4D2] text-[#1B4532] font-semibold">Beranda</a>
                <a href="#daftar-lomba" onclick="toggleWelcomeMobileMenu(false)" class="block px-4 py-2 rounded-xl text-[#354E42] hover:bg-[#F3EAD9] font-medium">Kompetisi</a>
                <a href="#pengumuman" onclick="toggleWelcomeMobileMenu(false)" class="block px-4 py-2 rounded-xl text-[#354E42] hover:bg-[#F3EAD9] font-medium">Pengumuman</a>
            </div>
        </div>

        <!-- HERO CONTENT: RATA KIRI DI DALAM SAPUAN CREMA CLÁSICA + PANAH KIRI & KANAN -->
        <div class="relative z-20 w-full my-auto py-12 sm:py-16">
            <!-- Panah Kiri (Terlihat jelas di atas Crema Clásica) -->
            <button type="button"
                    onclick="switchHeroSlide(-1)"
                    class="hidden sm:flex absolute left-3 lg:left-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full border border-[#1B4532]/30 bg-[#FBF7F0]/80 hover:bg-[#1B4532] text-[#1B4532] hover:text-[#FBF7F0] items-center justify-center backdrop-blur-xs transition cursor-pointer z-30"
                    aria-label="Slide sebelumnya">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- Panah Kanan (Tetap kontras di atas foto kanan) -->
            <button type="button"
                    onclick="switchHeroSlide(1)"
                    class="hidden sm:flex absolute right-3 lg:right-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full border border-white/65 bg-black/25 hover:bg-[#1B4532]/85 text-white items-center justify-center backdrop-blur-xs transition cursor-pointer z-30"
                    aria-label="Slide berikutnya">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <div class="max-w-7xl mx-auto px-6 sm:px-14 lg:px-20">
                <div class="max-w-lg lg:max-w-[540px] text-left">
                    <!-- Eyebrow Badge -->
                    <p id="hero-eyebrow" class="inline-flex items-center gap-2 text-xs sm:text-[13px] font-semibold uppercase tracking-[0.15em] text-[#1B4532]/85 mb-3">
                        <svg class="w-4 h-4 text-[#1B4532]/85 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <span>INSTITUT TEKNOLOGI DEL • KOMPETISI TAHUNAN</span>
                    </p>

                    <!-- Judul Utama -->
                    <h1 id="hero-title" class="text-[#1B4532] font-display tracking-tight mb-4">
                        <span class="block text-3xl sm:text-4xl lg:text-[2.9rem] font-extrabold leading-tight">Selamat Datang di</span>
                        <span class="block text-5xl sm:text-6xl lg:text-[4.5rem] font-black leading-[1.03] mt-0.5">Del Olympic</span>
                    </h1>

                    <!-- Tagline -->
                    <p id="hero-tagline" class="text-base sm:text-xl font-extrabold uppercase tracking-wide text-[#1B4532] mb-3.5">
                        SHOW YOUR SKILLS. OWN YOUR MOMENT.
                    </p>

                    <!-- Deskripsi Singkat -->
                    <p id="hero-description" class="text-sm sm:text-base text-[#2E4238] leading-relaxed max-w-lg">
                        Ajang kompetisi sains, teknologi, seni, dan olahraga tahunan terbesar di Institut Teknologi Del. Tunjukkan bakat terbaikmu dan raih momen kemenanganmu.
                    </p>
                </div>
            </div>
        </div>

        <!-- Spacer bawah agar penuh 1 layar tanpa gradasi putih -->
        <div class="relative z-10 h-6"></div>
    </section>

    <!-- MAIN BODY SECTION -->
    <main class="flex-grow">
        
        <!-- HEADER HALAMAN: DAFTAR LOMBA, PENCARIAN & FILTER (LATAR VERDE ABETO #1B4532) -->
        <section id="daftar-lomba" class="relative pt-14 pb-16 bg-[#1B4532] border-b border-[#133324]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header Halaman -->
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <div class="inline-flex items-center space-x-2 bg-[#F3EAD9]/15 text-[#F3EAD9] border border-[#F3EAD9]/30 px-3.5 py-1 rounded-full text-xs font-semibold mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#D4AF6A] animate-pulse"></span>
                        <span>Portal Resmi Kompetisi & Olimpiade Akademik</span>
                    </div>

                    <!-- Judul Sesuai Ketentuan -->
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#FBF7F0] tracking-tight font-display mb-3">
                        Daftar Lomba
                    </h2>

                    <!-- Deskripsi Sesuai Ketentuan -->
                    <p class="text-sm sm:text-base text-[#D5E2DB] leading-relaxed">
                        Temukan berbagai kompetisi akademik dan tunjukkan kemampuan terbaikmu melalui berbagai ajang olimpiade.
                    </p>
                </div>

                <!-- FILTER & PENCARIAN BOX INTERAKTIF -->
                <div id="filter-section" class="bg-[#FBF7F0] border border-[#DFD1BC] rounded-2xl p-4 sm:p-6 shadow-lg shadow-black/15 mb-10">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                        <!-- Kolom Pencarian Lomba -->
                        <div class="md:col-span-5 relative">
                            <label for="search-input" class="block text-xs font-semibold text-[#1B4532] mb-1.5">Pencarian Lomba</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#687A70]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <input 
                                    type="text" 
                                    id="search-input" 
                                    placeholder="Cari DMSC, POSI, Del Tech, atau topik..." 
                                    class="w-full pl-10 pr-10 py-2.5 bg-[#F4ECE0] border border-[#DFD1BC] rounded-xl text-sm placeholder-[#7C8B82] text-[#1B4532] focus:outline-none focus:border-[#1B4532] focus:bg-white focus:ring-2 focus:ring-[#1B4532]/15 transition"
                                    onkeyup="applyFilters()"
                                >
                                <button 
                                    id="clear-search-btn" 
                                    onclick="clearSearch()" 
                                    class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-[#687A70] hover:text-[#1B4532]"
                                    title="Bersihkan pencarian"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Filter Kategori Kompetisi -->
                        <div class="md:col-span-3">
                            <label for="filter-category" class="block text-xs font-semibold text-[#1B4532] mb-1.5">Kategori Kompetisi</label>
                            <div class="relative">
                                <select 
                                    id="filter-category" 
                                    class="w-full py-2.5 px-3 bg-[#F4ECE0] border border-[#DFD1BC] rounded-xl text-sm text-[#1B4532] focus:outline-none focus:border-[#1B4532] focus:bg-white focus:ring-2 focus:ring-[#1B4532]/15 transition cursor-pointer appearance-none"
                                    onchange="applyFilters()"
                                >
                                    <option value="all">Semua Kategori</option>
                                    @foreach ($categories ?? [] as $catKey => $catLabel)
                                        <option value="{{ $catKey }}">{{ $catLabel }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#687A70]">
                                    <svg class="w-4 h-4 fill-none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Status Pendaftaran -->
                        <div class="md:col-span-3">
                            <label for="filter-status" class="block text-xs font-semibold text-[#1B4532] mb-1.5">Status Pendaftaran</label>
                            <div class="relative">
                                <select 
                                    id="filter-status" 
                                    class="w-full py-2.5 px-3 bg-[#F4ECE0] border border-[#DFD1BC] rounded-xl text-sm text-[#1B4532] focus:outline-none focus:border-[#1B4532] focus:bg-white focus:ring-2 focus:ring-[#1B4532]/15 transition cursor-pointer appearance-none"
                                    onchange="applyFilters()"
                                >
                                    <option value="all">Semua Status</option>
                                    <option value="buka">Pendaftaran Dibuka</option>
                                    <option value="segera">Segera Dibuka</option>
                                    <option value="tutup">Ditutup</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#687A70]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Reset Button -->
                        <div class="md:col-span-1 pt-6 md:pt-5">
                            <button 
                                onclick="resetAllFilters()" 
                                title="Reset Filter"
                                class="w-full py-2.5 bg-[#EFE4D2] hover:bg-[#E3D3BC] text-[#1B4532] rounded-xl flex items-center justify-center transition cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Informasi Jumlah Lomba Yang Tersedia -->
                    <div class="mt-4 pt-4 border-t border-[#E8DBC7] flex flex-wrap items-center justify-between text-xs sm:text-sm text-[#425A4F]">
                        <div class="flex items-center space-x-2">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span id="competition-count-info" class="font-medium text-[#2E4238]">
                                Menampilkan <strong class="text-[#1B4532]" id="current-count">{{ ($competitions ?? collect())->count() }}</strong> dari {{ ($competitions ?? collect())->count() }} kompetisi yang tersedia
                            </span>
                        </div>
                        <div class="mt-2 sm:mt-0 text-[#687A70] text-xs">
                            * Seluruh data perlombaan resmi terverifikasi panitia Del Olympic
                        </div>
                    </div>
                </div>

                <!-- EMPTY STATE NOTIFICATION -->
                <div id="no-results-state" class="hidden bg-[#FBF7F0] border border-[#DFD1BC] rounded-2xl p-12 text-center max-w-lg mx-auto shadow-lg my-8">
                    <div class="w-16 h-16 bg-[#EFE4D2] text-[#1B4532] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold font-display text-[#1B4532]">Tidak ada kompetisi yang cocok</h3>
                    <p class="text-sm text-[#425A4F] mt-2 mb-5">Coba gunakan kata kunci lain atau ubah pengaturan filter kategori dan status pendaftaran.</p>
                    <button onclick="resetAllFilters()" class="text-sm font-semibold text-[#FBF7F0] bg-[#1B4532] hover:bg-[#133324] px-4 py-2 rounded-xl transition cursor-pointer">
                        Reset Semua Filter
                    </button>
                </div>

                <!-- GRID KARTU KOMPETISI DINAMIS DARI DATABASE (KARTU CREMA CLÁSICA) -->
                <div id="cards-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @forelse ($competitions ?? [] as $competition)
                        @php
                            $accent = [
                                'overlay' => 'from-[#10291D]/90 via-[#1B4532]/45',
                                'icon' => 'text-[#1B4532]',
                                'subtitle' => 'text-[#E8D9C5]',
                                'meta_icon' => 'text-[#1B4532]',
                                'fee_badge' => 'text-[#1B4532] bg-[#EFE4D2]',
                                'detail_btn' => 'hover:border-[#1B4532] hover:bg-[#EFE4D2] hover:text-[#1B4532]',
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
                            class="competition-card bg-[#FBF7F0] rounded-2xl border border-[#DFD1BC] shadow-lg shadow-black/20 hover:shadow-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden group hover:-translate-y-1"
                            data-id="{{ $competition->slug }}"
                            data-title="{{ $searchTokens }}"
                            data-category="{{ $competition->category }}"
                            data-status="{{ $competition->status }}"
                        >
                            <div>
                                <div class="relative h-48 sm:h-52 bg-[#10291D] overflow-hidden">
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
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-white/20 text-white border border-white/30 backdrop-blur-xs truncate max-w-[160px]">
                                                {{ $competition->category_label }}
                                            </span>
                                        </div>

                                        <div class="flex items-center space-x-3">
                                            <div class="w-12 h-12 rounded-xl bg-[#FBF7F0]/95 backdrop-blur-xs {{ $accent['icon'] }} flex items-center justify-center font-bold text-lg shadow-md font-display shrink-0">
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
                                    <h3 class="text-lg font-bold font-display text-[#1B4532] group-hover:text-[#275D44] transition">
                                        {{ $competition->title }}
                                    </h3>
                                    <p class="text-xs font-medium text-[#687A70] mt-0.5 mb-3">
                                        {{ $competition->organizer }}
                                    </p>
                                    <p class="text-sm text-[#3E5248] line-clamp-2 leading-relaxed mb-5">
                                        {{ $competition->description }}
                                    </p>

                                    <div class="space-y-2.5 pt-2 border-t border-[#E8DBC7] text-xs text-[#3E5248]">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-[#5D7066] shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                Peserta
                                            </span>
                                            <span class="font-semibold text-[#1B4532] text-right">{{ $competition->education_label }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-[#5D7066] shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                Batas Pendaftaran
                                            </span>
                                            <span class="font-semibold text-[#1B4532]">{{ $competition->registration_end?->translatedFormat('d F Y') ?? 'Akan diumumkan' }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-[#5D7066] shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Biaya Registrasi
                                            </span>
                                            <span class="font-bold {{ $accent['fee_badge'] }} px-2 py-0.5 rounded">{{ $competition->formattedFee() }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-2">
                                            <span class="flex items-center text-[#5D7066] shrink-0">
                                                <svg class="w-4 h-4 mr-2 {{ $accent['meta_icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                                Total Apresiasi
                                            </span>
                                            <span class="font-semibold text-[#1B4532] text-right">{{ $competition->total_prize_summary ?: 'E-Sertifikat & Piagam Resmi' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6 pt-0 bg-[#FBF7F0]">
                                <div class="grid grid-cols-2 gap-3 pt-4 border-t border-[#E8DBC7]">
                                    <button
                                        onclick="openDetailModal(@js($competition->slug))"
                                        class="w-full text-center py-2.5 px-3 rounded-xl border border-[#D7C6AD] bg-[#F4ECE0] {{ $accent['detail_btn'] }} text-[#1B4532] text-xs font-semibold transition cursor-pointer"
                                    >
                                        Detail Lomba
                                    </button>
                                    <button
                                        onclick="openRegisterModal(@js($competition->short_title.' - '.$competition->title))"
                                        class="w-full text-center py-2.5 px-3 rounded-xl bg-[#1B4532] hover:bg-[#133324] text-[#FBF7F0] text-xs font-semibold shadow-xs hover:shadow-md transition cursor-pointer"
                                    >
                                        Daftar Sekarang
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-[#FBF7F0] border border-[#DFD1BC] rounded-2xl p-10 text-center text-sm text-[#425A4F]">
                            Belum ada kompetisi yang dipublikasikan saat ini. Silakan periksa kembali nanti.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SECTION PENGUMUMAN & TIMELINE (LATAR CREMA CLÁSICA #F3EAD9) -->
        <section id="pengumuman" class="py-16 bg-[#F3EAD9] border-b border-[#DFD1BC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#1B4532] bg-[#1B4532]/10 px-3 py-1 rounded-full border border-[#1B4532]/20">Informasi Resmi</span>
                    <h2 class="text-3xl font-extrabold font-display text-[#1B4532] mt-2">Pengumuman & Timeline Penting</h2>
                    <p class="text-sm text-[#425A4F] mt-2">Perhatikan jadwal tahapan kompetisi agar tidak terlewat tanggal penting.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse ($announcements ?? [] as $announcement)
                        @php
                            $badgeClass = match ($announcement->category) {
                                'penting' => 'text-red-800 bg-red-100/80',
                                'jadwal' => 'text-[#1B4532] bg-[#EFE4D2]',
                                'hasil' => 'text-amber-800 bg-amber-100/80',
                                default => 'text-[#1B4532] bg-[#1B4532]/10',
                            };
                        @endphp
                        <div class="bg-[#FBF7F0] rounded-2xl p-6 border border-[#DFD1BC] hover:border-[#1B4532]/50 transition flex flex-col justify-between shadow-2xs">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-3">
                                    <span class="text-xs font-semibold {{ $badgeClass }} inline-block px-2.5 py-1 rounded-md">
                                        {{ $announcement->categoryLabel() }}
                                    </span>
                                    @if ($announcement->competition)
                                        <span class="text-[11px] font-semibold text-[#5D7066]">
                                            {{ $announcement->competition->short_title }}
                                        </span>
                                    @endif
                                </div>
                                <h4 class="font-bold text-[#1B4532] mb-2">{{ $announcement->title }}</h4>
                                <p class="text-xs text-[#425A4F] leading-relaxed">{{ $announcement->body }}</p>
                            </div>
                            @if ($announcement->published_at)
                                <p class="text-[11px] text-[#687A70] mt-4 pt-3 border-t border-[#E8DBC7]">
                                    Dipublikasikan {{ $announcement->published_at->translatedFormat('d M Y') }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="bg-[#FBF7F0] rounded-2xl p-6 border border-[#DFD1BC]">
                            <div class="text-xs font-semibold text-[#1B4532] bg-[#EFE4D2] inline-block px-2.5 py-1 rounded-md mb-3">Informasi Umum</div>
                            <h4 class="font-bold text-[#1B4532] mb-2">Pendaftaran &amp; Verifikasi Berkas</h4>
                            <p class="text-xs text-[#425A4F] leading-relaxed">Lengkapi biodata peserta, unggah berkas persyaratan, dan pantau status verifikasi melalui dashboard akun.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER RESMI DEL OLYMPIC (LATAR DEEP VERDE ABETO #122E21) -->
    <footer class="bg-[#122E21] text-[#C8D6CE] text-sm pt-12 pb-8 border-t border-[#1E4A36]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 pb-8 border-b border-[#1E4A36]">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="bg-[#FBF7F0] p-1.5 rounded-xl inline-block shadow-sm">
                            <img src="{{ asset('images/logo.png') }}" alt="Del Olympic" class="h-8 w-auto">
                        </div>
                    </div>
                    <p class="text-xs text-[#B7C8BF] leading-relaxed max-w-sm">
                        Platform resmi informasi dan pendaftaran kompetisi olimpiade akademik Institut Teknologi Del. Mendorong generasi berkarakter MarTuhan, Marroha, Marbisuk berprestasi di tingkat nasional dan global.
                    </p>
                    <p class="text-xs text-[#8CA396] mt-4">
                        Jl. Sisingamangaraja, Sitoluama, Laguboti, Kabupaten Toba, Sumatera Utara 22381
                    </p>
                </div>

                <div>
                    <h5 class="text-[#FBF7F0] text-xs font-bold uppercase tracking-wider mb-3">Daftar Kompetisi</h5>
                    <ul class="space-y-2 text-xs">
                        <li><a href="javascript:void(0)" onclick="quickSelectCategory('sains')" class="hover:text-[#E8D9C5] transition">DMSC (Matematika & Sains)</a></li>
                        <li><a href="javascript:void(0)" onclick="quickSelectCategory('olimpiade')" class="hover:text-[#E8D9C5] transition">POSI x Del Collaboration</a></li>
                        <li><a href="javascript:void(0)" onclick="quickSelectCategory('teknologi')" class="hover:text-[#E8D9C5] transition">Del Tech (Teknologi & IT)</a></li>
                        <li><a href="#pengumuman" class="hover:text-[#E8D9C5] transition">Pengumuman & Timeline</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="text-[#FBF7F0] text-xs font-bold uppercase tracking-wider mb-3">Kontak & Bantuan</h5>
                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-[#C59B4E] mr-2 flex-shrink-0"></span>
                            <a href="mailto:olympic@del.ac.id" class="hover:text-[#E8D9C5] transition">Email: olympic@del.ac.id</a>
                        </li>
                        <li class="flex items-start">
                            <span class="w-2 h-2 rounded-full bg-[#C59B4E] mr-2 mt-1.5 flex-shrink-0"></span>
                            <div class="space-y-1">
                                <span class="block">WhatsApp:</span>
                                <a href="https://wa.me/6287860463635" target="_blank" rel="noopener noreferrer" class="block text-[#E8D9C5] hover:text-emerald-300 transition">Yesika Saragih (+62 878-6046-3635)</a>
                                <a href="https://wa.me/6281361507704" target="_blank" rel="noopener noreferrer" class="block text-[#E8D9C5] hover:text-emerald-300 transition">Kelvin Marpaung (+62 813-6150-7704)</a>
                                <a href="https://wa.me/6282164537166" target="_blank" rel="noopener noreferrer" class="block text-[#E8D9C5] hover:text-emerald-300 transition">Kezia Pasaribu (+62 821-6453-7166)</a>
                                <a href="https://wa.me/6281396305139" target="_blank" rel="noopener noreferrer" class="block text-[#E8D9C5] hover:text-emerald-300 transition">Jaya Simbolon (+62 813-9630-5139)</a>
                            </div>
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-[#C59B4E] mr-2 flex-shrink-0"></span>
                            <span>Instagram: @delolympic.official</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-[#8CA396]">
                <p>&copy; 2026 Del Olympic - Institut Teknologi Del. Seluruh hak cipta dilindungi.</p>
                <div class="flex space-x-4 mt-3 sm:mt-0">
                    <a href="#" class="hover:text-[#E8D9C5]">Kebijakan Privasi</a>
                    <span>&bull;</span>
                    <a href="#" class="hover:text-[#E8D9C5]">Syarat & Ketentuan</a>
                    <span>&bull;</span>
                    <a href="#" class="hover:text-[#E8D9C5]">Buku Panduan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- MODAL DETAIL LOMBA INTERAKTIF -->
    <div id="detail-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-[#FBF7F0] rounded-2xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-[#DFD1BC] relative animate-in fade-in zoom-in-95 duration-200">
            <button onclick="closeDetailModal()" class="absolute top-5 right-5 text-[#425A4F] hover:text-[#1B4532] bg-[#EFE4D2] hover:bg-[#E3D3BC] rounded-full p-1.5 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div id="modal-content">
                <!-- Injected via JavaScript -->
            </div>
        </div>
    </div>

    <!-- MODAL PILIHAN AKSES PENDAFTARAN LOMBA -->
    <div id="register-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-[#FBF7F0] rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-[#DFD1BC] relative animate-in fade-in zoom-in-95 duration-200">
            <button onclick="closeRegisterModal()" class="absolute top-5 right-5 text-[#425A4F] hover:text-[#1B4532] bg-[#EFE4D2] hover:bg-[#E3D3BC] rounded-full p-1.5 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="w-14 h-14 rounded-2xl bg-[#EFE4D2] text-[#1B4532] flex items-center justify-center mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>

            <h3 class="text-xl font-bold font-display text-[#1B4532]">
                Pendaftaran Kompetisi
            </h3>
            <p id="register-target-competition" class="text-xs font-semibold text-[#1B4532]/80 mt-1 mb-3">
                Pilihan Kompetisi
            </p>

            @auth
                @php
                    $dashboardUrl = match (Auth::user()->role) {
                        'admin'         => route('admin.dashboard'),
                        'penyelenggara' => route('penyelenggara.dashboard'),
                        'peserta'       => route('peserta.dashboard'),
                        default         => route('home'),
                    };
                @endphp
                <p class="text-xs sm:text-sm text-[#425A4F] leading-relaxed mb-4">
                    Anda sedang masuk sebagai <strong class="text-[#1B4532]">{{ Auth::user()->name }}</strong> ({{ ucfirst(Auth::user()->role) }}). Anda dapat langsung melanjutkan pendaftaran melalui dashboard Anda.
                </p>

                <div class="space-y-3">
                    <a href="{{ $dashboardUrl }}" class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-2xl bg-[#1B4532] hover:bg-[#133324] text-[#FBF7F0] font-semibold text-sm shadow-md shadow-[#1B4532]/25 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#FBF7F0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold">Lanjutkan di Dashboard</div>
                                <div class="text-[11px] text-[#EFE4D2] font-normal">Pilih & ikuti lomba melalui dashboard Anda</div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-[#EFE4D2] group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @else
                <p class="text-xs sm:text-sm text-[#425A4F] leading-relaxed mb-6">
                    Untuk mendaftar dan mengikuti kompetisi ini, silakan daftarkan akun baru atau masuk ke akun Anda terlebih dahulu.
                </p>

                <div class="space-y-3">
                    <!-- Pilihan 1: Daftar Akun Baru -->
                    <a href="{{ route('register', ['role' => 'peserta']) }}" class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-2xl bg-[#1B4532] hover:bg-[#133324] text-[#FBF7F0] font-semibold text-sm shadow-md shadow-[#1B4532]/25 transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#FBF7F0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold">Daftar Akun Baru</div>
                                <div class="text-[11px] text-[#EFE4D2] font-normal">Buat akun untuk mendaftar lomba</div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-[#EFE4D2] group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <!-- Pilihan 2: Masuk ke Akun -->
                    <a href="{{ route('login') }}" class="w-full flex items-center justify-between p-3.5 sm:p-4 rounded-2xl bg-[#10291D] hover:bg-[#0B1E15] text-[#FBF7F0] font-semibold text-sm shadow-sm transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#D5E2DB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold">Masuk ke Akun</div>
                                <div class="text-[11px] text-[#B7C8BF] font-normal">Sudah memiliki akun terdaftar</div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-[#B7C8BF] group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

        function resetAllFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('filter-category').value = 'all';
            document.getElementById('filter-status').value = 'all';
            applyFilters();
        }

        function quickSelectCategory(cat) {
            document.getElementById('filter-category').value = cat;
            applyFilters();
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
                <div class="inline-block bg-[#EFE4D2] text-[#1B4532] text-[11px] font-bold px-2.5 py-0.5 rounded-full mb-2">
                    ${escapeHtml(data.category)}
                </div>
                <h3 class="text-xl font-bold font-display text-[#1B4532] leading-snug mb-1">
                    ${escapeHtml(data.title)}
                </h3>
                <p class="text-xs text-[#687A70] mb-4">${escapeHtml(data.organizer)}</p>
                
                <p class="text-xs text-[#3E5248] leading-relaxed mb-4 bg-[#F4ECE0] p-3 rounded-xl border border-[#E8DBC7]">
                    ${escapeHtml(data.description)}
                </p>

                <div class="space-y-2 text-xs border-y border-[#E8DBC7] py-3 mb-4">
                    <div class="flex justify-between gap-2"><span class="text-[#5D7066]">Peserta:</span> <strong class="text-[#1B4532] text-right">${escapeHtml(data.target)}</strong></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5D7066]">Masa Pendaftaran:</span> <strong class="text-[#1B4532] text-right">${escapeHtml(data.registrationPeriod)}</strong></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5D7066]">Tanggal Pelaksanaan:</span> <strong class="text-[#1B4532] text-right">${escapeHtml(data.eventDate)}</strong></div>
                    <div class="flex justify-between gap-2"><span class="text-[#5D7066]">Biaya Pendaftaran:</span> <strong class="text-emerald-700 text-right">${escapeHtml(data.fee)}</strong></div>
                </div>

                <div class="mb-4">
                    <h5 class="text-xs font-bold text-[#1B4532] mb-1.5">Penghargaan & Hadiah:</h5>
                    <ul class="text-xs text-[#3E5248] list-disc list-inside space-y-1">
                        ${(data.prizes || []).map(p => `<li>${escapeHtml(p)}</li>`).join('')}
                    </ul>
                </div>

                <div class="mb-5">
                    <h5 class="text-xs font-bold text-[#1B4532] mb-1">Silabus Materi:</h5>
                    <p class="text-xs text-[#425A4F]">${escapeHtml(data.syllabus)}</p>
                </div>

                <div class="flex space-x-3 pt-2">
                    <button onclick="closeDetailModal()" class="w-1/2 py-2.5 border border-[#D7C6AD] bg-[#F4ECE0] rounded-xl text-xs font-semibold text-[#1B4532] hover:bg-[#EFE4D2] transition cursor-pointer">
                        Tutup
                    </button>
                    <button onclick="closeDetailModal(); openRegisterModal(competitionData[activeDetailKey]?.title || 'Kompetisi Del Olympic')" class="w-1/2 py-2.5 bg-[#1B4532] hover:bg-[#133324] text-[#FBF7F0] rounded-xl text-xs font-semibold shadow-xs transition cursor-pointer">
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

        const heroSlides = [
            {
                eyebrow: 'INSTITUT TEKNOLOGI DEL • KOMPETISI TAHUNAN',
                titleHtml: '<span class="block text-3xl sm:text-4xl lg:text-[2.9rem] font-extrabold leading-tight">Selamat Datang di</span><span class="block text-5xl sm:text-6xl lg:text-[4.5rem] font-black leading-[1.03] mt-0.5">Del Olympic</span>',
                tagline: 'SHOW YOUR SKILLS. OWN YOUR MOMENT.',
                description: 'Ajang kompetisi sains, teknologi, seni, dan olahraga tahunan terbesar di Institut Teknologi Del. Tunjukkan bakat terbaikmu dan raih momen kemenanganmu.'
            },
            {
                eyebrow: 'DMSC • POSI X DEL • DEL TECH 2026',
                titleHtml: '<span class="block text-3xl sm:text-4xl lg:text-[2.9rem] font-extrabold leading-tight">Ukir Prestasi di</span><span class="block text-5xl sm:text-6xl lg:text-[4.5rem] font-black leading-[1.03] mt-0.5">Kampus IT Del</span>',
                tagline: 'MARTUHAN • MARROHA • MARBISUK',
                description: 'Daftar kompetisi tingkat nasional secara terpusat, pantau verifikasi berkas secara transparan, dan raih pengalaman bertanding terbaik bersama pelajar se-Indonesia.'
            }
        ];
        let currentHeroSlide = 0;

        function switchHeroSlide(direction) {
            currentHeroSlide = (currentHeroSlide + direction + heroSlides.length) % heroSlides.length;
            const slide = heroSlides[currentHeroSlide];
            const eyebrowSpan = document.querySelector('#hero-eyebrow span');
            const titleEl = document.getElementById('hero-title');
            const taglineEl = document.getElementById('hero-tagline');
            const descEl = document.getElementById('hero-description');

            if (eyebrowSpan) eyebrowSpan.textContent = slide.eyebrow;
            if (titleEl) titleEl.innerHTML = slide.titleHtml;
            if (taglineEl) taglineEl.textContent = slide.tagline;
            if (descEl) descEl.textContent = slide.description;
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
    </script>
</body>
</html>
