<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ $companyProfile?->company_name ?: 'RAKIT RUANG' }} Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a class="text-lg font-bold tracking-tight text-blue-900" href="{{ route('admin.dashboard') }}">{{ $companyProfile?->company_name ?: 'RAKIT RUANG' }} <span class="text-sm font-medium text-slate-500">Admin</span></a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm font-medium" aria-label="Navigasi dashboard">
                <a class="hover:text-blue-800" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="hover:text-blue-800" href="{{ route('admin.inquiries.index') }}">Pesan masuk</a>
                <a class="hover:text-blue-800" href="{{ route('admin.services.index') }}">Layanan</a>
                <a class="hover:text-blue-800" href="{{ route('admin.portfolio.index') }}">Portofolio</a>
                <a class="hover:text-blue-800" href="{{ route('admin.settings.edit') }}">Profil perusahaan</a>
                <a class="hover:text-blue-800" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Lihat website</a>
            </nav>
            <div class="flex items-center gap-3 text-sm">
                <span class="hidden text-slate-600 sm:inline">{{ auth()->user()->name }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="rounded-lg border border-slate-300 px-3 py-2 font-semibold hover:bg-slate-50" type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-900" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-900" role="alert">
                <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
