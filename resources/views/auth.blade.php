<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ request()->routeIs('login') ? 'Masuk' : 'Daftar' }} - TEMARA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page p-0 font-sans text-ink antialiased sm:p-5 lg:p-8">
@php($isLogin = request()->routeIs('login'))
<main class="mx-auto grid min-h-screen w-full overflow-hidden bg-white shadow-xl shadow-brand/10 sm:min-h-[min(780px,calc(100vh-40px))] sm:max-w-[1200px] sm:rounded-[22px] lg:min-h-[min(760px,calc(100vh-64px))] lg:grid-cols-2">
    <section class="relative flex flex-col overflow-hidden bg-gradient-to-br from-brand via-brand to-brand-dark px-6 py-7 text-white sm:px-9 sm:py-9 lg:px-12 lg:py-11 xl:px-16" aria-label="Tentang TEMARA">
        <div class="pointer-events-none absolute -left-24 top-20 size-80 rounded-full bg-brand/25 blur-[90px]"></div>
        <div class="pointer-events-none absolute -right-20 top-1/3 size-64 rounded-full bg-brand-dark/20 blur-[90px]"></div>
        <div class="pointer-events-none absolute bottom-[-8rem] left-1/3 size-72 rounded-full bg-brand/15 blur-[100px]"></div>

        <div class="relative z-10 w-fit [&_a]:gap-3 [&_a>span:first-child]:size-10 [&_a>span:first-child>svg]:size-6 [&_a>span:last-child]:text-xl [&_a>span:last-child]:tracking-[0.08em]"><x-logo variant="light" /></div>

        <div class="relative z-10 my-8 max-w-md sm:my-12 lg:my-auto lg:-translate-y-4">
            <h1 class="max-w-[15ch] text-3xl font-bold leading-tight tracking-tight sm:text-4xl xl:text-[2.7rem]">Merawat orang tua jadi lebih tertata</h1>
            <p class="mt-5 text-base font-medium leading-relaxed text-white/85">Menemani dengan Peduli, Merawat dengan Hati.</p>
            <p class="mt-3 max-w-sm text-sm leading-relaxed text-white/65">Kelola jadwal kontrol, pengingat obat, dan permintaan pendamping lansia dalam satu tempat.</p>
        </div>

        <p class="relative z-10 hidden text-xs tracking-wide text-white/45 lg:block">TEMARA <span class="mx-2">·</span> Menemani dengan Peduli, Merawat dengan Hati</p>
    </section>

    <section class="flex items-center justify-center bg-white px-5 py-9 sm:px-10 sm:py-12 lg:px-12" aria-label="Form autentikasi">
        <div class="w-full max-w-[360px]">
            @if ($isLogin)
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-ink">Selamat datang kembali</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Masuk untuk melanjutkan pengelolaan perawatan keluarga.</p>
                    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                        @csrf
                        <div>
                            <label for="login_email" class="label">Email</label>
                            <input id="login_email" name="email" type="email" placeholder="budi@email.com" value="{{ old('email') }}" class="input @error('email', 'login') border-bad @enderror">
                            @error('email', 'login')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="login_password" class="label">Kata sandi</label>
                            <input id="login_password" name="password" type="password" class="input">
                            @error('password', 'login')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="btn-primary min-h-11 w-full py-3">Masuk</button>
                    </form>
                    <p class="mt-6 text-center text-sm text-muted">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">Daftar</a></p>
                </div>
            @else
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-ink">Buat akun TEMARA</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Daftar untuk mulai mengelola perawatan orang tua.</p>
                    <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
                        @csrf
                        <div>
                            <label for="reg_name" class="label">Nama</label>
                            <input id="reg_name" name="name" type="text" value="{{ old('name') }}" class="input">
                            @error('name')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="reg_email" class="label">Email</label>
                            <input id="reg_email" name="email" type="email" value="{{ old('email') }}" class="input @error('email') border-bad @enderror">
                            @error('email')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="reg_password" class="label">Kata sandi</label>
                            <input id="reg_password" name="password" type="password" class="input">
                            @error('password')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="btn-primary min-h-11 w-full py-3">Buat Akun</button>
                    </form>
                    <p class="mt-6 text-center text-sm text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Masuk</a></p>
                </div>
            @endif
        </div>
    </section>
</main>
</body>
</html>
