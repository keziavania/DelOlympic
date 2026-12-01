@extends('layouts.admin')

@section('title', 'Detail Akun Penyelenggara')
@section('header_title', 'Detail Verifikasi Penyelenggara')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.organizers.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-blue-600 mb-2">
                ← Kembali ke Daftar Penyelenggara
            </a>
            <h1 class="text-2xl font-bold font-display text-slate-900">
                {{ $organizer->institution_name ?: $organizer->name }}
            </h1>
        </div>

        <div>
            @if ($organizer->status_akun === 'aktif')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                    Status: Disetujui
                </span>
            @elseif ($organizer->status_akun === 'ditolak')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                    Status: Ditolak
                </span>
            @else
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                    Status: Menunggu Persetujuan
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Data Institusi, Penanggung Jawab, Kontak & Berkas Legalitas --}}
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-5">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Data Institusi & Penanggung Jawab
                </h2>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Nama Institusi / Organisasi</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $organizer->institution_name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Jenis Lembaga</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $organizer->institution_type ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Nama Penanggung Jawab</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $organizer->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Jabatan</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $organizer->position ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Email</dt>
                        <dd class="text-slate-800 mt-0.5">{{ $organizer->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Telepon / WhatsApp</dt>
                        <dd class="text-slate-800 mt-0.5">{{ $organizer->phone ?: ($organizer->institution_phone ?: '—') }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-slate-400 font-medium">Alamat Institusi</dt>
                        <dd class="text-slate-800 mt-0.5">{{ $organizer->institution_address ?: '—' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-slate-400 font-medium">Website Resmi</dt>
                        <dd class="mt-0.5">
                            @if ($organizer->institution_website)
                                <a href="{{ $organizer->institution_website }}" target="_blank" rel="noopener noreferrer"
                                   class="text-blue-600 hover:underline break-all">
                                    {{ $organizer->institution_website }}
                                </a>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Berkas Legalitas Penyelenggara
                </h2>

                @if ($organizer->legal_document_path)
                    @php
                        $ext = strtolower(pathinfo($organizer->legal_document_path, PATHINFO_EXTENSION));
                    @endphp
                    <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ basename($organizer->legal_document_path) }}</p>
                            <p class="text-xs text-slate-500">Tersimpan di storage privat (dilindungi otorisasi admin)</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.organizers.document', $organizer) }}" target="_blank"
                               class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                Lihat Berkas
                            </a>
                            <a href="{{ route('admin.organizers.document', [$organizer, 'download' => 1]) }}"
                               class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                                Unduh
                            </a>
                        </div>
                    </div>

                    @if (in_array($ext, ['jpg', 'jpeg', 'png'], true))
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50 p-2">
                            <img src="{{ route('admin.organizers.document', $organizer) }}"
                                 alt="Berkas Legalitas {{ $organizer->institution_name }}"
                                 class="max-h-96 mx-auto rounded-lg object-contain">
                        </div>
                    @endif
                @elseif ($organizer->document_link)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500">Tautan Berkas SK / Legalitas</p>
                            <a href="{{ $organizer->document_link }}" target="_blank" rel="noopener noreferrer"
                               class="text-sm font-semibold text-blue-600 hover:underline break-all">
                                {{ $organizer->document_link }}
                            </a>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-slate-500">Penyelenggara belum mengunggah berkas legalitas atau tautan SK.</p>
                @endif
            </section>
        </div>

        {{-- Kolom Kanan: Keputusan Admin --}}
        <div class="space-y-6">
            @if ($organizer->status_akun === 'ditolak' && $organizer->rejection_reason)
                <div class="bg-red-50 border border-red-200 rounded-2xl p-5 text-sm text-red-900 space-y-1.5">
                    <p class="font-bold text-red-800">Alasan Penolakan Tersimpan</p>
                    <p class="text-xs leading-relaxed">{{ $organizer->rejection_reason }}</p>
                    @if ($organizer->verifier || $organizer->verified_at)
                        <p class="text-[11px] text-red-700/80 pt-1">
                            Diputuskan oleh {{ $organizer->verifier?->name ?? 'Admin' }}
                            @if ($organizer->verified_at)
                                pada {{ $organizer->verified_at->format('d M Y, H:i') }}
                            @endif
                        </p>
                    @endif
                </div>
            @elseif ($organizer->status_akun === 'aktif' && $organizer->verified_at)
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 text-sm text-emerald-900 space-y-1">
                    <p class="font-bold text-emerald-800">Akun Telah Disetujui</p>
                    <p class="text-xs text-emerald-700">
                        Diverifikasi oleh {{ $organizer->verifier?->name ?? 'Admin' }} pada {{ $organizer->verified_at->format('d M Y, H:i') }}.
                    </p>
                </div>
            @endif

            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-5">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Keputusan Verifikasi
                </h2>

                <form method="POST" action="{{ route('admin.organizers.approve', $organizer) }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                        Setujui Akun Penyelenggara
                    </button>
                </form>

                <div class="border-t border-slate-100 pt-4">
                    <form method="POST" action="{{ route('admin.organizers.reject', $organizer) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="rejection_reason" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Alasan Penolakan <span class="text-red-500">*</span>
                            </label>
                            <textarea id="rejection_reason"
                                      name="rejection_reason"
                                      rows="4"
                                      required
                                      placeholder="Tuliskan alasan penolakan agar penyelenggara dapat memperbaiki data dan mendaftar ulang..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:bg-white focus:border-red-500">{{ old('rejection_reason', $organizer->rejection_reason) }}</textarea>
                        </div>
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition cursor-pointer">
                            Tolak Akun Penyelenggara
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
