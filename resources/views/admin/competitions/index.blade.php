@extends('layouts.admin')

@section('title', 'Verifikasi Pengajuan Lomba')
@section('header_title', 'Verifikasi Pengajuan Lomba')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold font-display text-slate-900">Verifikasi Pengajuan Lomba</h1>
            <p class="text-sm text-slate-500 mt-1">Tinjau proposal lomba dari penyelenggara sebelum dipublikasikan ke peserta.</p>
        </div>

        <form method="GET" action="{{ route('admin.competitions.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Cari judul lomba, penyelenggara..."
                   class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500">
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition cursor-pointer">
                Cari
            </button>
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
        @endphp

        @foreach ($tabs as $key => $tab)
            <a href="{{ route('admin.competitions.index', array_filter(['status' => $key, 'q' => $search])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition {{ $statusFilter === $key ? 'bg-blue-600 text-white border-blue-600 shadow-2xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] {{ $statusFilter === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Judul Lomba</th>
                        <th class="px-5 py-3.5">Penyelenggara</th>
                        <th class="px-5 py-3.5">Kuota & Biaya</th>
                        <th class="px-5 py-3.5">Status Persetujuan</th>
                        <th class="px-5 py-3.5">Publikasi</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($competitions as $competition)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900">{{ $competition->title }}</div>
                                <div class="text-xs text-slate-500">{{ $competition->category_label }} • {{ $competition->education_label }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-slate-800 font-medium">{{ $competition->organizer }}</div>
                                @if ($competition->submitter)
                                    <div class="text-xs text-slate-500">Akun: {{ $competition->submitter->email }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-slate-800 font-medium">{{ number_format($competition->quota) }} kuota</div>
                                <div class="text-xs text-slate-500">{{ $competition->formattedFee() }}</div>
                            </td>
                            <td class="px-5 py-4">
                                @if ($competition->approval_status === 'disetujui')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        Disetujui
                                    </span>
                                @elseif ($competition->approval_status === 'ditolak')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if ($competition->is_published)
                                    <span class="text-emerald-700 font-semibold">Dipublikasikan</span>
                                @else
                                    <span class="text-slate-500">Belum terbit</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.competitions.show', $competition) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold transition">
                                    Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                Tidak ada pengajuan lomba pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($competitions->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $competitions->links() }}
            </div>
        @endif
    </div>
@endsection
