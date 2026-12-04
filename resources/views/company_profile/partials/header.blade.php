<header class="fixed inset-x-0 top-0 z-50 shadow-sm">
    <div class="hidden bg-primary px-6 py-2 text-xs text-on-primary md:block">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-x-6 gap-y-2">
                <span>{{ $companyProfile?->email ?: 'Email belum diisi Admin' }}</span>
                <span>{{ $companyProfile?->phone ?: 'Nomor telepon belum diisi Admin' }}</span>
                @if ($companyProfile?->business_hours)<span>{{ $companyProfile->business_hours }}</span>@endif
            </div>
            <div class="flex gap-4">
                @foreach (['Instagram' => $companyProfile?->instagram_url, 'Facebook' => $companyProfile?->facebook_url, 'LinkedIn' => $companyProfile?->linkedin_url, 'TikTok' => $companyProfile?->tiktok_url] as $network => $url)
                    @if ($url)<a class="hover:underline" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $network }}</a>@endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="bg-surface-container-lowest/95 px-6 backdrop-blur-xl">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-5">
            <a class="flex min-w-0 items-center gap-3" href="{{ route('home') }}" aria-label="Beranda {{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}">
                @if ($companyProfile?->logo_path && Storage::disk('public')->exists($companyProfile->logo_path))
                    <img alt="Logo {{ $companyProfile->company_name }}" class="h-10 w-auto max-w-28 object-contain" src="{{ route('public-media.show', ['directory' => dirname($companyProfile->logo_path), 'filename' => basename($companyProfile->logo_path)]) }}">
                @else
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary font-bold text-on-primary">RR</span>
                @endif
                <span class="truncate text-lg font-bold tracking-tight text-primary">{{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}</span>
            </a>
            <nav class="hidden items-center gap-7 lg:flex" aria-label="Navigasi utama">
                <a @class(['font-semibold text-primary' => request()->routeIs('home'), 'text-on-surface-variant hover:text-primary' => ! request()->routeIs('home')]) href="{{ route('home') }}">Beranda</a>
                <a @class(['font-semibold text-primary' => request()->routeIs('company-profile.tentang-kami'), 'text-on-surface-variant hover:text-primary' => ! request()->routeIs('company-profile.tentang-kami')]) href="{{ route('company-profile.tentang-kami') }}">Tentang Kami</a>
                <a @class(['font-semibold text-primary' => request()->routeIs('company-profile.layanan'), 'text-on-surface-variant hover:text-primary' => ! request()->routeIs('company-profile.layanan')]) href="{{ route('company-profile.layanan') }}">Layanan</a>
                <a @class(['font-semibold text-primary' => request()->routeIs('company-profile.portofolio'), 'text-on-surface-variant hover:text-primary' => ! request()->routeIs('company-profile.portofolio')]) href="{{ route('company-profile.portofolio') }}">Portofolio</a>
                <a @class(['font-semibold text-primary' => request()->routeIs('company-profile.kontak'), 'text-on-surface-variant hover:text-primary' => ! request()->routeIs('company-profile.kontak')]) href="{{ route('company-profile.kontak') }}">Kontak</a>
            </nav>
            <div class="flex items-center gap-3">
                <a class="hidden rounded-lg bg-secondary px-4 py-2.5 font-semibold text-on-secondary hover:bg-secondary-container hover:text-on-secondary-container sm:inline-flex" href="{{ route('company-profile.kontak') }}">Hubungi Kami</a>
                <details class="relative lg:hidden">
                    <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-lg border border-outline-variant text-primary" aria-label="Buka navigasi">☰</summary>
                    <nav class="absolute right-0 top-14 grid min-w-56 gap-1 rounded-xl border border-outline-variant bg-surface-container-lowest p-3 shadow-xl" aria-label="Navigasi seluler">
                        <a class="rounded-lg px-3 py-2 hover:bg-surface-container" href="{{ route('home') }}">Beranda</a>
                        <a class="rounded-lg px-3 py-2 hover:bg-surface-container" href="{{ route('company-profile.tentang-kami') }}">Tentang Kami</a>
                        <a class="rounded-lg px-3 py-2 hover:bg-surface-container" href="{{ route('company-profile.layanan') }}">Layanan</a>
                        <a class="rounded-lg px-3 py-2 hover:bg-surface-container" href="{{ route('company-profile.portofolio') }}">Portofolio</a>
                        <a class="rounded-lg px-3 py-2 hover:bg-surface-container" href="{{ route('company-profile.kontak') }}">Kontak</a>
                    </nav>
                </details>
            </div>
        </div>
    </div>
</header>
