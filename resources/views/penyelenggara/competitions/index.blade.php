@extends('layouts.penyelenggara')

@section('title', 'Kelola & Ajukan Lomba')
@section('header_title', 'Kelola & Ajukan Lomba')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold font-display text-slate-900">Kelola & Ajukan Lomba</h1>
        <p class="text-sm text-slate-500 mt-1">
            Ajukan kompetisi baru, pantau persetujuan admin, publikasikan lomba, atau perbaiki pengajuan yang perlu revisi.
        </p>
    </div>

    <div class="space-y-6">
        @include('penyelenggara.partials.competitions-section')
    </div>
@endsection
