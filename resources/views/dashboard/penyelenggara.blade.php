<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Penyelenggara — Del Olympic</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen font-['Inter'] text-slate-900">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-auto">
                <div>
                    <span class="text-sm font-semibold text-slate-900">Del Olympic</span>
                    <span class="ml-2 text-xs bg-purple-100 text-purple-700 font-semibold px-2 py-0.5 rounded-full">Penyelenggara</span>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium inline-flex items-center gap-1 hover:underline">
                    <span>Lihat Beranda</span>
                </a>
                <span class="text-sm text-slate-600">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-sm text-red-600 hover:text-red-700 font-semibold hover:underline transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold font-['Poppins'] text-slate-900">Dashboard Penyelenggara</h1>
            <p class="text-slate-500 text-sm mt-1">Selamat datang kembali, <strong>{{ $user->name }}</strong>!</p>
        </div>

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Notifikasi Keputusan Admin --}}
        @if ($notifications->isNotEmpty())
            <section class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold font-['Poppins'] text-slate-900">Notifikasi dari Admin</h2>
                    @if ($notifications->whereNull('read_at')->isNotEmpty())
                        <form method="POST" action="{{ route('penyelenggara.notifications.read') }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-blue-600 hover:underline cursor-pointer">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>
                <div class="space-y-2.5">
                    @foreach ($notifications as $notification)
                        @php
                            $data = $notification->data;
                            $isRejected = ($data['status'] ?? '') === 'ditolak';
                        @endphp
                        <div class="p-3.5 rounded-xl border text-xs {{ $isRejected ? 'bg-red-50 border-red-200 text-red-900' : 'bg-emerald-50 border-emerald-200 text-emerald-900' }}">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-bold">{{ $data['title'] ?? 'Notifikasi' }}</p>
                                <span class="text-[11px] opacity-75">{{ $notification->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="mt-1">{{ $data['message'] ?? '' }}</p>
                            @if (! empty($data['reason']))
                                <p class="mt-1.5 font-semibold">Alasan / Catatan Revisi: {{ $data['reason'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Daftar Pengajuan Lomba Milik Penyelenggara --}}
        <section class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold font-['Poppins'] text-slate-900">Pengajuan & Event Lomba Saya</h2>

            @forelse ($competitions as $competition)
                <div class="p-4 rounded-xl border border-slate-200 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $competition->title }}</h3>
                            <p class="text-xs text-slate-500">
                                {{ $competition->category_label }} • Kuota: {{ $competition->quota }} • {{ $competition->formattedFee() }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $competition->approval_status === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($competition->approval_status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $competition->approvalStatusLabel() }}
                            </span>

                            @if ($competition->approval_status === 'disetujui' && ! $competition->is_published)
                                <form method="POST" action="{{ route('penyelenggara.competitions.publish', $competition) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                                        Publikasikan Lomba
                                    </button>
                                </form>
                            @elseif ($competition->is_published)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    Terpublikasi
                                </span>
                            @endif
                        </div>
                    </div>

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
                                           class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs">
                                    <input type="number" name="quota" value="{{ $competition->quota }}" required min="1" placeholder="Kuota"
                                           class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs">
                                    <input type="number" name="registration_fee" value="{{ $competition->registration_fee }}" required min="0" placeholder="Biaya"
                                           class="px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs">
                                </div>
                                <textarea name="description" rows="3" required placeholder="Deskripsi / Proposal Lomba"
                                          class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs">{{ $competition->description }}</textarea>
                                <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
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
        <section class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold font-['Poppins'] text-slate-900">Ajukan Lomba Baru</h2>
            <form method="POST" action="{{ route('penyelenggara.competitions.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Lomba *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Singkat *</label>
                        <input type="text" name="short_title" value="{{ old('short_title') }}" required
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Kategori *</label>
                        <input type="text" name="category" value="{{ old('category', 'sains') }}" required
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Label Kategori *</label>
                        <input type="text" name="category_label" value="{{ old('category_label', 'Matematika & Sains') }}" required
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Kepesertaan *</label>
                        <select name="participation_type" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                            <option value="individu">Individu</option>
                            <option value="tim">Tim</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenjang (minimal pilih 1) *</label>
                        <div class="flex flex-wrap gap-3 text-xs pt-1.5">
                            @foreach (['SD', 'SMP', 'SMA', 'SMK', 'Lainnya'] as $lvl)
                                <label class="inline-flex items-center gap-1">
                                    <input type="checkbox" name="education_levels[]" value="{{ $lvl }}" {{ $lvl === 'SMA' ? 'checked' : '' }}>
                                    <span>{{ $lvl }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Pendaftaran (Rp) *</label>
                        <input type="number" name="registration_fee" value="{{ old('registration_fee', 50000) }}" min="0" required
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota Peserta *</label>
                        <input type="number" name="quota" value="{{ old('quota', 200) }}" min="1" required
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Proposal / Deskripsi Lomba (min. 20 karakter) *</label>
                    <textarea name="description" rows="3" required
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cabang Lomba (1 per baris)</label>
                        <textarea name="branches_text" rows="2" placeholder="Matematika&#10;Fisika"
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">{{ old('branches_text') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Persyaratan (1 per baris)</label>
                        <textarea name="requirements_text" rows="2" placeholder="Siswa aktif&#10;Kartu pelajar"
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">{{ old('requirements_text') }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tautan Juknis (Opsional)</label>
                        <input type="url" name="guidebook_url" value="{{ old('guidebook_url') }}" placeholder="https://..."
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Dokumen Juknis (PDF/JPG/PNG, Opsional)</label>
                        <input type="file" name="juknis" accept=".pdf,.jpg,.jpeg,.png"
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer">
                    Kirim Pengajuan Lomba
                </button>
            </form>
        </section>
    </main>
</body>
</html>
