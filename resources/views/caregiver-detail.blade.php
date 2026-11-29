@extends('layouts.app')

@section('title', 'Detail Pendamping')
@section('heading', 'Detail Pendamping')
@section('subheading', 'Lihat informasi pendamping lansia.')

@section('content')
<a href="{{ route('caregivers') }}" class="text-sm font-semibold text-brand hover:underline">&larr; Kembali ke daftar pendamping</a>

<div class="mt-4 grid gap-4 lg:grid-cols-3">
    <div class="space-y-4 lg:col-span-2">
        <div class="card flex flex-wrap items-center gap-5">
            @if ($caregiver->photo)
                <img src="{{ asset($caregiver->photo) }}" alt="Foto {{ $caregiver->name }}" class="size-24 rounded-full object-cover">
            @else
                <span class="flex size-24 shrink-0 items-center justify-center rounded-full bg-brand-soft text-3xl font-bold text-brand">{{ strtoupper(substr($caregiver->name, 0, 1)) }}</span>
            @endif
            <div>
                <h2 class="text-2xl font-bold">{{ $caregiver->name }}</h2>
                <p class="text-sm text-muted">{{ $caregiver->service_type }}{{ $caregiver->experience ? ' · '.$caregiver->experience : '' }}</p>
                @if ($caregiver->rating !== null)
                    <p class="mt-2 text-sm font-semibold text-warn">&#9733; {{ number_format((float) $caregiver->rating, 1) }} <span class="font-normal text-muted">({{ $caregiver->review_count }} ulasan)</span></p>
                @endif
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">Informasi pendamping</h3>
            <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-page p-4"><dt class="text-xs text-muted">Jenis layanan</dt><dd class="mt-1 font-bold">{{ $caregiver->service_type }}</dd></div>
                <div class="rounded-xl bg-page p-4"><dt class="text-xs text-muted">Pengalaman</dt><dd class="mt-1 font-bold">{{ $caregiver->experience ?: 'Belum dicantumkan' }}</dd></div>
                <div class="rounded-xl bg-page p-4"><dt class="text-xs text-muted">Bahasa</dt><dd class="mt-1 font-bold">{{ $caregiver->languages ?: 'Belum dicantumkan' }}</dd></div>
                <div class="rounded-xl bg-page p-4"><dt class="text-xs text-muted">Area layanan</dt><dd class="mt-1 font-bold">{{ $caregiver->service_area ?: 'Belum dicantumkan' }}</dd></div>
                <div class="rounded-xl bg-page p-4 sm:col-span-2"><dt class="text-xs text-muted">Sertifikasi</dt><dd class="mt-1 font-bold">{{ $caregiver->certification ?: 'Belum dicantumkan' }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="card self-start">
        <h3 class="card-title">Informasi booking</h3>
        <p class="mt-2 text-sm text-muted">Ajukan permintaan untuk memilih tanggal dan waktu. Ketersediaan pendamping belum diverifikasi.</p>
        <a href="{{ route('bookings.create', $caregiver) }}" class="btn-primary mt-4 w-full py-3 text-center">Ajukan permintaan booking</a>
    </div>
</div>
@endsection
