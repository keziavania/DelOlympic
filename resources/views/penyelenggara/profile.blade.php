@extends('layouts.penyelenggara')

@section('title', 'Profil Penyelenggara')
@section('header_title', 'Profil Lembaga & Keamanan Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold font-display text-slate-900">Profil Penyelenggara</h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi penanggung jawab, data lembaga, dan kata sandi akun penyelenggara Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('penyelenggara.profile.update') }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
            <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                Data Penanggung Jawab &amp; Lembaga
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Penanggung Jawab *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Akun</label>
                    <input id="email" type="email" value="{{ $user->email }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-sm text-slate-500">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor WhatsApp / Telepon *</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="position" class="block text-xs font-semibold text-slate-700 mb-1.5">Jabatan *</label>
                    <input id="position" name="position" type="text" value="{{ old('position', $user->position) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="institution_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lembaga / Institusi *</label>
                    <input id="institution_name" name="institution_name" type="text" value="{{ old('institution_name', $user->institution_name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="institution_type" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Lembaga *</label>
                    <select id="institution_type" name="institution_type" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-blue-500">
                        @foreach (['Perguruan Tinggi', 'Sekolah / Yayasan', 'Lembaga Olimpiade Resmi', 'Organisasi Pendidikan'] as $type)
                            <option value="{{ $type }}" {{ old('institution_type', $user->institution_type) === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="institution_address" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Kantor / Kampus *</label>
                <textarea id="institution_address" name="institution_address" rows="2" required
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">{{ old('institution_address', $user->institution_address) }}</textarea>
            </div>

            <div>
                <label for="institution_website" class="block text-xs font-semibold text-slate-700 mb-1.5">Website Resmi (Opsional)</label>
                <input id="institution_website" name="institution_website" type="url" value="{{ old('institution_website', $user->institution_website) }}" placeholder="https://..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold font-display text-slate-900">Ubah Kata Sandi (Opsional)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kosongkan seluruh kolom di bawah ini jika tidak ingin mengganti kata sandi.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                    <input id="current_password" name="current_password" type="password"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="new_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                    <input id="new_password" name="new_password" type="password" placeholder="Min. 8 karakter"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="new_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Ulangi Kata Sandi Baru</label>
                    <input id="new_password_confirmation" name="new_password_confirmation" type="password"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                Simpan Perubahan Profil
            </button>
        </div>
    </form>
@endsection
