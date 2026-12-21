@extends('layouts.penyelenggara')

@section('title', 'Dashboard Penyelenggara')
@section('header_title', 'Ringkasan & Verifikasi Peserta')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-display text-[#071952]">Dashboard Penyelenggara</h1>
            <p class="text-slate-600 text-sm mt-1">
                Selamat datang kembali, <strong class="text-[#071952]">{{ $user->name }}</strong>. Verifikasi berkas peserta dan kelola pengajuan lomba Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('penyelenggara.participants.index', ['status' => 'menunggu_verifikasi']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#56B6C6] hover:bg-[#42A2B2] text-[#071952] text-xs sm:text-sm font-bold shadow-2xs transition">
                <span>Verifikasi Peserta</span>
                @if (($registrationStats['pending_verification'] ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#071952] text-[#EFE3CA]">
                        {{ $registrationStats['pending_verification'] }}
                    </span>
                @endif
            </a>
            <a href="{{ route('penyelenggara.competitions.index') }}#form-ajukan-lomba"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#EBF6F7] border border-[#8ACBD0] text-[#071952] text-xs sm:text-sm font-semibold transition">
                <span>+ Ajukan Lomba</span>
            </a>
        </div>
    </div>

    {{-- Kartu Statistik Penyelenggara --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('penyelenggara.competitions.index') }}"
           class="bg-white rounded-2xl p-5 shadow-2xs border border-[#8ACBD0]/50 hover:border-[#56B6C6] transition block">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Lomba Saya</p>
            <p class="text-3xl font-bold font-display text-[#071952] mt-2">{{ number_format($registrationStats['total_competitions'] ?? 0) }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ number_format($registrationStats['published_competitions'] ?? 0) }} lomba terpublikasi</p>
        </a>

        <a href="{{ route('penyelenggara.participants.index', ['status' => 'menunggu_verifikasi']) }}"
           class="bg-white rounded-2xl p-5 shadow-2xs border border-amber-200/90 hover:border-amber-400 transition block">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Menunggu Verifikasi</p>
            <p class="text-3xl font-bold font-display text-amber-600 mt-2">{{ number_format($registrationStats['pending_verification'] ?? 0) }}</p>
            <p class="text-xs text-amber-700/80 mt-1 font-medium">Periksa berkas peserta →</p>
        </a>

        <a href="{{ route('penyelenggara.participants.index', ['status' => 'revisi']) }}"
           class="bg-white rounded-2xl p-5 shadow-2xs border border-orange-200/90 hover:border-orange-400 transition block">
            <p class="text-xs font-semibold uppercase tracking-wider text-orange-600">Perlu Perbaikan</p>
            <p class="text-3xl font-bold font-display text-orange-600 mt-2">{{ number_format($registrationStats['needs_revision'] ?? 0) }}</p>
            <p class="text-xs text-orange-700/80 mt-1 font-medium">Menunggu unggah ulang peserta →</p>
        </a>

        <a href="{{ route('penyelenggara.participants.index', ['status' => 'terverifikasi']) }}"
           class="bg-white rounded-2xl p-5 shadow-2xs border border-emerald-200/90 hover:border-emerald-400 transition block">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Peserta Terverifikasi</p>
            <p class="text-3xl font-bold font-display text-emerald-600 mt-2">{{ number_format($registrationStats['verified'] ?? 0) }}</p>
            <p class="text-xs text-slate-500 mt-1">Dari {{ number_format($registrationStats['total_registrations'] ?? 0) }} total pendaftaran</p>
        </a>
    </div>

    <div class="space-y-6">
        {{-- Notifikasi Keputusan Admin --}}
        @if ($notifications->isNotEmpty())
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold font-display text-slate-900">Notifikasi dari Admin</h2>
                    @if ($notifications->whereNull('read_at')->isNotEmpty())
                        <form method="POST" action="{{ route('penyelenggara.notifications.read') }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-blue-600 hover:underline cursor-pointer">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>
                <div class="space-y-2.5">
                    @foreach ($notifications->take(3) as $notification)
                        @php
                            $data = $notification->data;
                            $isRejected = ($data['status'] ?? '') === 'ditolak';
                        @endphp
                        <div class="p-3.5 rounded-xl border text-xs {{ $isRejected ? 'bg-red-50 border-red-200 text-red-900' : 'bg-emerald-50 border-emerald-200 text-emerald-900' }}">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-bold">{{ $data['title'] ?? 'Notifikasi' }}</p>
                                <span class="text-[11px] opacity-75">{{ $notification->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="mt-1">{{ $data['message'] ?? '' }}</p>
                            @if (! empty($data['reason']))
                                <p class="mt-1.5 font-semibold">Alasan / Catatan Revisi: {{ $data['reason'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Ringkasan 2 Kolom: Antrean Verifikasi Peserta & Event Lomba Saya --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            {{-- Kolom Kiri: Antrean Verifikasi Peserta --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold font-display text-slate-900">Antrean Verifikasi Peserta</h2>
                        <p class="text-xs text-slate-500">Pendaftar terbaru yang perlu diperiksa</p>
                    </div>
                    <a href="{{ route('penyelenggara.participants.index') }}"
                       class="text-xs font-semibold text-blue-600 hover:underline shrink-0">
                        Lihat Semua →
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($pendingRegistrations->take(4) as $reg)
                        <div class="px-6 py-4 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-sm text-slate-900 truncate">{{ $reg->user?->name ?? 'Peserta' }}</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $reg->statusBadgeClasses() }}">
                                        {{ $reg->statusLabel() }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 truncate">
                                    <strong class="text-slate-700">{{ $reg->competition?->short_title }}</strong>
                                    @if ($reg->branch)
                                        • {{ $reg->branch }}
                                    @endif
                                    • <span class="font-mono">{{ $reg->registration_number }}</span>
                                </p>
                            </div>

                            <a href="{{ route('penyelenggara.participants.show', $reg) }}"
                               class="shrink-0 px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                Periksa
                            </a>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            Belum ada pendaftaran peserta yang menunggu verifikasi saat ini.
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Kolom Kanan: Ringkasan Event Lomba Saya --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold font-display text-slate-900">Event Lomba Saya</h2>
                        <p class="text-xs text-slate-500">Ringkasan status pengajuan & publikasi lomba</p>
                    </div>
                    <a href="{{ route('penyelenggara.competitions.index') }}"
                       class="text-xs font-semibold text-blue-600 hover:underline shrink-0">
                        Kelola Semua →
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($competitions->take(4) as $competition)
                        <div class="px-6 py-4 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-sm text-slate-900 truncate">{{ $competition->short_title ?: $competition->title }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold
                                        {{ $competition->approval_status === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($competition->approval_status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $competition->approvalStatusLabel() }}
                                    </span>
                                    @if ($competition->is_published)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-700">
                                            Terpublikasi
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 truncate">
                                    {{ $competition->category_label }} • {{ number_format($competition->registrations_count ?? 0) }} pendaftar
                                </p>
                            </div>

                            <a href="{{ route('penyelenggara.competitions.index') }}"
                               class="shrink-0 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-blue-300 text-slate-700 hover:text-blue-700 text-xs font-semibold transition">
                                Kelola
                            </a>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center space-y-3">
                            <p class="text-sm text-slate-500">Belum ada lomba yang diajukan.</p>
                            <a href="{{ route('penyelenggara.competitions.index') }}#form-ajukan-lomba"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                + Ajukan Lomba Pertama
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
