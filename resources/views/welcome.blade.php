<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TEMARA - Menemani dengan Peduli, Merawat dengan Hati</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page font-sans text-ink antialiased">
@php
    $features = [
        ['Jadwal Kontrol', 'Catat tanggal dan tempat kontrol, lalu tandai selesai setelah kunjungan.'],
        ['Pengingat Obat', 'Atur nama, dosis, dan jam. Tandai yang sudah diminum hari ini.'],
        ['Booking Pendamping', 'Pilih pendamping, ajukan permintaan, dan lihat riwayatnya.'],
    ];
@endphp

<header class="w-full border-b border-line bg-white">
<div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-8">
    <x-logo />
    <nav aria-label="Navigasi akun" class="flex items-center gap-2 sm:gap-3">
        <a href="{{ route('login') }}" class="btn-outline whitespace-nowrap px-4 py-2">Masuk</a>
        <a href="{{ route('register') }}" class="btn-primary px-4 py-2">Daftar</a>
    </nav>
</div>
</header>

<main class="mx-auto max-w-6xl px-4 sm:px-8">
    <section class="grid items-center gap-8 py-9 sm:gap-10 sm:py-12 lg:grid-cols-2 lg:gap-14 lg:py-14">
        <div class="max-w-xl">
            <h1 class="text-4xl font-bold leading-[1.12] tracking-tight sm:text-5xl lg:text-[3.25rem]">
                Menemani dengan <span class="text-brand">Peduli</span>, Merawat dengan <span class="text-brand">Hati</span>
            </h1>
            <p class="mt-5 max-w-md text-base leading-relaxed text-muted">
                TEMARA membantu keluarga mencatat jadwal kontrol dokter, mengelola pengingat minum obat, dan mengajukan permintaan pendamping lansia.
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-3 sm:gap-4">
                <a href="{{ route('register') }}" class="btn-primary min-h-11 whitespace-nowrap px-5 py-3 sm:px-7">Mulai Sekarang</a>
                <a href="{{ route('login') }}" class="btn-outline min-h-11 whitespace-nowrap px-4 py-3 sm:px-5">Sudah punya akun? Masuk</a>
            </div>
        </div>

        <div class="card mx-auto w-full max-w-lg space-y-3 p-4 sm:p-5 lg:max-w-md">
            <div class="rounded-xl bg-page p-4 sm:p-5">
                <p class="text-sm text-muted">Kontrol terdekat</p>
                <p class="mt-1 font-bold">20 Nov 2026 - RS Cipto Mangunkusumo</p>
            </div>
            <div class="rounded-xl bg-page p-4 sm:p-5">
                <p class="text-sm text-muted">Obat hari ini</p>
                <p class="mt-1 font-bold">2 dari 3 jadwal sudah diminum</p>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-line"><div class="h-full w-2/3 rounded-full bg-brand"></div></div>
            </div>
        </div>
    </section>

    <section class="pb-12 sm:pb-14">
        <h2 class="text-2xl font-bold">Tiga hal yang bisa Anda kelola</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-3">
            @foreach ($features as [$title, $desc])
                <div class="card min-h-32">
                    <h3 class="font-bold text-brand">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>
</main>

<!-- <footer class="border-t border-line bg-white px-4 py-6 text-center text-xs text-muted">
</footer> -->
</body>
</html>
