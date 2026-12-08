@extends('layouts.app')
@section('title', 'Riwayat Booking')
@section('heading', 'Riwayat Booking')
@section('subheading', 'Daftar permintaan booking caregiver Anda.')
@section('content')
@php($labels = ['submitted' => 'Diajukan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'])
@php($types = ['submitted' => 'warning', 'completed' => 'success', 'cancelled' => 'danger'])
@php($now = \Illuminate\Support\Carbon::now())
<div class="card">
    <p class="mb-4 text-sm text-muted">Status Diajukan berarti permintaan tercatat; ketersediaan caregiver belum dikonfirmasi.</p>
    <ul class="divide-y divide-line">
        @forelse ($bookings as $booking)
            <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div><p class="font-bold">{{ $booking->caregiver->name }}</p><p class="text-sm text-muted">{{ $booking->booking_date->format('d M Y') }} · {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</p></div>
                <div class="flex flex-wrap items-center gap-2"><x-badge :type="$types[$booking->status] ?? 'warning'">{{ $labels[$booking->status] ?? $booking->status }}</x-badge>
                    @if ($booking->status === 'submitted')
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan permintaan booking ini?')">@csrf<button class="btn-danger" type="submit">Batalkan</button></form>
                        @php($endAt = \Illuminate\Support\Carbon::parse($booking->booking_date->toDateString().' '.substr($booking->end_time, 0, 8)))
                        @if ($endAt->lte($now))<form method="POST" action="{{ route('bookings.complete', $booking) }}">@csrf<button class="btn-outline" type="submit">Tandai selesai</button></form>@endif
                    @endif
                </div>
            </li>
        @empty
            <li class="py-6 text-sm text-muted">Belum ada riwayat booking.</li>
        @endforelse
    </ul>
</div>
@endsection
