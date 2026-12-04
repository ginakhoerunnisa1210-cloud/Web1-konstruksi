<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin - RAKIT RUANG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-10 text-slate-900">
    <main class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-lg sm:p-9">
        <a class="text-sm font-semibold text-blue-800 hover:underline" href="{{ route('home') }}">← Kembali ke website</a>
        <p class="mt-8 text-sm font-bold uppercase tracking-[.2em] text-amber-700">RAKIT RUANG</p>
        <h1 class="mt-2 text-3xl font-bold">Masuk Admin</h1>
        <p class="mt-2 text-slate-600">Gunakan akun admin yang dibuat melalui perintah Artisan. Tidak tersedia pendaftaran publik.</p>
        @if (session('status'))
            <p class="mt-5 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-900" role="status">{{ session('status') }}</p>
        @endif
        <form class="mt-7 grid gap-5" action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <label class="grid gap-2 font-semibold">Email
                <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </label>
            <label class="grid gap-2 font-semibold">Kata sandi
                <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal focus:border-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-100" name="password" type="password" required autocomplete="current-password">
            </label>
            @error('email')<p class="-mt-3 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
            <label class="flex items-center gap-2 text-sm text-slate-600"><input name="remember" type="checkbox" value="1"> Ingat saya di perangkat ini</label>
            <button class="rounded-lg bg-blue-900 px-5 py-3 font-bold text-white transition hover:bg-blue-800" type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
