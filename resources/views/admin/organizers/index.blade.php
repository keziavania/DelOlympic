@extends('layouts.admin')

@section('title', 'Verifikasi Akun Penyelenggara')
@section('header_title', 'Verifikasi Akun Penyelenggara')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold font-display text-slate-900">Verifikasi Akun Penyelenggara</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola persetujuan pendaftaran akun penyelenggara kompetisi.</p>
        </div>

        <form method="GET" action="{{ route('admin.organizers.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Cari nama, email, institusi..."
                   class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500">
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition cursor-pointer">
                Cari
            </button>
            <a href="{{ route('admin.organizers.export', array_filter(['status' => $statusFilter, 'q' => $search])) }}"
               class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shrink-0">
                Export CSV
            </a>
        </form>
    </div>

    {{-- Filter Status Tabs --}}
    <div class="flex flex-wrap gap-2 mb-6">
        @php
            $tabs = [
                'semua' => ['label' => 'Semua', 'count' => $counts['semua']],
                'menunggu' => ['label' => 'Menunggu', 'count' => $counts['menunggu']],
                'disetujui' => ['label' => 'Disetujui', 'count' => $counts['disetujui']],
                'ditolak' => ['label' => 'Ditolak', 'count' => $counts['ditolak']],
            ];
            $normalizedFilter = $statusFilter === 'aktif' ? 'disetujui' : $statusFilter;
        @endphp

        @foreach ($tabs as $key => $tab)
            <a href="{{ route('admin.organizers.index', array_filter(['status' => $key, 'q' => $search])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition {{ $normalizedFilter === $key ? 'bg-blue-600 text-white border-blue-600 shadow-2xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] {{ $normalizedFilter === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- Tabel Daftar Penyelenggara --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Institusi / Organisasi</th>
                        <th class="px-5 py-3.5">Penanggung Jawab</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal Daftar</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($organizers as $organizer)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900">{{ $organizer->institution_name ?: '—' }}</div>
                                <div class="text-xs text-slate-500">{{ $organizer->institution_type ?: 'Lembaga' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-slate-800">{{ $organizer->name }}</div>
                                <div class="text-xs text-slate-500">{{ $organizer->position ?: 'Penanggung Jawab' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-slate-700">{{ $organizer->email }}</div>
                                <div class="text-xs text-slate-500">{{ $organizer->phone ?: '—' }}</div>
                            </td>
                            <td class="px-5 py-4">
                                @if ($organizer->status_akun === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        Disetujui
                                    </span>
                                @elseif ($organizer->status_akun === 'ditolak')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $organizer->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.organizers.show', $organizer) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                Tidak ada data akun penyelenggara pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($organizers->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $organizers->links() }}
            </div>
        @endif
    </div>
@endsection
