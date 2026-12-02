<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Kata Sandi — Del Olympic</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, .font-display { font-family: 'Poppins', sans-serif; }
        .bg-campus {
            background-image: url('{{ asset('images/del-campus.jpg') }}');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="min-h-screen antialiased text-slate-800 bg-[#f4f7fc]">
    <div class="min-h-screen flex">
        <div class="hidden lg:block lg:w-1/2 xl:w-2/5 relative">
            <div class="sticky top-0 h-screen w-full bg-campus overflow-hidden flex flex-col justify-between p-10 xl:p-12 text-white">
                <div class="absolute inset-0 bg-gradient-to-br from-[#0b1c3d]/90 via-[#1660eb]/60 to-[#0b1c3d]/80"></div>
                <div></div>
                <div class="relative z-10 space-y-4 my-auto">
                    <h1 class="text-3xl xl:text-4xl font-bold font-display leading-tight">
                        Pulihkan Akses<br>Akun <span class="text-blue-300">Del Olympic</span>
                    </h1>
                    <p class="text-blue-100/90 text-base leading-relaxed max-w-sm">
                        Masukkan alamat email terdaftar Anda untuk menerima tautan pengaturan ulang kata sandi yang aman.
                    </p>
                </div>
                <div class="relative z-10 text-blue-200/70 text-xs">
                    © {{ date('Y') }} Del Olympic — Institut Teknologi Del
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 xl:w-3/5 flex items-center justify-center min-h-screen px-4 py-10 sm:px-8">
            <div class="w-full max-w-[440px]">
                <div class="mb-4">
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-500 hover:text-blue-600 transition">
                        ← Kembali ke Halaman Masuk
                    </a>
                </div>

                <div class="bg-white rounded-3xl px-7 py-8 sm:px-9 sm:py-9 shadow-xl border border-slate-100">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold font-display text-slate-900">Lupa Kata Sandi?</h2>
                        <p class="mt-1.5 text-sm text-slate-500">
                            Kami akan mengirimkan tautan atur ulang kata sandi ke email akun Anda.
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3 text-xs sm:text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-5 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-xs sm:text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="nama@gmail.com"
                                   class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-slate-200 bg-slate-50/80' }} text-sm focus:outline-none focus:border-blue-500 focus:bg-white">
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full py-3.5 px-6 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition cursor-pointer">
                            Kirim Tautan Reset Kata Sandi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
