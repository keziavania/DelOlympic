<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Keaslian E-Sertifikat — Del Olympic</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme-config')
</head>
<body class="bg-[#FAF8F3] text-[#071952] min-h-screen flex flex-col justify-between antialiased">

    <header class="bg-white border-b border-[#8ACBD0]/45 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Del Olympic" class="h-9 w-auto">
                <span class="font-display font-bold text-[#071952]">Del Olympic</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-xs sm:text-sm font-semibold text-[#071952]/75 hover:text-[#071952] transition">
                    ← Kembali ke Beranda
                </a>
                @auth
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-[#56B6C6] hover:bg-[#42A2B2] text-[#071952] text-xs sm:text-sm font-bold transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-[#071952] hover:bg-[#05113A] text-white text-xs sm:text-sm font-semibold transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 py-12 space-y-8">
        <div class="text-center space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#8ACBD0]/35 text-[#071952] text-xs font-semibold border border-[#8ACBD0]/70">
                Verifikasi Digital Resmi
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold font-display text-[#071952]">
                Cek Keaslian E-Sertifikat
            </h1>
            <p class="text-sm text-slate-600 max-w-xl mx-auto">
                Masukkan kode E-Sertifikat (contoh: <span class="font-mono font-semibold text-[#071952]">CERT-DMSC-2026-0104</span>) atau nomor registrasi peserta untuk memastikan keabsahan sertifikat Del Olympic.
            </p>
        </div>

        <form method="GET" action="{{ route('certificates.verify') }}" class="bg-white rounded-3xl border border-[#8ACBD0]/55 shadow-sm p-4 sm:p-6">
            <label for="kode" class="block text-xs font-semibold text-[#071952] mb-2">Kode Sertifikat / Nomor Registrasi</label>
            <div class="flex flex-col sm:flex-row gap-3">
                <input id="kode"
                       name="kode"
                       type="text"
                       value="{{ $code }}"
                       required
                       placeholder="Masukkan kode sertifikat, misal CERT-DMSC-2026-0104"
                       class="flex-1 px-4 py-3 rounded-xl border border-[#8ACBD0]/60 bg-[#FAF8F3] font-mono text-sm text-[#071952] focus:outline-none focus:bg-white focus:border-[#071952] focus:ring-2 focus:ring-[#56B6C6]/25">
                <button type="submit"
                        class="px-6 py-3 rounded-xl bg-[#56B6C6] hover:bg-[#42A2B2] text-[#071952] text-sm font-bold shadow-sm transition cursor-pointer shrink-0">
                    Periksa Sertifikat
                </button>
            </div>
        </form>

        @if ($code !== '')
            @if ($registration !== null)
                <section class="bg-white rounded-3xl border-2 border-emerald-500/70 shadow-md overflow-hidden">
                    <div class="bg-emerald-50 px-6 py-4 border-b border-emerald-200/70 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 text-emerald-800">
                            <span class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold">✓</span>
                            <div>
                                <p class="text-sm font-bold">Sertifikat Resmi Terverifikasi</p>
                                <p class="text-xs text-emerald-700">Terdaftar sah dalam database panitia Del Olympic</p>
                            </div>
                        </div>
                        <span class="font-mono text-xs font-bold bg-white text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full">
                            {{ $registration->certificate_code ?: $registration->registration_number }}
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 block">Nama Penerima</span>
                            <strong class="text-slate-900 text-base">{{ $registration->user?->name ?? '—' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 block">Asal Sekolah / Institusi</span>
                            <strong class="text-slate-900">{{ $registration->user?->school_name ?: '—' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 block">Kompetisi</span>
                            <strong class="text-slate-900">{{ $registration->competition?->title ?? '—' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 block">Bidang / Cabang</span>
                            <strong class="text-blue-700">{{ $registration->branch ?: $registration->competition?->category_label }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 block">Capaian / Status Hasil</span>
                            <strong class="text-emerald-700">{{ $registration->resultLabel() }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 block">Tanggal Verifikasi</span>
                            <strong class="text-slate-800">{{ $registration->verified_at?->translatedFormat('d M Y') ?? 'Terverifikasi' }}</strong>
                        </div>
                    </div>
                </section>
            @else
                <div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center space-y-1.5">
                    <h2 class="text-base font-bold text-red-900">Kode Sertifikat Tidak Ditemukan</h2>
                    <p class="text-xs sm:text-sm text-red-700">
                        Kode <span class="font-mono font-semibold">{{ $code }}</span> tidak terdaftar atau pendaftaran belum berstatus terverifikasi. Pastikan penulisan kode sudah benar.
                    </p>
                </div>
            @endif
        @endif
    </main>

    <footer class="py-6 text-center text-xs text-[#EFE3CA]/80 border-t border-white/10 bg-[#071952]">
        © {{ date('Y') }} Del Olympic — Institut Teknologi Del
    </footer>
</body>
</html>
