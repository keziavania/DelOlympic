@extends('layouts.penyelenggara')

@section('title', 'Dashboard Penyelenggara')
@section('header_title', 'Ringkasan & Verifikasi Peserta')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-display text-slate-900">Dashboard Penyelenggara</h1>
            <p class="text-slate-500 text-sm mt-1">
                Selamat datang kembali, <strong class="text-slate-700">{{ $user->name }}</strong>. Verifikasi berkas peserta dan kelola pengajuan lomba Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('penyelenggara.participants.index', ['status' => 'menunggu_verifikasi']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold shadow-2xs transition">
                <span>Verifikasi Peserta</span>
                @if (($registrationStats['pending_verification'] ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/20 text-white">
                        {{ $registrationStats['pending_verification'] }}
                    </span>
                @endif
            </a>
            <a href="#form-ajukan-lomba"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                <span>+ Ajukan Lomba</span>
            </a>
        </div>
    </div>

    {{-- Kartu Statistik Penyelenggara --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 shadow-2xs border border-slate-200/80">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Lomba Saya</p>
            <p class="text-3xl font-bold font-display text-slate-900 mt-2">{{ number_format($registrationStats['total_competitions'] ?? 0) }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ number_format($registrationStats['published_competitions'] ?? 0) }} lomba terpublikasi</p>
        </div>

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
                    @foreach ($notifications as $notification)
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

        {{-- Antrean Verifikasi Berkas & Pendaftaran Peserta --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold font-display text-slate-900">Antrean Verifikasi Berkas & Pendaftaran Peserta</h2>
                    <p class="text-xs text-slate-500">Periksa bukti pembayaran, kartu pelajar, surat rekomendasi, lalu terima atau minta perbaikan peserta.</p>
                </div>
                <a href="{{ route('penyelenggara.participants.index') }}"
                   class="text-xs font-semibold text-blue-600 hover:underline shrink-0">
                    Lihat Semua Pendaftar →
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($pendingRegistrations as $reg)
                    <div class="px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-semibold text-sm text-slate-900">{{ $reg->user?->name ?? 'Peserta' }}</span>
                                <span class="text-xs font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                    {{ $reg->registration_number }}
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $reg->statusBadgeClasses() }}">
                                    {{ $reg->statusLabel() }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">
                                <strong class="text-slate-700">{{ $reg->competition?->short_title }}</strong>
                                @if ($reg->branch)
                                    • {{ $reg->branch }}
                                @endif
                                @if ($reg->user?->school_name)
                                    • {{ $reg->user->school_name }}
                                @endif
                            </p>
                            <div class="flex flex-wrap items-center gap-2 pt-0.5 text-[11px]">
                                <span class="px-2 py-0.5 rounded-md {{ $reg->payment_proof_path ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    Bukti Bayar: {{ $reg->payment_proof_path ? 'Ada' : 'Belum' }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md {{ $reg->student_card_path ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    Kartu Pelajar: {{ $reg->student_card_path ? 'Ada' : 'Belum' }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md {{ $reg->recommendation_letter_path ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    Rekomendasi: {{ $reg->recommendation_letter_path ? 'Ada' : 'Belum' }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('penyelenggara.participants.show', $reg) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                <span>Periksa & Verifikasi</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">
                        Belum ada pendaftaran peserta yang menunggu verifikasi saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        @include('penyelenggara.partials.competitions-section')
    </div>
@endsection
