@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('header_title', 'Profil & Keamanan Akun Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold font-display text-slate-900">Profil Admin</h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui nama tampilan, nomor kontak, dan kata sandi akun administrator Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" class="max-w-2xl space-y-6">
        @csrf
        @method('PUT')

        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
            <h2 class="text-base font-bold font-display text-slate-900 border-b border-slate-100 pb-3">
                Informasi Akun
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Admin</label>
                    <input id="email" type="email" value="{{ $user->email }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-sm text-slate-500">
                </div>
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Kontak (Opsional)</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0812..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold font-display text-slate-900">Ubah Kata Sandi (Opsional)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kosongkan jika tidak ingin mengubah kata sandi saat ini.</p>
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
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
