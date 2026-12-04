@extends('company_profile.layouts.app')

@section('title', 'Beranda')

@section('content')
<main class="pt-20">
    <section class="relative overflow-hidden bg-primary text-on-primary">
        <div class="absolute inset-0 opacity-10" aria-hidden="true">
            <div class="h-full w-full" style="background-image: linear-gradient(rgba(255,255,255,.35) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.35) 1px, transparent 1px); background-size: 48px 48px;"></div>
        </div>
        <div class="relative mx-auto grid max-w-7xl gap-10 px-6 py-20 md:px-10 lg:grid-cols-2 lg:items-center lg:py-28">
            <div>
                <p class="mb-4 font-label-md text-label-md uppercase tracking-[.2em] text-secondary-fixed">{{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}</p>
                <h1 class="max-w-3xl text-4xl font-bold leading-tight md:text-6xl">{{ $companyProfile?->tagline ?: 'Beranda perusahaan' }}</h1>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-on-primary/80">
                    {{ $companyProfile?->description ?: 'Informasi resmi perusahaan belum dilengkapi. Admin dapat mengisinya melalui Pengaturan Profil.' }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a class="rounded-lg bg-secondary px-6 py-3 font-semibold text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container" href="{{ route('company-profile.layanan') }}">Lihat Layanan</a>
                    <a class="rounded-lg border border-on-primary/40 px-6 py-3 font-semibold text-on-primary transition hover:bg-on-primary/10" href="{{ route('company-profile.kontak') }}">Hubungi Kami</a>
                </div>
            </div>
            <div class="rounded-2xl border border-on-primary/15 bg-on-primary/5 p-7 backdrop-blur">
                <p class="text-sm font-semibold uppercase tracking-wider text-secondary-fixed">Informasi perusahaan</p>
                <h2 class="mt-3 text-2xl font-bold">{{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}</h2>
                <p class="mt-3 leading-relaxed text-on-primary/75">
                    {{ $companyProfile?->about ?: 'Profil dan informasi resmi perusahaan belum diisi Admin.' }}
                </p>
                <a class="mt-6 inline-flex items-center gap-2 font-semibold text-secondary-fixed hover:underline" href="{{ route('company-profile.tentang-kami') }}">
                    Kenali perusahaan <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-16 md:px-10 lg:py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="font-label-md text-label-md font-semibold uppercase tracking-wider text-secondary">Dikelola Admin</p>
                <h2 class="mt-2 text-3xl font-bold text-primary">Layanan aktif</h2>
            </div>
            <a class="font-semibold text-primary hover:underline" href="{{ route('company-profile.layanan') }}">Semua layanan →</a>
        </div>
        @if ($services->isNotEmpty())
            <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <article class="overflow-hidden rounded-xl border border-outline-variant/50 bg-surface-container-lowest shadow-sm">
                        @if ($service->image_path && Storage::disk('public')->exists($service->image_path))
                            <img class="h-48 w-full object-cover" src="{{ route('public-media.show', ['directory' => dirname($service->image_path), 'filename' => basename($service->image_path)]) }}" alt="{{ $service->name }}">
                        @endif
                        <div class="p-6">
                            @if ($service->category)
                                <p class="text-sm font-semibold text-secondary">{{ $service->category }}</p>
                            @endif
                            <h3 class="mt-2 text-xl font-bold text-primary">{{ $service->name }}</h3>
                            <p class="mt-3 leading-relaxed text-on-surface-variant">{{ $service->summary ?: $service->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="mt-8 rounded-xl border border-dashed border-outline-variant p-8 text-on-surface-variant">Belum ada layanan aktif. Informasi layanan akan tampil setelah Admin mengisinya.</p>
        @endif
    </section>

    <section class="bg-surface-container-low">
        <div class="mx-auto max-w-7xl px-6 py-16 md:px-10 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="font-label-md text-label-md font-semibold uppercase tracking-wider text-secondary">Proyek terpublikasi</p>
                    <h2 class="mt-2 text-3xl font-bold text-primary">Portofolio</h2>
                </div>
                <a class="font-semibold text-primary hover:underline" href="{{ route('company-profile.portofolio') }}">Lihat portofolio →</a>
            </div>
            @if ($portfolios->isNotEmpty())
                <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($portfolios as $project)
                        <article class="overflow-hidden rounded-xl bg-surface-container-lowest shadow-sm">
                            @if ($project->image_path && Storage::disk('public')->exists($project->image_path))
                                <img class="h-48 w-full object-cover" src="{{ route('public-media.show', ['directory' => dirname($project->image_path), 'filename' => basename($project->image_path)]) }}" alt="{{ $project->title }}">
                            @endif
                            <div class="p-6">
                                @if ($project->category)
                                    <p class="text-sm font-semibold text-secondary">{{ $project->category }}</p>
                                @endif
                                <h3 class="mt-2 text-xl font-bold text-primary">{{ $project->title }}</h3>
                                <p class="mt-3 leading-relaxed text-on-surface-variant">{{ $project->description }}</p>
                                @if ($project->location)
                                    <p class="mt-4 text-sm text-on-surface-variant">{{ $project->location }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-8 rounded-xl border border-dashed border-outline-variant bg-surface-container-lowest p-8 text-on-surface-variant">Belum ada proyek yang dipublikasikan.</p>
            @endif
        </div>
    </section>
</main>
@endsection
