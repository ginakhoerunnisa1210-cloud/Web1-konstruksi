@extends('company_profile.layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<main class="pt-20">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-6 py-16 md:px-10 lg:py-24">
            <p class="font-label-md text-label-md font-semibold uppercase tracking-[.2em] text-secondary-fixed">Profil perusahaan</p>
            <h1 class="mt-4 max-w-4xl text-4xl font-bold leading-tight md:text-6xl">{{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}</h1>
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-on-primary/80">
                {{ $companyProfile?->description ?: 'Deskripsi resmi perusahaan belum diisi Admin. Informasi yang belum tersedia tidak ditampilkan sebagai fakta.' }}
            </p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-10 px-6 py-16 md:px-10 lg:grid-cols-[1.4fr_.8fr] lg:py-24">
        <article>
            <p class="font-label-md text-label-md font-semibold uppercase tracking-wider text-secondary">Tentang perusahaan</p>
            <h2 class="mt-3 text-3xl font-bold text-primary">Informasi resmi</h2>
            <div class="mt-6 whitespace-pre-line leading-8 text-on-surface-variant">
                {{ $companyProfile?->about ?: 'Profil perusahaan belum dilengkapi. Admin dapat menambahkan informasi resmi melalui menu Pengaturan Profil.' }}
            </div>
            @if ($companyProfile?->public_information)
                <div class="mt-8 rounded-xl bg-surface-container-low p-6">
                    <h3 class="font-bold text-primary">Informasi lainnya</h3>
                    <p class="mt-3 whitespace-pre-line leading-relaxed text-on-surface-variant">{{ $companyProfile->public_information }}</p>
                </div>
            @endif
        </article>

        <aside class="h-fit rounded-2xl bg-surface-container-low p-7">
            <h2 class="text-xl font-bold text-primary">Informasi perusahaan</h2>
            <dl class="mt-5 space-y-5">
                <div>
                    <dt class="text-sm font-semibold text-on-surface">Alamat</dt>
                    <dd class="mt-1 text-on-surface-variant">{{ $companyProfile?->address ?: 'Belum diisi Admin' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-semibold text-on-surface">Telepon</dt>
                    <dd class="mt-1 text-on-surface-variant">{{ $companyProfile?->phone ?: 'Belum diisi Admin' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-semibold text-on-surface">Email</dt>
                    <dd class="mt-1 text-on-surface-variant">{{ $companyProfile?->email ?: 'Belum diisi Admin' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-semibold text-on-surface">Jam operasional</dt>
                    <dd class="mt-1 text-on-surface-variant">{{ $companyProfile?->business_hours ?: 'Belum diisi Admin' }}</dd>
                </div>
            </dl>
            <a class="mt-7 inline-flex rounded-lg bg-primary px-5 py-3 font-semibold text-on-primary hover:bg-primary-container" href="{{ route('company-profile.kontak') }}">Hubungi Kami</a>
        </aside>
    </section>
</main>
@endsection
