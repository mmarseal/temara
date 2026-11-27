@extends('layouts.app')

@section('title', 'Profil Lansia')
@section('heading', 'Profil Lansia')
@section('subheading', 'Kelola informasi dan kondisi kesehatan lansia yang Anda dampingi.')

@php
    $settings = [['Anggota Keluarga', 'family'], ['Tentang TEMARA', 'about'], ['Bantuan dan Panduan', 'help']];
    $isEditing = $elder !== null;
    $elderName = old('name', $elder?->name ?? '');
    $initials = collect(explode(' ', $elderName))->filter()->map(fn ($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('');
@endphp

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        @if ($isEditing)
        <div class="card flex items-center gap-5">
            <span class="flex size-20 shrink-0 items-center justify-center rounded-full bg-brand-soft text-2xl font-bold text-brand sm:size-24">{{ $initials }}</span>
            <div>
                <h2 class="text-xl font-bold">{{ $elder->name }}</h2>
                <p class="text-sm text-muted">Profil lansia &bull; Data dikelola oleh keluarga</p>
            </div>
        </div>
        @endif

        <div class="card">
            <h3 class="card-title">{{ $isEditing ? 'Ubah profil lansia' : 'Buat profil lansia' }}</h3>
            <form method="POST" action="{{ $isEditing ? route('elder.update') : route('elder.store') }}" class="mt-5 grid gap-5 sm:grid-cols-2">
                @csrf
                @if ($isEditing) @method('PUT') @endif
                @error('profile')<p class="error-text sm:col-span-2">{{ $message }}</p>@enderror
                <div class="sm:col-span-2">
                    <label for="name" class="label">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $elder?->name ?? '') }}" class="input">
                    @error('name')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="age" class="label">Usia</label>
                    <input id="age" name="age" type="number" min="0" max="255" value="{{ old('age', $elder?->age ?? '') }}" class="input">
                    @error('age')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="health_condition" class="label">Kondisi kesehatan</label>
                    <input id="health_condition" name="health_condition" type="text" value="{{ old('health_condition', $elder?->health_condition ?? '') }}" class="input">
                    @error('health_condition')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn-primary">{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Profil' }}</button>
                </div>
            </form>
        </div>

        @if ($isEditing)
        <div class="card self-start">
            <h3 class="card-title">Ringkasan Kesehatan Lansia</h3>
            <div class="mt-5 space-y-5">
                <div class="rounded-xl bg-page p-4"><p class="text-xs text-muted">Usia</p><p class="mt-1 text-xl font-bold">{{ $elder->age }} tahun</p></div>
                <div class="rounded-xl bg-warn-soft p-4"><p class="text-xs text-warn">Kondisi kesehatan</p><p class="mt-1 text-xl font-bold text-warn">{{ $elder->health_condition ?: 'Belum diisi' }}</p></div>
                <p class="text-xs leading-relaxed text-muted">Informasi ini digunakan sebagai catatan keluarga, bukan pengganti rekam medis atau saran tenaga kesehatan.</p>
            </div>
        </div>
        @endif
    </div>

    <div class="card self-start">
        <h3 class="card-title">Pengaturan &amp; Bantuan</h3>
        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            @foreach ($settings as [$label, $to])
                <a href="{{ route($to) }}" class="flex items-center justify-between rounded-xl border border-line px-4 py-3 text-sm font-bold hover:bg-page">{{ $label }} <span class="text-muted">&rsaquo;</span></a>
            @endforeach
        </div>
    </div>
</div>
@endsection
