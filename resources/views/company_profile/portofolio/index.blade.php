@extends('company_profile.layouts.app')

@section('title', 'Portofolio')

@section('content')
<main class="pt-20">
    <section class="bg-surface-container-low">
        <div class="mx-auto max-w-7xl px-6 py-16 md:px-10 lg:py-20">
            <p class="font-label-md text-label-md font-semibold uppercase tracking-[.2em] text-secondary">Portofolio</p>
            <h1 class="mt-4 text-4xl font-bold text-primary md:text-5xl">Proyek yang dipublikasikan</h1>
            <p class="mt-5 max-w-3xl leading-relaxed text-on-surface-variant">
                Hanya proyek yang ditandai terpublikasi oleh Admin yang ditampilkan di halaman ini.
            </p>
            @if ($portfolios->isNotEmpty())
                <div class="mt-8 grid gap-3 md:grid-cols-[1fr_auto]">
                    <label class="sr-only" for="portfolio-search">Cari proyek</label>
                    <input class="h-12 rounded-lg border border-outline-variant bg-surface-container-lowest px-4" id="portfolio-search" type="search" placeholder="Cari nama, lokasi, atau kategori proyek">
                    <label class="sr-only" for="portfolio-category">Filter kategori</label>
                    <select class="h-12 rounded-lg border border-outline-variant bg-surface-container-lowest px-4" id="portfolio-category">
                        <option value="">Semua kategori</option>
                        @foreach ($portfolios->pluck('category')->filter()->unique()->sort() as $category)
                            <option value="{{ mb_strtolower($category) }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-12 md:px-10 lg:py-16">
        @if ($portfolios->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" id="portfolio-grid">
                @foreach ($portfolios as $project)
                    <article class="portfolio-card overflow-hidden rounded-2xl border border-outline-variant/50 bg-surface-container-lowest shadow-sm" data-category="{{ mb_strtolower($project->category ?? '') }}" data-search="{{ mb_strtolower($project->title.' '.$project->location.' '.$project->category.' '.$project->description) }}">
                        @if ($project->image_path && Storage::disk('public')->exists($project->image_path))
                            <img class="h-56 w-full object-cover" src="{{ route('public-media.show', ['directory' => dirname($project->image_path), 'filename' => basename($project->image_path)]) }}" alt="{{ $project->title }}">
                        @else
                            <div class="flex h-44 items-center justify-center bg-surface-container text-primary" aria-hidden="true"><span class="material-symbols-outlined text-5xl">apartment</span></div>
                        @endif
                        <div class="p-6">
                            @if ($project->category)<p class="text-sm font-semibold text-secondary">{{ $project->category }}</p>@endif
                            <h2 class="mt-2 text-xl font-bold text-primary">{{ $project->title }}</h2>
                            <p class="mt-3 whitespace-pre-line leading-relaxed text-on-surface-variant">{{ $project->description }}</p>
                            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-sm text-on-surface-variant">
                                @if ($project->location)<span>{{ $project->location }}</span>@endif
                                @if ($project->project_date)<time datetime="{{ $project->project_date->toDateString() }}">{{ $project->project_date->format('d/m/Y') }}</time>@endif
                            </div>
                            @if ($project->supporting_information)
                                <details class="mt-5 border-t border-outline-variant pt-4">
                                    <summary class="cursor-pointer font-semibold text-primary">Informasi tambahan</summary>
                                    <p class="mt-3 whitespace-pre-line text-on-surface-variant">{{ $project->supporting_information }}</p>
                                </details>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="mt-8 hidden rounded-lg bg-surface-container-low p-6 text-center text-on-surface-variant" id="portfolio-empty-filter">Tidak ada proyek yang sesuai dengan pencarian.</p>
        @else
            <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low p-10 text-center">
                <h2 class="text-xl font-bold text-primary">Portofolio belum tersedia</h2>
                <p class="mt-3 text-on-surface-variant">Admin belum memublikasikan proyek. Informasi contoh tidak ditampilkan.</p>
            </div>
        @endif
    </section>
</main>
@if ($portfolios->isNotEmpty())
<script>
    const portfolioSearch = document.getElementById('portfolio-search');
    const portfolioCategory = document.getElementById('portfolio-category');
    const portfolioCards = [...document.querySelectorAll('.portfolio-card')];
    const portfolioNoResults = document.getElementById('portfolio-empty-filter');

    function filterPortfolio() {
        const term = portfolioSearch.value.trim().toLocaleLowerCase();
        const category = portfolioCategory.value;
        let visibleCount = 0;

        portfolioCards.forEach((card) => {
            const matches = card.dataset.search.includes(term) && (!category || card.dataset.category === category);
            card.hidden = !matches;
            visibleCount += matches ? 1 : 0;
        });

        portfolioNoResults.classList.toggle('hidden', visibleCount > 0);
    }

    portfolioSearch.addEventListener('input', filterPortfolio);
    portfolioCategory.addEventListener('change', filterPortfolio);
</script>
@endif
@endsection
