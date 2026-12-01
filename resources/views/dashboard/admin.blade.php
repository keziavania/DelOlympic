@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Monitoring Admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold font-display text-slate-900">Dashboard Admin</h1>
        <p class="text-slate-500 text-sm mt-1">
            Selamat datang kembali, <strong class="text-slate-700">{{ $user->name }}</strong>. Pantau statistik kompetisi, verifikasi penyelenggara, dan pengajuan lomba.
        </p>
    </div>

    {{-- Kartu Statistik Agregat --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-2xs border border-slate-200/80">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Event Lomba</p>
            <p class="text-3xl font-bold font-display text-slate-900 mt-2">{{ number_format($totalCompetitions) }}</p>
            <p class="text-xs text-slate-500 mt-1">Seluruh event terdaftar</p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-2xs border border-slate-200/80">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penyelenggara Aktif</p>
            <p class="text-3xl font-bold font-display text-emerald-600 mt-2">{{ number_format($activeOrganizers) }}</p>
            <p class="text-xs text-slate-500 mt-1">Akun telah disetujui</p>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-2xs border border-slate-200/80">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Peserta</p>
            <p class="text-3xl font-bold font-display text-blue-600 mt-2">{{ number_format($totalParticipants) }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ number_format($participatingParticipants) }} peserta ikut lomba</p>
        </div>

        <a href="{{ route('admin.organizers.index', ['status' => 'menunggu']) }}"
           class="bg-white rounded-2xl p-5 shadow-2xs border border-amber-200/90 hover:border-amber-400 transition block">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Penyelenggara Menunggu</p>
            <p class="text-3xl font-bold font-display text-amber-600 mt-2">{{ number_format($pendingOrganizersCount) }}</p>
            <p class="text-xs text-amber-700/80 mt-1 font-medium">Klik untuk verifikasi →</p>
        </a>

        <a href="{{ route('admin.competitions.index', ['status' => 'menunggu']) }}"
           class="bg-white rounded-2xl p-5 shadow-2xs border border-indigo-200/90 hover:border-indigo-400 transition block">
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Pengajuan Lomba Menunggu</p>
            <p class="text-3xl font-bold font-display text-indigo-600 mt-2">{{ number_format($pendingCompetitionsCount) }}</p>
            <p class="text-xs text-indigo-700/80 mt-1 font-medium">Klik untuk tinjau →</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Antrean Verifikasi Penyelenggara --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold font-display text-slate-900">Akun Penyelenggara Menunggu</h2>
                    <p class="text-xs text-slate-500">Pengajuan akun baru yang perlu diverifikasi</p>
                </div>
                <a href="{{ route('admin.organizers.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentPendingOrganizers as $organizer)
                    <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">
                                {{ $organizer->institution_name ?: $organizer->name }}
                            </p>
                            <p class="text-xs text-slate-500 truncate mt-0.5">
                                PJ: {{ $organizer->name }} • {{ $organizer->email }}
                            </p>
                        </div>
                        <a href="{{ route('admin.organizers.show', $organizer) }}"
                           class="shrink-0 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">
                            Periksa
                        </a>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">
                        Tidak ada akun penyelenggara yang menunggu persetujuan.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Antrean Verifikasi Pengajuan Lomba --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold font-display text-slate-900">Pengajuan Lomba Menunggu</h2>
                    <p class="text-xs text-slate-500">Proposal lomba dari penyelenggara yang menunggu persetujuan</p>
                </div>
                <a href="{{ route('admin.competitions.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentPendingCompetitions as $competition)
                    <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $competition->title }}</p>
                            <p class="text-xs text-slate-500 truncate mt-0.5">
                                {{ $competition->organizer }} • {{ $competition->category_label }}
                            </p>
                        </div>
                        <a href="{{ route('admin.competitions.show', $competition) }}"
                           class="shrink-0 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold transition">
                            Tinjau
                        </a>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">
                        Tidak ada pengajuan lomba yang menunggu persetujuan.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
