{{-- Daftar Pengajuan Lomba Milik Penyelenggara --}}
<section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
    <div class="border-b border-slate-100 pb-3">
        <h2 class="text-base font-bold font-display text-slate-900">Pengajuan & Event Lomba Saya</h2>
        <p class="text-xs text-slate-500 mt-0.5">Pantau persetujuan admin, publikasikan lomba, atau periksa pendaftar pada tiap lomba.</p>
    </div>

    @forelse ($competitions as $competition)
        <div class="p-4 rounded-xl border border-slate-200/90 space-y-3 hover:border-slate-300 transition">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-bold text-slate-900">{{ $competition->title }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                            {{ $competition->approval_status === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($competition->approval_status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ $competition->approvalStatusLabel() }}
                        </span>
                        @if ($competition->is_published)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-700">
                                Terpublikasi
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $competition->category_label }}
                        • Kuota: {{ $competition->quota }}
                        • {{ $competition->formattedFee() }}
                        • Pendaftar: <strong class="text-slate-700">{{ $competition->registrations_count ?? $competition->registrations()->count() }}</strong>
                        @if (($competition->pending_verifications_count ?? 0) > 0)
                            <span class="text-amber-700 font-semibold">({{ $competition->pending_verifications_count }} menunggu verifikasi)</span>
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('penyelenggara.participants.index', ['lomba' => $competition->slug]) }}"
                       class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                        Kelola Peserta
                    </a>

                    @if ($competition->approval_status === 'disetujui' && ! $competition->is_published)
                        <form method="POST" action="{{ route('penyelenggara.competitions.publish', $competition) }}">
                            @csrf
                            <button type="submit"
                                    class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer transition">
                                Publikasikan Lomba
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($competition->approval_status === 'disetujui')
                <details class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                    <summary class="text-xs font-semibold text-slate-700 hover:text-blue-700 cursor-pointer">
                        Atur Jadwal, Lokasi Ujian, Link Grup &amp; CBT
                    </summary>
                    <form method="POST"
                          action="{{ route('penyelenggara.competitions.schedule.update', $competition) }}"
                          class="mt-3 space-y-3">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Pendaftaran</label>
                                <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                    <option value="buka" {{ $competition->status === 'buka' ? 'selected' : '' }}>Pendaftaran Dibuka</option>
                                    <option value="segera" {{ $competition->status === 'segera' ? 'selected' : '' }}>Segera Dibuka</option>
                                    <option value="tutup" {{ $competition->status === 'tutup' ? 'selected' : '' }}>Ditutup</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Mulai Pendaftaran</label>
                                <input type="date" name="registration_start" value="{{ $competition->registration_start?->format('Y-m-d') }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Batas Pendaftaran</label>
                                <input type="date" name="registration_end" value="{{ $competition->registration_end?->format('Y-m-d') }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Technical Meeting</label>
                                <input type="date" name="technical_meeting_date" value="{{ $competition->technical_meeting_date?->format('Y-m-d') }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Penyisihan</label>
                                <input type="date" name="event_date" value="{{ $competition->event_date?->format('Y-m-d') }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Final</label>
                                <input type="date" name="final_date" value="{{ $competition->final_date?->format('Y-m-d') }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Lokasi / Gedung Ujian</label>
                                <input type="text" name="venue_name" value="{{ $competition->venue_name }}" placeholder="Contoh: Auditorium GD 5 Kampus IT Del"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ringkasan Total Hadiah</label>
                                <input type="text" name="total_prize_summary" value="{{ $competition->total_prize_summary }}" placeholder="Contoh: Rp 25.000.000 + Beasiswa"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Link Grup Koordinasi (WA / Telegram)</label>
                                <input type="url" name="group_link" value="{{ $competition->group_link }}" placeholder="https://chat.whatsapp.com/..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Link Ujian CBT / Pengumpulan Karya</label>
                                <input type="url" name="exam_link" value="{{ $competition->exam_link }}" placeholder="https://cbt.delolympic.id/..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Alamat Lengkap Lokasi</label>
                                <input type="text" name="venue_address" value="{{ $competition->venue_address }}" placeholder="Jl. Sisingamangaraja, Sitoluama, Laguboti"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Narahubung (Contact Person)</label>
                                <input type="text" name="contact_person" value="{{ $competition->contact_person }}" placeholder="Panitia — +62 812-xxxx-xxxx"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                        </div>

                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer transition">
                            Simpan Jadwal &amp; Pengaturan Lomba
                        </button>
                    </form>
                </details>
            @endif

            @if ($competition->approval_status === 'ditolak')
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-xs text-red-900">
                    <p class="font-bold">Catatan Revisi Admin:</p>
                    <p class="mt-0.5">{{ $competition->revision_notes }}</p>
                </div>

                <details class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                    <summary class="text-xs font-semibold text-blue-700 cursor-pointer">
                        Perbaiki & Ajukan Ulang Lomba Ini
                    </summary>
                    <form method="POST"
                          action="{{ route('penyelenggara.competitions.update', $competition) }}"
                          enctype="multipart/form-data"
                          class="mt-3 space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <input type="text" name="title" value="{{ $competition->title }}" required placeholder="Judul Lomba"
                                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            <input type="number" name="quota" value="{{ $competition->quota }}" required min="1" placeholder="Kuota"
                                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            <input type="number" name="registration_fee" value="{{ $competition->registration_fee }}" required min="0" placeholder="Biaya"
                                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Proposal Perbaikan (PDF / DOC / DOCX / JPG / PNG, Opsional)</label>
                            <input type="file" name="proposal" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                   class="block w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                        </div>
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer transition">
                            Ajukan Ulang ke Admin
                        </button>
                    </form>
                </details>
            @endif
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada pengajuan lomba. Ajukan lomba baru di bawah ini.</p>
    @endforelse
