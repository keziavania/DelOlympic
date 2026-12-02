<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Penyelenggara') — Del Olympic</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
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
                            primary: '#1660eb',
                            dark: '#0b1c3d',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        h1, h2, h3, h4, .font-display {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen">

    @php
        $authUser = $user ?? auth()->user();
        $initials = collect(explode(' ', trim($authUser->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $pendingParticipantsBadge = \App\Models\CompetitionRegistration::query()
            ->whereHas('competition', fn ($q) => $q->where('user_id', $authUser->id))
            ->where('status', 'menunggu_verifikasi')
            ->count();

        $navItems = [
            [
                'label' => 'Dashboard',
                'route' => 'penyelenggara.dashboard',
                'active' => request()->routeIs('penyelenggara.dashboard'),
                'badge' => null,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
            ],
            [
                'label' => 'Verifikasi Peserta & Berkas',
                'route' => 'penyelenggara.participants.index',
                'active' => request()->routeIs('penyelenggara.participants.*'),
                'badge' => $pendingParticipantsBadge > 0 ? $pendingParticipantsBadge : null,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            ],
            [
                'label' => 'Kelola & Ajukan Lomba',
                'route' => 'penyelenggara.competitions.index',
                'active' => request()->routeIs('penyelenggara.competitions.*'),
                'badge' => null,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
            ],
            [
                'label' => 'Profil & Keamanan',
                'route' => 'penyelenggara.profile',
                'active' => request()->routeIs('penyelenggara.profile*'),
                'badge' => null,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
            ],
        ];
    @endphp

    <div class="min-h-screen flex">
        <div id="sidebar-backdrop"
             onclick="toggleOrganizerSidebar()"
             class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden"></div>

        <aside id="organizer-sidebar"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/90 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
            <div>
                <div class="px-5 py-5 border-b border-slate-100 flex items-center justify-between">
                    <a href="{{ route('penyelenggara.dashboard') }}" class="flex items-center gap-3 group">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Logo Del Olympic"
                             class="h-9 w-auto object-contain transition-transform group-hover:scale-105">
                        <div>
                            <div class="font-display font-bold text-slate-900 text-base leading-tight">Del Olympic</div>
                            <span class="inline-flex items-center mt-0.5 text-[11px] font-semibold bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">
                                Penyelenggara
                            </span>
                        </div>
                    </a>
                    <button type="button"
                            onclick="toggleOrganizerSidebar()"
                            class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                            aria-label="Tutup menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="p-3.5 space-y-1.5" aria-label="Menu Dashboard Penyelenggara">
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $item['active'] ? 'bg-blue-50 text-blue-700 font-semibold shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <span class="flex items-center gap-3 min-w-0">
                                <svg class="w-5 h-5 flex-shrink-0 {{ $item['active'] ? 'text-blue-600' : 'text-slate-400' }}"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    {!! $item['icon'] !!}
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            @if ($item['badge'] !== null)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 shrink-0">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-4 border-t border-slate-100 space-y-2">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-medium text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Halaman Depan</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <button type="button"
                                onclick="toggleOrganizerSidebar()"
                                class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition"
                                aria-label="Buka menu navigasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div class="text-sm font-semibold text-slate-700 truncate">
                            @yield('header_title', 'Panel Penyelenggara Del Olympic')
                        </div>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        <a href="{{ route('penyelenggara.profile') }}"
                           class="flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full border border-slate-200/80 bg-slate-50/50 hover:border-blue-300 hover:bg-blue-50/40 transition">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-600 to-blue-600 text-white font-display font-bold text-xs flex items-center justify-center shadow-xs">
                                {{ $initials ?: 'P' }}
                            </div>
                            <div class="hidden md:block text-left leading-tight">
                                <div class="text-xs font-semibold text-slate-900 truncate max-w-[160px]">{{ $authUser->name }}</div>
                                <div class="text-[11px] text-slate-500 truncate max-w-[160px]">{{ $authUser->institution_name ?: 'Penyelenggara' }}</div>
                            </div>
                        </a>
                    </div>
                </div>
            </header>

            <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3.5 text-sm shadow-2xs">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3.5 text-sm shadow-2xs">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3.5 text-sm">
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="space-y-1">
                            <p class="font-semibold text-red-900">Mohon periksa kembali isian berikut:</p>
                            <ul class="list-disc list-inside text-xs space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleOrganizerSidebar() {
            const sidebar = document.getElementById('organizer-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
