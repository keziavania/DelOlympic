@extends('layouts.penyelenggara')

@section('title', 'Detail Verifikasi Peserta')
@section('header_title', 'Detail Verifikasi Berkas & Status Peserta')

@section('content')
    @php
        $participant = $registration->user;
        $competition = $registration->competition;

        $documentItems = [
            [
                'type' => 'payment_proof',
                'title' => 'Bukti Pembayaran',
                'path' => $registration->payment_proof_path,
                'meta' => $registration->payment_submitted_at
                    ? 'Diunggah pada '.$registration->payment_submitted_at->format('d M Y, H:i')
                    : ($competition?->registration_fee === 0 ? 'Lomba gratis (tidak wajib bukti transfer)' : 'Belum diunggah peserta'),
            ],
            [
                'type' => 'student_card',
                'title' => 'Kartu Pelajar / KTM',
                'path' => $registration->student_card_path,
                'meta' => $registration->student_card_path ? 'Berkas tersedia untuk diperiksa' : 'Belum diunggah peserta',
            ],
            [
                'type' => 'recommendation_letter',
                'title' => 'Surat Rekomendasi Sekolah',
                'path' => $registration->recommendation_letter_path,
                'meta' => $registration->recommendation_letter_path ? 'Berkas tersedia untuk diperiksa' : 'Belum diunggah / opsional',
            ],
        ];
    @endphp

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('penyelenggara.participants.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-blue-600 mb-2">
                ← Kembali ke Daftar Peserta
            </a>
            <h1 class="text-2xl font-bold font-display text-slate-900">
                {{ $participant?->name ?? 'Peserta' }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Lomba: <strong class="text-slate-700">{{ $competition?->title }}</strong>
                • No. Registrasi: <strong class="font-mono text-slate-700">{{ $registration->registration_number }}</strong>
            </p>
        </div>

        <div class="shrink-0">
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $registration->statusBadgeClasses() }}">
                Status: {{ $registration->statusLabel() }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Biodata Peserta, Data Tim, & Pemeriksaan Berkas --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Biodata Peserta --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-5">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Biodata & Identitas Peserta
                </h2>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Nama Lengkap</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $participant?->name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Email</dt>
                        <dd class="text-slate-800 mt-0.5">{{ $participant?->email ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Nomor WhatsApp / Telepon</dt>
                        <dd class="text-slate-800 mt-0.5">{{ $participant?->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">NISN</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $participant?->nisn ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Asal Sekolah / Institusi</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $participant?->school_name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Jenjang & Kelas</dt>
                        <dd class="text-slate-800 mt-0.5">
                            {{ trim(($participant?->education_level ?: '—').($participant?->grade ? ' • '.$participant->grade : '')) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Jenis Kelamin</dt>
                        <dd class="text-slate-800 mt-0.5">{{ $participant?->gender ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400 font-medium">Kabupaten / Kota & Provinsi</dt>
                        <dd class="text-slate-800 mt-0.5">
                            {{ trim(($participant?->city ?: '—').($participant?->province ? ', '.$participant->province : '')) }}
                        </dd>
                    </div>
                </dl>

                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-slate-400 font-medium block">Cabang / Bidang Lomba</span>
                        <strong class="text-blue-700">{{ $registration->branch ?: $competition?->category_label }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-medium block">Biaya Lomba</span>
                        <strong class="text-slate-900">{{ $competition?->formattedFee() }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-medium block">Tanggal Mendaftar</span>
                        <strong class="text-slate-800">{{ $registration->created_at?->format('d M Y, H:i') }}</strong>
                    </div>
                </div>

                @if ($registration->team_name)
                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Data Tim</h3>
                            <span class="text-sm font-bold text-slate-900">{{ $registration->team_name }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                <span class="text-[10px] font-semibold uppercase text-blue-600 block">Ketua Tim</span>
                                <span class="font-semibold text-slate-900">{{ $participant?->name }}</span>
                                <span class="block text-[11px] text-slate-500 mt-0.5">NISN: {{ $participant?->nisn ?: '-' }}</span>
                            </div>
                            @foreach ($registration->team_members ?? [] as $idx => $member)
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <span class="text-[10px] font-semibold uppercase text-slate-400 block">Anggota {{ $idx + 2 }}</span>
                                    <span class="font-semibold text-slate-900">{{ $member['name'] ?? '-' }}</span>
                                    @if (! empty($member['nisn']))
                                        <span class="block text-[11px] text-slate-500 mt-0.5">NISN/NIM: {{ $member['nisn'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            {{-- Pemeriksaan Berkas Peserta --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-5">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Berkas Pendaftaran & Bukti Pembayaran
                </h2>

                @foreach ($documentItems as $doc)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $doc['title'] }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $doc['meta'] }}</p>
                            </div>

                            @if ($doc['path'])
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('penyelenggara.participants.document', [$registration, $doc['type']]) }}"
                                       target="_blank"
                                       class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                        Lihat Berkas
                                    </a>
                                    <a href="{{ route('penyelenggara.participants.document', [$registration, $doc['type'], 'download' => 1]) }}"
                                       class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                                        Unduh
                                    </a>
                                </div>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200/70 text-slate-600">
                                    Belum Ada Berkas
                                </span>
                            @endif
                        </div>

                        @if ($doc['path'])
                            @php
                                $ext = strtolower(pathinfo($doc['path'], PATHINFO_EXTENSION));
                            @endphp
                            @if (in_array($ext, ['jpg', 'jpeg', 'png'], true))
                                <div class="rounded-xl overflow-hidden border border-slate-200 bg-white p-2">
                                    <img src="{{ route('penyelenggara.participants.document', [$registration, $doc['type']]) }}"
                                         alt="{{ $doc['title'] }} {{ $participant?->name }}"
                                         class="max-h-72 mx-auto rounded-lg object-contain">
                                </div>
                            @elseif ($ext === 'pdf')
                                <div class="rounded-xl overflow-hidden border border-slate-200 bg-white">
                                    <iframe src="{{ route('penyelenggara.participants.document', [$registration, $doc['type']]) }}"
                                            title="Pratinjau {{ $doc['title'] }}"
                                            class="w-full h-80 border-0"></iframe>
                                </div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </section>
        </div>

        {{-- Kolom Kanan: Riwayat Catatan & Form Keputusan Penyelenggara --}}
        <div class="space-y-6">
            @if ($registration->admin_notes || $registration->verified_at)
                <div class="rounded-2xl p-5 border text-sm space-y-1.5
                    {{ $registration->status === 'terverifikasi' ? 'bg-emerald-50 border-emerald-200 text-emerald-900'
                        : ($registration->status === 'revisi' ? 'bg-orange-50 border-orange-200 text-orange-900'
                        : ($registration->status === 'ditolak' ? 'bg-red-50 border-red-200 text-red-900'
                        : 'bg-blue-50 border-blue-200 text-blue-900')) }}">
                    <p class="font-bold">
                        @if ($registration->status === 'terverifikasi')
                            Terverifikasi & Diterima
                        @elseif ($registration->status === 'revisi')
                            Catatan Perbaikan Terakhir
                        @elseif ($registration->status === 'ditolak')
                            Alasan Penolakan Tersimpan
                        @else
                            Catatan Saat Ini
                        @endif
                    </p>
                    @if ($registration->admin_notes)
                        <p class="text-xs leading-relaxed">{{ $registration->admin_notes }}</p>
                    @endif
                    @if ($registration->verified_at)
                        <p class="text-[11px] opacity-80 pt-1">
                            Diverifikasi pada {{ $registration->verified_at->format('d M Y, H:i') }}
                        </p>
                    @endif
                </div>
            @endif

            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-5">
                <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                    Keputusan Verifikasi Peserta
                </h2>

                {{-- Form 1: Terima & Verifikasi --}}
                <form method="POST" action="{{ route('penyelenggara.participants.approve', $registration) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="admin_notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Catatan untuk Peserta <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <textarea id="admin_notes"
                                  name="admin_notes"
                                  rows="2"
                                  placeholder="Contoh: Berkas lengkap. Silakan cetak kartu peserta dan gabung grup koordinasi."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:bg-white focus:border-emerald-500">{{ old('admin_notes') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                        Terima & Verifikasi Peserta
                    </button>
                </form>

                {{-- Form 2: Tolak Sementara / Minta Perbaikan Berkas --}}
                <div class="border-t border-slate-100 pt-4">
                    <form method="POST" action="{{ route('penyelenggara.participants.revise', $registration) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="revision_reason" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Alasan Perbaikan Berkas <span class="text-red-500">*</span>
                            </label>
                            <textarea id="revision_reason"
                                      name="revision_reason"
                                      rows="3"
                                      required
                                      placeholder="Tuliskan berkas apa yang kurang atau perlu diperbaiki agar peserta bisa mengunggah ulang..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:bg-white focus:border-orange-500">{{ old('revision_reason', $registration->status === 'revisi' ? $registration->admin_notes : '') }}</textarea>
                        </div>
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition cursor-pointer">
                            Tolak & Minta Perbaikan Berkas
                        </button>
                    </form>
                </div>

                {{-- Form 3: Tolak Permanen --}}
                <div class="border-t border-slate-100 pt-4">
                    <form id="form-reject-participant"
                          method="POST"
                          action="{{ route('penyelenggara.participants.reject', $registration) }}"
                          data-no-loading
                          class="space-y-3">
                        @csrf
                        <div>
                            <label for="rejection_reason" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Alasan Penolakan Pendaftaran <span class="text-red-500">*</span>
                            </label>
                            <textarea id="rejection_reason"
                                      name="rejection_reason"
                                      rows="3"
                                      required
                                      placeholder="Tuliskan alasan penolakan apabila peserta tidak memenuhi syarat lomba..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:bg-white focus:border-red-500">{{ old('rejection_reason', $registration->status === 'ditolak' ? $registration->admin_notes : '') }}</textarea>
                        </div>
                        <button type="button"
                                onclick="openRejectConfirmModal()"
                                class="w-full py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition cursor-pointer">
                            Tolak Pendaftaran
                        </button>
                    </form>
                </div>
            </section>

            {{-- Panel Input Nilai, Juara & Terbit Kode E-Sertifikat --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold font-display text-slate-900">Nilai, Juara &amp; E-Sertifikat</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Atur nilai akhir, capaian juara, dan kode E-Sertifikat untuk peserta terverifikasi.
                    </p>
                </div>

                @if ($registration->isVerified())
                    <form method="POST" action="{{ route('penyelenggara.participants.result', $registration) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="result_status" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Capaian / Status Hasil <span class="text-red-500">*</span>
                            </label>
                            <select id="result_status"
                                    name="result_status"
                                    required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:bg-white focus:border-blue-500">
                                @foreach ([
                                    'peserta' => 'Peserta Terverifikasi',
                                    'finalis' => 'Finalis Nasional',
                                    'juara_3' => 'Juara 3 (Medali Perunggu)',
                                    'juara_2' => 'Juara 2 (Medali Perak)',
                                    'juara_1' => 'Juara 1 (Medali Emas)',
                                ] as $val => $label)
                                    <option value="{{ $val }}" {{ old('result_status', $registration->result_status ?? 'peserta') === $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="score" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Skor / Nilai Akhir <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <input id="score"
                                   name="score"
                                   type="number"
                                   step="0.01"
                                   min="0"
                                   max="1000"
                                   value="{{ old('score', $registration->score) }}"
                                   placeholder="Contoh: 94.50"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:bg-white focus:border-blue-500">
                        </div>

                        <div>
                            <label for="certificate_code" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Kode E-Sertifikat <span class="text-slate-400 font-normal">(Kosongkan untuk otomatis)</span>
                            </label>
                            <input id="certificate_code"
                                   name="certificate_code"
                                   type="text"
                                   maxlength="60"
                                   value="{{ old('certificate_code', $registration->certificate_code) }}"
                                   placeholder="Otomatis: CERT-..."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-mono text-xs focus:outline-none focus:bg-white focus:border-blue-500">
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition cursor-pointer">
                            Simpan Hasil &amp; Terbitkan Sertifikat
                        </button>
                    </form>
                @else
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                        Terima &amp; verifikasi berkas peserta terlebih dahulu agar dapat menginput nilai dan menerbitkan E-Sertifikat.
                    </div>
                @endif
            </section>
        </div>
    </div>

    {{-- Modal Konfirmasi Penolakan Pendaftaran --}}
    <div id="reject-confirm-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold font-display text-slate-900">Konfirmasi Tolak Pendaftaran</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Apakah Anda yakin ingin menolak pendaftaran <strong class="text-slate-700">{{ $participant?->name }}</strong>?
                        Jika hanya ada berkas yang kurang atau buram, gunakan tombol <strong>Tolak &amp; Minta Perbaikan Berkas</strong>.
                    </p>
                </div>
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button"
                        onclick="closeRejectConfirmModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="button"
                        onclick="confirmRejectParticipant()"
                        class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold cursor-pointer">
                    Ya, Tolak Pendaftaran
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openRejectConfirmModal() {
        const reasonInput = document.getElementById('rejection_reason');
        if (!reasonInput || !reasonInput.reportValidity()) {
            return;
        }
        document.getElementById('reject-confirm-modal').classList.remove('hidden');
    }

    function closeRejectConfirmModal() {
        document.getElementById('reject-confirm-modal').classList.add('hidden');
    }

    function confirmRejectParticipant() {
        const form = document.getElementById('form-reject-participant');
        if (form) {
            form.submit();
        }
    }
</script>
@endpush
