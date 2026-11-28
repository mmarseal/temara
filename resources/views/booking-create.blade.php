@extends('layouts.app')

@section('title', 'Ajukan Booking')
@section('heading', 'Ajukan Permintaan Booking')
@section('subheading', 'Pilih waktu yang Anda ajukan. Pengajuan ini bukan konfirmasi ketersediaan.')

@section('content')
<a href="{{ route('caregivers.show', $caregiver) }}" class="text-sm font-semibold text-brand hover:underline">&larr; Kembali ke detail pendamping</a>
<div class="card mt-4 max-w-2xl">
    <div class="mb-5 rounded-xl bg-page p-4">
        <p class="text-sm text-muted">Pendamping yang dipilih</p>
        <p class="mt-1 font-bold">{{ $caregiver->name }}</p>
        <p class="text-sm text-muted">{{ $caregiver->service_type }} · {{ $caregiver->service_area ?: 'Area layanan belum dicantumkan' }}</p>
    </div>
    <form method="POST" action="{{ route('bookings.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="caregiver_id" value="{{ $caregiver->id }}">
        <div>
            <label for="booking_date" class="label">Tanggal</label>
            <input id="booking_date" name="booking_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('booking_date') }}" required class="input">
            @error('booking_date')<p class="error-text">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="start_time" class="label">Jam mulai</label>
                <input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" required class="input">
                @error('start_time')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="end_time" class="label">Jam selesai</label>
                <input id="end_time" name="end_time" type="time" value="{{ old('end_time') }}" required class="input">
                @error('end_time')<p class="error-text">{{ $message }}</p>@enderror
            </div>
        </div>
        @error('caregiver_id')<p class="error-text">{{ $message }}</p>@enderror
        <p class="rounded-xl bg-warn-soft p-4 text-xs leading-relaxed text-warn">Status Diajukan berarti permintaan dicatat. Ketersediaan pendamping belum diverifikasi.</p>
        <button type="submit" class="btn-primary w-full py-3">Kirim Permintaan</button>
    </form>
</div>
@endsection