</section>

{{-- Form Pengajuan Lomba Baru --}}
<section id="form-ajukan-lomba" class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
    <div class="border-b border-slate-100 pb-3">
        <h2 class="text-base font-bold font-display text-slate-900">Ajukan Lomba Baru</h2>
        <p class="text-xs text-slate-500 mt-0.5">Pengajuan lomba akan diperiksa oleh admin sebelum dapat dipublikasikan ke peserta.</p>
    </div>

    <form method="POST" action="{{ route('penyelenggara.competitions.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Lomba *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="Contoh: Del Mathematics and Science Competition 2026"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Kepesertaan *</label>
                <select name="participation_type" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-blue-500">
                    <option value="individu" {{ old('participation_type') === 'individu' ? 'selected' : '' }}>Individu</option>
                    <option value="tim" {{ old('participation_type') === 'tim' ? 'selected' : '' }}>Tim</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenjang (minimal pilih 1) *</label>
                <div class="flex flex-wrap gap-3 text-xs pt-1.5">
                    @foreach (['SD', 'SMP', 'SMA', 'SMK', 'Lainnya'] as $lvl)
                        <label class="inline-flex items-center gap-1">
                            <input type="checkbox" name="education_levels[]" value="{{ $lvl }}" {{ in_array($lvl, old('education_levels', ['SMA']), true) ? 'checked' : '' }}>
                            <span>{{ $lvl }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Pendaftaran (Rp) *</label>
                <input type="number" name="registration_fee" value="{{ old('registration_fee', 50000) }}" min="0" required
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota Peserta *</label>
                <input type="number" name="quota" value="{{ old('quota', 200) }}" min="1" required
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div>
            <label for="proposal_file" class="block text-xs font-semibold text-slate-700 mb-1">
                Proposal (Unggah Dokumen PDF / DOC / DOCX / JPG / PNG, maks. 5 MB) *
            </label>
            <input type="file"
                   id="proposal_file"
                   name="proposal"
                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                   required
                   class="block w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 bg-slate-50">
            <p class="text-[11px] text-slate-400 mt-1">Dokumen proposal akan diperiksa oleh Admin Del Olympic sebelum lomba disetujui.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mulai Pendaftaran</label>
                <input type="date" name="registration_start" value="{{ old('registration_start') }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Pendaftaran</label>
                <input type="date" name="registration_end" value="{{ old('registration_end') }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pelaksanaan</label>
                <input type="date" name="event_date" value="{{ old('event_date') }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi / Gedung Ujian</label>
                <input type="text" name="venue_name" value="{{ old('venue_name') }}" placeholder="Kampus IT Del, Sitoluama"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Narahubung (Contact Person)</label>
                <input type="text" name="contact_person" value="{{ old('contact_person') }}" placeholder="Panitia — +62 812-xxxx-xxxx"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer transition">
            Kirim Pengajuan Lomba
        </button>
    </form>
</section>
