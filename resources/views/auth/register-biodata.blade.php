<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lengkapi Biodata — Del Olympic</title>

    <!-- Google Fonts: Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme-config')

    <style>
        .register-card {
            box-shadow: 0 24px 60px rgba(3, 12, 42, 0.35), 0 6px 20px rgba(7, 25, 82, 0.18);
        }
    </style>
</head>

<body class="min-h-screen antialiased text-[#071952] bg-[#071952] selection:bg-[#071952] selection:text-[#EFE3CA] relative">

    @php
        $role = $draft['role'] ?? 'peserta';
        $isGoogle = ($draft['source'] ?? 'email') === 'google';
    @endphp

    <div id="biodata-stem-bg"
         class="flex min-h-screen flex-col items-center justify-center px-4 py-16 sm:px-6 lg:px-8 relative overflow-hidden"
         style="background: radial-gradient(circle at 18% 20%, rgba(26, 140, 174, 0.28) 0%, transparent 48%), radial-gradient(circle at 82% 82%, rgba(86, 182, 198, 0.22) 0%, transparent 48%), #071952;">

        <!-- Canvas Konstelasi STEM Interaktif -->
        <canvas id="biodata-stem-canvas" class="pointer-events-none absolute inset-0 w-full h-full z-0" aria-hidden="true"></canvas>

        <!-- Tombol Ganti Pilihan Peran (Frosted Dark Glass) -->
        <a href="{{ route('register') }}"
           class="fixed top-5 left-5 z-50 inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white/12 hover:bg-white/20 backdrop-blur-xl text-white text-xs sm:text-sm font-semibold shadow-lg shadow-black/20 border border-white/25 hover:border-[#8ACBD0]/70 transition-all transform hover:-translate-y-0.5 group">
            <svg class="w-4 h-4 text-[#8ACBD0] transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Ganti Pilihan Peran</span>
        </a>

        {{-- KARTU LANGKAH 2 TERPUSAT (Lengkapi Biodata) --}}
        <div class="w-full max-w-[500px] relative z-10 animate-fade-in-up">

            <div class="bg-white rounded-3xl px-7 py-8 sm:px-10 sm:py-10 register-card border border-white/80">

                    {{-- Indikator 2 Langkah --}}
                    <div class="flex items-center gap-3 mb-7">
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span class="text-sm font-medium text-slate-600">Buat Akun</span>
                        </div>
                        <div class="flex-1 h-px bg-blue-500"></div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shadow-sm shadow-blue-600/30">
                                2
                            </span>
                            <span class="text-sm font-semibold text-blue-600">
                                {{ $role === 'penyelenggara' ? 'Data Lembaga' : 'Biodata Siswa' }}
                            </span>
                        </div>
                    </div>

                    {{-- Header --}}
                    <div class="mb-5">
                        <h2 class="text-2xl sm:text-[26px] font-bold font-display text-slate-900 tracking-tight">
                            {{ $role === 'penyelenggara' ? 'Lengkapi Data Lembaga' : 'Lengkapi Biodata' }}
                        </h2>
                        <p class="text-slate-500 text-sm mt-1.5">
                            {{ $role === 'penyelenggara' ? 'Data ini digunakan untuk verifikasi lembaga oleh admin Del Olympic.' : 'Data ini digunakan untuk kartu peserta dan sertifikat.' }}
                        </p>
                    </div>

                    {{-- Status Email Pill --}}
                    @if ($isGoogle)
                        <div class="mb-6 flex items-center gap-2.5 bg-emerald-50 border border-emerald-200/80 text-emerald-800 rounded-xl px-4 py-2.5 text-xs sm:text-[13px] font-medium">
                            <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span class="truncate">{{ $draft['email'] }}</span>
                            <span class="text-emerald-600 shrink-0">• Email terverifikasi</span>
                        </div>
                    @else
                        <div class="mb-6 flex items-center gap-2.5 bg-blue-50/80 border border-blue-200/80 text-blue-800 rounded-xl px-4 py-2.5 text-xs sm:text-[13px] font-medium">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="truncate">{{ $draft['email'] }}</span>
                            <span class="text-blue-600 shrink-0">• Verifikasi setelah selesai</span>
                        </div>
                    @endif

                    {{-- Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-5 flex items-start gap-2.5 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-4 py-3 text-xs">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Form Langkah 2 --}}
                    <form id="form-register-step2"
                          method="POST"
                          action="{{ route('register.complete') }}"
                          enctype="multipart/form-data"
                          class="space-y-4"
                          novalidate>
                        @csrf

                        @if ($role === 'peserta')
                            {{-- Baris 1: Asal Sekolah & Jenjang --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="school_name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Asal Sekolah <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="school_name"
                                        name="school_name"
                                        type="text"
                                        value="{{ old('school_name') }}"
                                        required
                                        placeholder="Contoh: SMAN 1 Balige"
                                        class="input-field w-full px-4 py-3 rounded-xl border {{ $errors->has('school_name') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                </div>
                                <div>
                                    <label for="education_level" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Jenjang <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="education_level"
                                        name="education_level"
                                        required
                                        class="input-field w-full px-3.5 py-3 rounded-xl border {{ $errors->has('education_level') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-800 focus:border-blue-500 focus:bg-white transition cursor-pointer"
                                    >
                                        <option value="SD" {{ old('education_level') === 'SD' ? 'selected' : '' }}>SD / Sederajat</option>
                                        <option value="SMP" {{ old('education_level') === 'SMP' ? 'selected' : '' }}>SMP / Sederajat</option>
                                        <option value="SMA" {{ old('education_level', 'SMA') === 'SMA' ? 'selected' : '' }}>SMA / Sederajat</option>
                                        <option value="SMK" {{ old('education_level') === 'SMK' ? 'selected' : '' }}>SMK</option>
                                        <option value="Lainnya" {{ old('education_level') === 'Lainnya' ? 'selected' : '' }}>Lainnya / Mahasiswa</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Baris 2: Kelas & Jenis Kelamin --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="grade" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Kelas <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="grade"
                                        name="grade"
                                        type="text"
                                        value="{{ old('grade') }}"
                                        required
                                        placeholder="Contoh: Kelas XI"
                                        class="input-field w-full px-4 py-3 rounded-xl border {{ $errors->has('grade') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                </div>
                                <div>
                                    <label for="gender" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Jenis Kelamin <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="gender"
                                        name="gender"
                                        required
                                        class="input-field w-full px-3.5 py-3 rounded-xl border {{ $errors->has('gender') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-800 focus:border-blue-500 focus:bg-white transition cursor-pointer"
                                    >
                                        <option value="">Pilih jenis kelamin</option>
                                        <option value="Laki-laki" {{ old('gender') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('gender') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Baris 3: Kabupaten / Kota & NISN --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="city" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Kabupaten / Kota <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="city"
                                        name="city"
                                        type="text"
                                        value="{{ old('city') }}"
                                        required
                                        placeholder="Contoh: Kab. Toba"
                                        class="input-field w-full px-4 py-3 rounded-xl border {{ $errors->has('city') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                </div>
                                <div>
                                    <label for="nisn" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        NISN <span class="text-slate-400 text-xs font-normal">(Opsional)</span>
                                    </label>
                                    <input
                                        id="nisn"
                                        name="nisn"
                                        type="text"
                                        maxlength="20"
                                        value="{{ old('nisn') }}"
                                        placeholder="10 digit angka"
                                        class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                </div>
                            </div>
                        @else
                            {{-- Form Data Lembaga Penyelenggara --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="institution_name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Nama Lembaga <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="institution_name"
                                        name="institution_name"
                                        type="text"
                                        value="{{ old('institution_name') }}"
                                        required
                                        placeholder="Contoh: FITE IT Del"
                                        class="input-field w-full px-4 py-3 rounded-xl border {{ $errors->has('institution_name') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                </div>
                                <div>
                                    <label for="institution_type" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Jenis Lembaga <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="institution_type"
                                        name="institution_type"
                                        required
                                        class="input-field w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:border-blue-500 focus:bg-white transition cursor-pointer"
                                    >
                                        <option value="Perguruan Tinggi" {{ old('institution_type') === 'Perguruan Tinggi' ? 'selected' : '' }}>Perguruan Tinggi</option>
                                        <option value="Sekolah / Yayasan" {{ old('institution_type') === 'Sekolah / Yayasan' ? 'selected' : '' }}>Sekolah / Yayasan</option>
                                        <option value="Lembaga Olimpiade Resmi" {{ old('institution_type') === 'Lembaga Olimpiade Resmi' ? 'selected' : '' }}>Lembaga Olimpiade Resmi</option>
                                        <option value="Organisasi Pendidikan" {{ old('institution_type') === 'Organisasi Pendidikan' ? 'selected' : '' }}>Organisasi Pendidikan</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="position" class="block text-sm font-medium text-slate-700 mb-1.5">
                                    Jabatan Penanggung Jawab <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="position"
                                    name="position"
                                    type="text"
                                    value="{{ old('position') }}"
                                    required
                                    placeholder="Contoh: Ketua Pelaksana / Dosen Pembina"
                                    class="input-field w-full px-4 py-3 rounded-xl border {{ $errors->has('position') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                >
                            </div>

                            <div>
                                <label for="institution_address" class="block text-sm font-medium text-slate-700 mb-1.5">
                                    Alamat Kantor / Kampus <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    id="institution_address"
                                    name="institution_address"
                                    rows="2"
                                    required
                                    placeholder="Jl. Sisingamangaraja, Sitoluama, Laguboti, Toba"
                                    class="input-field w-full px-4 py-2.5 rounded-xl border {{ $errors->has('institution_address') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                >{{ old('institution_address') }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="institution_website" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Website Resmi <span class="text-slate-400 text-xs font-normal">(Opsional)</span>
                                    </label>
                                    <input
                                        id="institution_website"
                                        name="institution_website"
                                        type="url"
                                        value="{{ old('institution_website') }}"
                                        placeholder="https://del.ac.id"
                                        class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                </div>
                                <div>
                                    <label for="document_link" class="block text-sm font-medium text-slate-700 mb-1.5">
                                        Tautan SK <span class="text-slate-400 text-xs font-normal">(Opsional)</span>
                                    </label>
                                    <input
                                        id="document_link"
                                        name="document_link"
                                        type="url"
                                        value="{{ old('document_link') }}"
                                        placeholder="https://drive.google.com/..."
                                        class="input-field w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="legal_document" class="block text-sm font-medium text-slate-700 mb-1.5">
                                    Unggah Berkas Legalitas (PDF / JPG / PNG, maks. 5 MB) <span class="text-slate-400 text-xs font-normal">(Opsional)</span>
                                </label>
                                <input
                                    id="legal_document"
                                    name="legal_document"
                                    type="file"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    class="input-field w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('legal_document') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-xs sm:text-sm text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                >
                                <p class="text-[11px] text-slate-400 mt-1">Disimpan secara privat dan hanya dapat diakses oleh Admin Del Olympic.</p>
                            </div>
                        @endif

                        {{-- Nomor WhatsApp --}}
                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    required
                                    placeholder="081234567890"
                                    class="input-field w-full pl-10 pr-4 py-3 rounded-xl border {{ $errors->has('phone') ? 'border-red-400 bg-red-50/60' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white transition"
                                >
                            </div>
                        </div>

                        {{-- Tombol Kembali & Selesaikan Pendaftaran --}}
                        <div class="flex items-center gap-3 pt-3">
                            <a href="{{ route('register', ['role' => $role]) }}"
                               class="w-1/3 inline-flex items-center justify-center py-3.5 px-4 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-sm font-semibold transition">
                                Kembali
                            </a>
                            <button
                                type="submit"
                                id="btn-submit"
                                class="w-2/3 flex items-center justify-center gap-2 py-3.5 px-6 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-600/25 transition transform hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer">
                                <svg id="btn-spinner" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                                </svg>
                                <span id="btn-text">Selesaikan Pendaftaran</span>
                            </button>
                        </div>
                    </form>
                </div>

                <p class="mt-6 text-center text-xs text-white/60">
                    © {{ date('Y') }} Del Olympic — Institut Teknologi Del
                </p>
        </div>
    </div>

    <script>
        document.getElementById('form-register-step2').addEventListener('submit', function () {
            const btn = document.getElementById('btn-submit');
            const spinner = document.getElementById('btn-spinner');
            const text = document.getElementById('btn-text');

            btn.classList.add('btn-loading');
            spinner.classList.remove('hidden');
            text.textContent = 'Menyimpan...';
        });

        (function initBiodataStemConstellation() {
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const container = document.getElementById('biodata-stem-bg');
            const canvas = document.getElementById('biodata-stem-canvas');
            if (!container || !canvas) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const symbols = ['∑', 'π', '</>', '{ }', '01', '∞', 'Δ', 'E=mc²', 'λ', '∫', 'f(x)', '√x', 'H₂O'];
            let particles = [];
            let width = 0;
            let height = 0;
            let mouse = { x: -999, y: -999 };

            function setup() {
                const rect = container.getBoundingClientRect();
                if (rect.width === 0 || rect.height === 0) return;
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = rect.width;
                height = rect.height;
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const count = width < 640 ? 16 : 28;
                particles = Array.from({ length: count }, function (_, i) {
                    return {
                        x: Math.random() * width,
                        y: Math.random() * height,
                        vx: (Math.random() - 0.5) * 0.42,
                        vy: (Math.random() - 0.5) * 0.42,
                        sym: symbols[i % symbols.length],
                        size: 12 + Math.floor(Math.random() * 6),
                        alpha: 0.14 + Math.random() * 0.14
                    };
                });
            }

            function draw(move) {
                if (container.classList.contains('hidden')) return;
                ctx.clearRect(0, 0, width, height);
                for (let i = 0; i < particles.length; i++) {
                    const p = particles[i];
                    if (move) {
                        p.x += p.vx;
                        p.y += p.vy;
                        if (p.x < 12 || p.x > width - 24) p.vx *= -1;
                        if (p.y < 18 || p.y > height - 12) p.vy *= -1;
                    }
                    const dm = Math.hypot(p.x - mouse.x, p.y - mouse.y);
                    if (dm < 140) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(138, 203, 208, ${((1 - dm / 140) * 0.34).toFixed(3)})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }
                    for (let j = i + 1; j < particles.length; j++) {
                        const q = particles[j];
                        const d = Math.hypot(p.x - q.x, p.y - q.y);
                        if (d < 125) {
                            ctx.beginPath();
                            ctx.strokeStyle = `rgba(86, 182, 198, ${((1 - d / 125) * 0.14).toFixed(3)})`;
                            ctx.lineWidth = 0.8;
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(q.x, q.y);
                            ctx.stroke();
                        }
                    }
                    ctx.font = `600 ${p.size}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace`;
                    ctx.fillStyle = dm < 140
                        ? 'rgba(138, 203, 208, 0.58)'
                        : `rgba(138, 203, 208, ${p.alpha.toFixed(2)})`;
                    ctx.fillText(p.sym, p.x, p.y);
                }
            }

            function loop() {
                draw(true);
                requestAnimationFrame(loop);
            }

            container.addEventListener('mousemove', function (e) {
                const r = container.getBoundingClientRect();
                mouse.x = e.clientX - r.left;
                mouse.y = e.clientY - r.top;
            });
            container.addEventListener('mouseleave', function () {
                mouse.x = -999;
                mouse.y = -999;
            });
            window.addEventListener('resize', function () {
                setup();
                if (prefersReducedMotion) draw(false);
            });

            setup();
            if (prefersReducedMotion) {
                draw(false);
            } else {
                loop();
            }
        })();
    </script>
</body>
</html>
