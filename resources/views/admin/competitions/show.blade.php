@extends('layouts.admin')

@section('title', 'Detail Pengajuan Lomba')
@section('header_title', 'Detail Pengajuan Lomba')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.competitions.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-blue-600 mb-2">
                ← Kembali ke Daftar Pengajuan Lomba
            </a>
            <h1 class="text-2xl font-bold font-display text-slate-900">{{ $competition->title }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                Diajukan oleh <strong class="text-slate-700">{{ $competition->organizer }}</strong>
                @if ($competition->submitter)
                    ({{ $competition->submitter->email }})
                @endif
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if ($competition->approval_status === 'disetujui')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                    Disetujui
                </span>
            @elseif ($competition->approval_status === 'ditolak')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                    Ditolak
                </span>
            @else
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                    Menunggu Persetujuan
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Proposal, Cabang, Kuota, Biaya, Persyaratan, Juknis --}}
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Proposal & Deskripsi Lomba
                </h2>
                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $competition->description }}</p>

                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-slate-100 text-sm">
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Kategori</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $competition->category_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Jenjang</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $competition->education_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Kuota</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ number_format($competition->quota) }} peserta</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Biaya Pendaftaran</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $competition->formattedFee() }}</dd>
                    </div>
                </dl>
            </section>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6">
                    <h3 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3 mb-3">
                        Cabang Lomba
                    </h3>
                    @if (! empty($competition->branches))
                        <ul class="list-disc list-inside space-y-1.5 text-sm text-slate-700">
                            @foreach ($competition->branches as $branch)
                                <li>{{ $branch }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-slate-400">Tidak ada cabang lomba terpisah.</p>
                    @endif
                </section>

                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6">
                    <h3 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3 mb-3">
                        Persyaratan Lomba
                    </h3>
                    @if (! empty($competition->requirements))
                        <ul class="list-disc list-inside space-y-1.5 text-sm text-slate-700">
                            @foreach ($competition->requirements as $req)
                                <li>{{ $req }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-slate-400">Belum ada persyaratan khusus yang dicantumkan.</p>
                    @endif
                </section>
            </div>

            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-3">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Dokumen Juknis
                </h2>

                @if ($competition->juknis_path)
                    <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ basename($competition->juknis_path) }}</p>
                            <p class="text-xs text-slate-500">Dokumen juknis privat</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.competitions.juknis', $competition) }}" target="_blank"
                               class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                Lihat Juknis
                            </a>
                            <a href="{{ route('admin.competitions.juknis', [$competition, 'download' => 1]) }}"
                               class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                                Unduh
                            </a>
                        </div>
                    </div>
                @elseif ($competition->guidebook_url)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <p class="text-xs text-slate-500">Tautan Juknis / Guidebook</p>
                        <a href="{{ $competition->guidebook_url }}" target="_blank" rel="noopener noreferrer"
                           class="text-sm font-semibold text-blue-600 hover:underline break-all">
                            {{ $competition->guidebook_url }}
                        </a>
                    </div>
                @else
                    <p class="text-sm text-slate-500">Penyelenggara belum melampirkan dokumen juknis.</p>
                @endif
            </section>
        </div>

        {{-- Kolom Kanan: Riwayat Keputusan & Form Setujui / Tolak --}}
        <div class="space-y-6">
            @if ($competition->reviewed_at || $competition->reviewer || $competition->revision_notes)
                <div class="rounded-2xl p-5 border text-sm space-y-1.5 {{ $competition->approval_status === 'ditolak' ? 'bg-red-50 border-red-200 text-red-900' : 'bg-emerald-50 border-emerald-200 text-emerald-900' }}">
                    <p class="font-bold">
                        {{ $competition->approval_status === 'ditolak' ? 'Catatan Revisi Admin' : 'Riwayat Persetujuan' }}
                    </p>
                    @if ($competition->revision_notes)
                        <p class="text-xs leading-relaxed">{{ $competition->revision_notes }}</p>
                    @endif
                    <p class="text-[11px] opacity-80 pt-1">
                        Diputuskan oleh: <strong>{{ $competition->reviewer?->name ?? 'Admin' }}</strong>
                        @if ($competition->reviewed_at)
                            • {{ $competition->reviewed_at->format('d M Y, H:i') }}
                        @endif
                    </p>
                </div>
            @endif

            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-5">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Keputusan Verifikasi Lomba
                </h2>

                <form method="POST" action="{{ route('admin.competitions.approve', $competition) }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                        Setujui Pengajuan Lomba
                    </button>
                </form>

                <div class="border-t border-slate-100 pt-4">
                    <form method="POST" action="{{ route('admin.competitions.reject', $competition) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="revision_notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Catatan Revisi / Alasan Penolakan <span class="text-red-500">*</span>
                            </label>
                            <textarea id="revision_notes"
                                      name="revision_notes"
                                      rows="4"
                                      required
                                      placeholder="Tuliskan catatan revisi agar penyelenggara dapat memperbaiki dan mengajukan ulang lomba..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:bg-white focus:border-red-500">{{ old('revision_notes', $competition->revision_notes) }}</textarea>
                        </div>
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition cursor-pointer">
                            Tolak & Minta Revisi
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
