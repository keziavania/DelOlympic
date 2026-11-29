<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Email — Del Olympic</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Poppins', sans-serif; }
        .bg-campus {
            background-image: url('{{ asset('images/del-campus.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .verify-card {
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.07), 0 4px 16px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>

<body class="min-h-screen antialiased text-slate-800 bg-[#f8fafc]">
    <div class="min-h-screen flex relative">

        {{-- SISI KIRI --}}
        <div class="hidden lg:block lg:w-[42%] relative">
            <div class="sticky top-0 h-screen w-full bg-campus overflow-hidden flex flex-col justify-between p-10 xl:p-14 text-white">
                <div class="absolute inset-0 bg-gradient-to-br from-[#0b1c3d]/90 via-[#1660eb]/55 to-[#0b1c3d]/85 pointer-events-none"></div>
                <div></div>
                <div class="relative z-10 space-y-4 my-auto">
                    <h1 class="text-3xl xl:text-4xl font-bold font-display leading-tight">
                        Satu Langkah Lagi<br>
                        di <span class="text-blue-300">Del Olympic</span>
                    </h1>
                    <p class="text-blue-100/90 text-base leading-relaxed max-w-sm">
                        Pastikan email asli Anda terverifikasi agar tidak ketinggalan jadwal lomba, kartu peserta, dan sertifikat resmi.
                    </p>
                </div>
                <div class="relative z-10 text-blue-200/75 text-xs">
                    © {{ date('Y') }} Del Olympic — Institut Teknologi Del
                </div>
            </div>
        </div>

        {{-- SISI KANAN --}}
        <div class="w-full lg:w-[58%] flex flex-col items-center justify-center min-h-screen px-4 py-10 sm:px-8">
            <div class="w-full max-w-[460px]">
                <div class="bg-white rounded-3xl px-7 py-9 sm:px-10 sm:py-10 verify-card border border-slate-100 text-center">

                    <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <h2 class="text-2xl font-bold font-display text-slate-900">
                        Verifikasi Email Anda
                    </h2>
                    <p class="mt-2.5 text-sm text-slate-500 leading-relaxed">
                        Kami telah mengirimkan link verifikasi ke email asli Anda:
                    </p>

                    <div class="mt-3 mb-5 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800">
                        {{ $user->email }}
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed mb-6">
                        Silakan buka kotak masuk (atau folder <strong>Spam</strong>) lalu klik tombol <strong>Verifikasi Alamat Email</strong> untuk mengaktifkan akun Anda.
                    </p>

                    @if (session('success'))
                        <div class="mb-5 text-left flex items-start gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3 text-xs leading-relaxed">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-5 text-left flex items-start gap-2.5 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-4 py-3 text-xs leading-relaxed">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="space-y-3">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-3.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition cursor-pointer">
                                Kirim Ulang Email Verifikasi
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-3 px-6 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 text-sm font-semibold transition cursor-pointer">
                                Keluar &amp; Ganti Email
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
