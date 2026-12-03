@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-amber-700">Ringkasan</p>
        <h1 class="mt-1 text-3xl font-bold">Dashboard Admin</h1>
        <p class="mt-2 text-slate-600">Data diperbarui langsung dari database.</p>
    </div>
    <a class="rounded-lg bg-blue-900 px-4 py-2.5 font-semibold text-white hover:bg-blue-800" href="{{ route('admin.settings.edit') }}">Lengkapi profil perusahaan</a>
</div>
@if ($missingProfileFields->isNotEmpty())
    <div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 p-5 text-amber-950" role="status">
        <p class="font-bold">Profil publik masih perlu dilengkapi</p>
        <p class="mt-1">Informasi yang belum diisi: {{ $missingProfileFields->join(', ') }}.</p>
        <p class="mt-1 text-sm">Website menandai data tersebut sebagai belum diisi dan tidak menampilkan klaim pengganti.</p>
    </div>
@endif
<section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik website">
    @foreach ([
        ['Pesan masuk', $messageCount, route('admin.inquiries.index', ['source' => 'contact'])],
        ['Permintaan survei', $surveyCount, route('admin.inquiries.index', ['source' => 'survey'])],
        ['Layanan', $serviceCount, route('admin.services.index')],
        ['Portofolio', $portfolioCount, route('admin.portfolio.index')],
    ] as [$label, $count, $url])
        <a class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md" href="{{ $url }}">
            <p class="text-sm font-medium text-slate-600">{{ $label }}</p>
            <p class="mt-3 text-3xl font-bold text-blue-950">{{ number_format($count, 0, ',', '.') }}</p>
            <span class="mt-3 inline-block text-sm font-semibold text-blue-800">Kelola →</span>
        </a>
    @endforeach
</section>
<section class="mt-10 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold">Aktivitas terbaru</h2>
            <p class="mt-1 text-sm text-slate-600">Catatan perubahan konten dan sesi admin.</p>
        </div>
        <a class="text-sm font-semibold text-blue-800 hover:underline" href="{{ route('admin.inquiries.index') }}">Lihat pesan masuk</a>
    </div>
    <ul class="mt-5 divide-y divide-slate-100">
        @forelse ($activities as $activity)
            <li class="flex flex-wrap justify-between gap-2 py-4">
                <div>
                    <p class="font-medium">{{ $activity->description }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $activity->user?->name ?: 'Admin dihapus' }}</p>
                </div>
                <time class="text-sm text-slate-500" datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->format('d/m/Y, H:i') }}</time>
            </li>
        @empty
            <li class="py-8 text-center text-slate-500">Belum ada aktivitas Admin.</li>
        @endforelse
    </ul>
</section>
@endsection
