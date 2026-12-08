@extends('layouts.app')

@section('title', 'Pendamping dan Booking')
@section('heading', 'Pendamping dan Booking')
@section('subheading', 'Lihat direktori pendamping lansia. Ketersediaan belum diverifikasi.')

@section('content')
<div class="card">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="card-title">Daftar pendamping</h2>
        <a href="{{ route('bookings.history') }}" class="btn-outline self-start sm:self-auto">Riwayat Booking</a>
    </div>
    <form method="GET" action="{{ route('caregivers') }}" class="mt-4 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau wilayah" class="input sm:flex-1">
        <select name="service" class="input sm:w-48">
            <option value="">Semua layanan</option>
            @foreach ($caregivers->pluck('service_type')->unique() as $service)
                <option value="{{ $service }}" @selected(request('service') === $service)>{{ $service }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Cari</button>
    </form>

    <ul class="mt-3 divide-y divide-line">
        @forelse ($caregivers as $caregiver)
            <li class="flex items-center gap-4 py-4">
                @if ($caregiver->photo)
                    <img src="{{ asset($caregiver->photo) }}" alt="Foto {{ $caregiver->name }}" class="size-12 shrink-0 rounded-full object-cover">
                @else
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-brand-soft text-lg font-bold text-brand">{{ strtoupper(substr($caregiver->name, 0, 1)) }}</span>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="font-bold">{{ $caregiver->name }}</p>
                    <p class="text-sm text-muted">{{ $caregiver->service_type }}{{ $caregiver->experience ? ' · '.$caregiver->experience : '' }}</p>
                    <p class="text-xs text-muted">{{ $caregiver->service_area ?: 'Area layanan belum dicantumkan' }}</p>
                </div>
                <a href="{{ route('caregivers.show', $caregiver->id) }}" class="btn-outline shrink-0">Lihat detail</a>
            </li>
        @empty
            <li class="py-6 text-sm text-muted">Belum ada pendamping yang tersedia di direktori.</li>
        @endforelse
    </ul>
    @if ($caregivers->hasPages())
        <div class="mt-4">{{ $caregivers->links() }}</div>
    @endif
</div>
@endsection
