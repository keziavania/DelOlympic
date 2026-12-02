@extends('layouts.penyelenggara')

@section('title', 'Verifikasi Peserta & Berkas')
@section('header_title', 'Verifikasi Berkas & Pendaftaran Peserta')

@section('content')
    <div class="mb-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold font-display text-slate-900">Verifikasi Peserta & Berkas</h1>
            <p class="text-sm text-slate-500 mt-1">
                Periksa kelengkapan berkas peserta, bukti pembayaran, dan perbarui status pendaftaran (terima, minta perbaikan, atau tolak).
            </p>
        </div>

        <form method="GET" action="{{ route('penyelenggara.participants.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <input type="hidden" name="status" value="{{ $statusFilter }}">

            <select name="lomba"
                    onchange="this.form.submit()"
                    class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:border-blue-500">
                <option value="semua" {{ $competitionSlug === 'semua' ? 'selected' : '' }}>Semua Lomba Saya</option>
                @foreach ($competitions as $comp)
                    <option value="{{ $comp->slug }}" {{ $competitionSlug === $comp->slug ? 'selected' : '' }}>
                        {{ $comp->short_title }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama, no. reg, sekolah..."
                       class="w-full sm:w-56 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition cursor-pointer shrink-0">
                    Cari
                </button>
                <a href="{{ route('penyelenggara.participants.export', array_filter(['status' => $statusFilter, 'lomba' => $competitionSlug !== 'semua' ? $competitionSlug : null, 'q' => $search])) }}"
                   class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shrink-0">
                    Export CSV
                </a>
            </div>
        </form>
    </div>

    {{-- Tab Filter Status --}}
    @php
        $tabs = [
            'semua' => ['label' => 'Semua', 'count' => $counts['semua']],
            'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'count' => $counts['menunggu_verifikasi']],
            'revisi' => ['label' => 'Perlu Perbaikan', 'count' => $counts['revisi']],
            'menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'count' => $counts['menunggu_pembayaran']],
            'terverifikasi' => ['label' => 'Diterima / Terverifikasi', 'count' => $counts['terverifikasi']],
            'ditolak' => ['label' => 'Ditolak', 'count' => $counts['ditolak']],
        ];
    @endphp

    <div class="flex flex-wrap gap-2 mb-6">
        @foreach ($tabs as $key => $tab)
            <a href="{{ route('penyelenggara.participants.index', array_filter(['status' => $key, 'lomba' => $competitionSlug !== 'semua' ? $competitionSlug : null, 'q' => $search])) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition {{ $statusFilter === $key ? 'bg-blue-600 text-white border-blue-600 shadow-2xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] {{ $statusFilter === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- Tabel Daftar Pendaftar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Peserta & Sekolah</th>
                        <th class="px-5 py-3.5">Lomba & No. Registrasi</th>
                        <th class="px-5 py-3.5">Kelengkapan Berkas</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Waktu Daftar</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($registrations as $reg)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900">{{ $reg->user?->name ?? '—' }}</div>
                                <div class="text-xs text-slate-500">{{ $reg->user?->email ?? '—' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    {{ $reg->user?->school_name ?: 'Sekolah belum diisi' }}
                                    @if ($reg->user?->education_level)
                                        • {{ $reg->user->education_level }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-800">{{ $reg->competition?->short_title ?? '—' }}</div>
                                <div class="text-xs font-mono text-slate-500 mt-0.5">{{ $reg->registration_number }}</div>
                                @if ($reg->branch || $reg->team_name)
                                    <div class="text-xs text-blue-700 mt-0.5">
                                        {{ $reg->branch ?: '' }}
                                        @if ($reg->team_name)
                                            {{ $reg->branch ? '•' : '' }} Tim: {{ $reg->team_name }}
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-col gap-1 text-[11px]">
                                    <span class="inline-flex items-center gap-1 {{ $reg->payment_proof_path ? 'text-emerald-700 font-semibold' : 'text-slate-400' }}">
                                        {{ $reg->payment_proof_path ? '✓' : '○' }} Bukti Bayar
                                    </span>
                                    <span class="inline-flex items-center gap-1 {{ $reg->student_card_path ? 'text-emerald-700 font-semibold' : 'text-slate-400' }}">
                                        {{ $reg->student_card_path ? '✓' : '○' }} Kartu Pelajar
                                    </span>
                                    <span class="inline-flex items-center gap-1 {{ $reg->recommendation_letter_path ? 'text-emerald-700 font-semibold' : 'text-slate-400' }}">
                                        {{ $reg->recommendation_letter_path ? '✓' : '○' }} Surat Rekomendasi
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $reg->statusBadgeClasses() }}">
                                    {{ $reg->statusLabel() }}
                                </span>
                                @if ($reg->verified_at)
                                    <div class="text-[11px] text-emerald-700 mt-1">
                                        {{ $reg->verified_at->format('d M Y, H:i') }}
                                    </div>
                                @endif
                                @if ($reg->result_status)
                                    <div class="text-[11px] text-blue-700 font-semibold mt-0.5">
                                        {{ $reg->resultLabel() }}
                                        @if ($reg->score !== null)
                                            ({{ number_format((float) $reg->score, 2) }})
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $reg->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('penyelenggara.participants.show', $reg) }}"
                                   class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">
                                    Periksa Berkas
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                Tidak ada data pendaftaran peserta pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($registrations->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>
@endsection
