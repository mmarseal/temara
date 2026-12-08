@extends('layouts.app')

@section('title', 'Profil Lansia')
@section('heading', 'Profil Lansia')
@section('subheading', 'Kelola informasi dan kondisi kesehatan lansia yang Anda dampingi.')

@php
    $isEditing = $elder !== null;
    $elderName = old('name', $elder?->name ?? '');
    $initials = collect(explode(' ', $elderName))->filter()->map(fn ($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('');
@endphp

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    @if ($isEditing)
    <section class="card grid grid-cols-[5rem_minmax(0,1fr)] items-center gap-x-4 gap-y-5 sm:grid-cols-[6rem_minmax(0,1fr)] sm:gap-x-5 xl:grid-cols-[6rem_minmax(18rem,1.2fr)_minmax(24rem,1fr)]" aria-labelledby="elder-overview-title">
        <span class="flex size-20 shrink-0 items-center justify-center rounded-full bg-brand-soft text-2xl font-bold text-brand sm:size-24" aria-hidden="true">{{ $initials }}</span>
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-brand">Ringkasan profil</p>
            <h2 id="elder-overview-title" class="mt-1 break-words text-2xl font-bold text-ink">{{ $elder->name }}</h2>
            <p class="mt-1 text-sm text-muted">Data lansia yang dikelola oleh keluarga.</p>
        </div>
        <div class="col-span-2 grid min-w-0 grid-cols-2 gap-3 xl:col-span-1">
            <div class="min-w-0 rounded-xl bg-page px-4 py-3">
                <p class="text-xs text-muted">Usia</p>
                <p class="mt-1 font-semibold text-ink">{{ $elder->age }} tahun</p>
            </div>
            <div class="min-w-0 rounded-xl bg-warn-soft px-4 py-3">
                <p class="text-xs text-warn">Kondisi kesehatan</p>
                <p class="mt-1 break-words font-semibold text-warn">{{ $elder->health_condition ?: 'Belum diisi' }}</p>
            </div>
        </div>
    </section>
    @endif

    <section class="card" aria-labelledby="elder-form-title">
        <div class="max-w-3xl">
            <h2 id="elder-form-title" class="card-title">{{ $isEditing ? 'Ubah profil lansia' : 'Buat profil lansia' }}</h2>
            <p class="mt-1 text-sm text-muted">Informasi ini membantu keluarga mengelola perawatan sehari-hari.</p>
            <form method="POST" action="{{ $isEditing ? route('elder.update') : route('elder.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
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
    </section>

    @if ($isEditing)
    <section class="card" aria-labelledby="health-summary-title">
        <div class="max-w-3xl">
            <h2 id="health-summary-title" class="card-title">Ringkasan Kesehatan Lansia</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-page p-4">
                    <p class="text-xs text-muted">Usia</p>
                    <p class="mt-1 text-xl font-bold text-ink">{{ $elder->age }} tahun</p>
                </div>
                <div class="rounded-xl bg-warn-soft p-4">
                    <p class="text-xs text-warn">Kondisi kesehatan</p>
                    <p class="mt-1 break-words text-xl font-bold text-warn">{{ $elder->health_condition ?: 'Belum diisi' }}</p>
                </div>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-muted">Informasi ini digunakan sebagai catatan keluarga, bukan pengganti rekam medis atau saran tenaga kesehatan.</p>
        </div>
    </section>
    @endif

    <section class="card flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between" aria-labelledby="family-section-title">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h2 id="family-section-title" class="card-title">Anggota Keluarga</h2>
                <span class="rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold text-brand">Segera hadir</span>
            </div>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">Kolaborasi keluarga dan pengelolaan anggota belum tersedia. Untuk saat ini, fitur ini belum dapat digunakan.</p>
        </div>
    </section>
</div>
@endsection
