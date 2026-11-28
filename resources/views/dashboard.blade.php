@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Halo, ' . $user->name . '!')
@section('subheading', $elder ? 'Semoga hari ini lancar dan sehat untuk ' . $elder->name . '.' : 'Lengkapi profil lansia untuk mulai mengelola perawatannya.')

@section('content')
<div class="grid gap-4 md:grid-cols-3">
    <div class="card flex flex-col gap-3">
        @if ($elder)
            <div class="flex items-center gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-warn-soft text-lg font-bold text-warn">{{ \Illuminate\Support\Str::of($elder->name)->afterLast(' ')->substr(0, 1)->upper() }}</span>
                <div>
                    <p class="font-bold">{{ $elder->name }}</p>
                    <p class="text-sm text-muted">{{ $elder->age }} tahun - {{ $elder->health_condition ?: 'Kondisi belum diisi' }}</p>
                </div>
            </div>
            <a href="{{ route('elder') }}" class="btn-outline self-start">Ubah profil lansia</a>
        @else
            <p class="font-bold">Profil lansia belum tersedia</p>
            <p class="text-sm text-muted">Tambahkan profil lansia untuk melihat jadwal kontrol dan obat.</p>
            <a href="{{ route('elder') }}" class="btn-primary self-start">Buat profil lansia</a>
        @endif
    </div>

    <div class="card">
        <p class="text-sm text-muted">Kontrol terdekat</p>
        @if ($nextControl)
            <p class="mt-1 text-2xl font-bold">{{ $nextControl->control_date->format('d M Y') }}</p>
            <p class="mt-1 text-sm text-muted">{{ $nextControl->place }}</p>
            <x-badge type="warning">Belum selesai</x-badge>
        @else
            <p class="mt-2 text-sm text-muted">Belum ada jadwal kontrol mendatang.</p>
        @endif
    </div>

    <div class="card">
        <p class="text-sm text-muted">Obat hari ini</p>
        <p class="mt-1 text-2xl font-bold">{{ $takenMedications }} dari {{ $totalMedications }} diminum</p>
        <div class="mt-3 h-2 overflow-hidden rounded-full bg-line">
            <div class="h-full bg-brand" style="width: {{ $completionPercentage }}%"></div>
        </div>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <div class="card lg:col-span-2">
        <h2 class="card-title">Jadwal obat hari ini</h2>
        <ul class="mt-3 divide-y divide-line">
            @forelse ($medications as $med)
                <li class="flex items-center justify-between gap-3 py-4">
                    <div>
                        <p class="font-bold">{{ $med['name'] }} {{ $med['dosage'] }}</p>
                        <p class="text-sm text-muted">{{ $med['period'] }} - {{ $med['time'] }}</p>
                    </div>
                    @if ($med['taken'])
                        <x-badge type="success" class="px-5 py-2">Sudah diminum</x-badge>
                    @else
                        <span class="text-sm text-muted">Belum diminum</span>
                    @endif
                </li>
            @empty
                <li class="py-6 text-sm text-muted">
                    {{ $elder ? 'Belum ada jadwal obat.' : 'Jadwal obat akan tampil setelah profil lansia dibuat.' }}
                    @if ($elder) <a href="{{ route('medications.index') }}" class="font-semibold text-brand hover:underline">Lihat pengingat obat</a> @endif
                </li>
            @endforelse
        </ul>
    </div>

    <div class="card self-start">
        <h2 class="card-title">Ringkasan permintaan pendamping</h2>
        <p class="mt-2 text-xs text-muted">Permintaan yang diajukan belum berarti ketersediaan pendamping telah dikonfirmasi.</p>
        @if (array_sum($bookingCounts) > 0)
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt>Diajukan</dt><dd class="font-bold">{{ $bookingCounts['submitted'] }}</dd></div>
                <div class="flex justify-between"><dt>Selesai</dt><dd class="font-bold">{{ $bookingCounts['completed'] }}</dd></div>
                <div class="flex justify-between"><dt>Dibatalkan</dt><dd class="font-bold">{{ $bookingCounts['cancelled'] }}</dd></div>
            </dl>
        @else
            <p class="mt-4 text-sm text-muted">Belum ada permintaan pendamping.</p>
        @endif
    </div>

    <div class="card self-start">
        <h2 class="card-title">Menu cepat</h2>
        <div class="mt-4 flex flex-col gap-3">
            <a href="{{ route('caregivers') }}" class="btn-primary py-3">Booking Pendamping</a>
            <a href="{{ route('controls.index') }}" class="btn-outline py-3">Jadwal Kontrol</a>
            <a href="{{ route('medications.index') }}" class="btn-outline py-3">Pengingat Obat</a>
        </div>
    </div>
</div>
@endsection
