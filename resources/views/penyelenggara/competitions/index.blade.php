@extends('layouts.penyelenggara')

@section('title', 'Kelola & Ajukan Lomba')
@section('header_title', 'Kelola & Ajukan Lomba')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold font-display text-slate-900">Kelola & Ajukan Lomba</h1>
        <p class="text-sm text-slate-500 mt-1">
            Ajukan kompetisi baru, pantau persetujuan admin, publikasikan lomba, atau perbaiki pengajuan yang perlu revisi.
        </p>
    </div>

    <div class="space-y-6">
        @include('penyelenggara.partials.competitions-section')

        {{-- Kelola Pengumuman Lomba --}}
        <section id="kelola-pengumuman" class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold font-display text-slate-900">Pengumuman Resmi Lomba</h2>
                <p class="text-xs text-slate-500 mt-0.5">Publikasikan informasi penting, perubahan jadwal, atau hasil lomba agar langsung tampil di dashboard peserta.</p>
            </div>

            @if ($competitions->isNotEmpty())
                <form method="POST" action="{{ route('penyelenggara.announcements.store') }}" class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Lomba *</label>
                            <select name="competition_id" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                @foreach ($competitions as $comp)
                                    <option value="{{ $comp->id }}">{{ $comp->short_title }} — {{ $comp->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                            <select name="category" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                <option value="info">Informasi</option>
                                <option value="penting">Penting</option>
                                <option value="jadwal">Jadwal</option>
                                <option value="hasil">Hasil Lomba</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pengumuman *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Jadwal Simulasi CBT & Pembagian Ruang Ujian"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Pengumuman *</label>
                        <textarea name="body" rows="3" required placeholder="Tuliskan detail informasi yang perlu diketahui peserta..."
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">{{ old('body') }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-blue-600">
                            <span>Sematkan di urutan teratas</span>
                        </label>
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold transition cursor-pointer">
                            Publikasikan Pengumuman
                        </button>
                    </div>
                </form>
            @endif

            <div class="space-y-3">
                @forelse ($announcements as $announcement)
                    <div class="p-4 rounded-xl border border-slate-200/80 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700">
                                    {{ $announcement->categoryLabel() }}
                                </span>
                                @if ($announcement->is_pinned)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        Disematkan
                                    </span>
                                @endif
                                <span class="text-xs font-semibold text-slate-500">
                                    {{ $announcement->competition?->short_title }}
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">{{ $announcement->title }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $announcement->body }}</p>
                        </div>

                        <form method="POST" action="{{ route('penyelenggara.announcements.pin', $announcement) }}" class="shrink-0">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer transition">
                                {{ $announcement->is_pinned ? 'Lepas Sematan' : 'Sematkan' }}
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pengumuman yang dibuat untuk lomba Anda.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
