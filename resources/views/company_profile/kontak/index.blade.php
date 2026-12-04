@extends('company_profile.layouts.app')

@section('title', 'Kontak')

@section('content')
<main class="pt-20">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-6 py-16 md:px-10 lg:py-20">
            <p class="font-label-md text-label-md font-semibold uppercase tracking-[.2em] text-secondary-fixed">Kontak</p>
            <h1 class="mt-4 text-4xl font-bold md:text-5xl">Hubungi {{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}</h1>
            <p class="mt-5 max-w-3xl leading-relaxed text-on-primary/80">Informasi kontak yang belum diisi ditandai dengan jelas dan dapat diperbarui Admin.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-10 px-6 py-14 md:px-10 lg:grid-cols-[.8fr_1.2fr] lg:py-20">
        <aside class="h-fit rounded-2xl bg-surface-container-low p-7">
            <h2 class="text-2xl font-bold text-primary">Informasi kontak</h2>
            <dl class="mt-6 space-y-5">
                <div><dt class="text-sm font-semibold text-on-surface">Alamat</dt><dd class="mt-1 whitespace-pre-line text-on-surface-variant">{{ $companyProfile?->address ?: 'Belum diisi Admin' }}</dd></div>
                <div><dt class="text-sm font-semibold text-on-surface">Telepon</dt><dd class="mt-1 text-on-surface-variant">@if ($companyProfile?->phone)<a class="hover:underline" href="tel:{{ $companyProfile->phone }}">{{ $companyProfile->phone }}</a>@else Belum diisi Admin @endif</dd></div>
                <div><dt class="text-sm font-semibold text-on-surface">Email</dt><dd class="mt-1 text-on-surface-variant">@if ($companyProfile?->email)<a class="hover:underline" href="mailto:{{ $companyProfile->email }}">{{ $companyProfile->email }}</a>@else Belum diisi Admin @endif</dd></div>
                <div><dt class="text-sm font-semibold text-on-surface">WhatsApp</dt><dd class="mt-1 text-on-surface-variant">@if ($companyProfile?->whatsapp)<a class="hover:underline" href="https://wa.me/{{ preg_replace('/\D+/', '', $companyProfile->whatsapp) }}" target="_blank" rel="noopener noreferrer">{{ $companyProfile->whatsapp }}</a>@else Belum diisi Admin @endif</dd></div>
                <div><dt class="text-sm font-semibold text-on-surface">Jam operasional</dt><dd class="mt-1 text-on-surface-variant">{{ $companyProfile?->business_hours ?: 'Belum diisi Admin' }}</dd></div>
            </dl>
            @if ($companyProfile?->instagram_url || $companyProfile?->facebook_url || $companyProfile?->linkedin_url || $companyProfile?->tiktok_url)
                <div class="mt-7 flex flex-wrap gap-3">
                    @foreach (['Instagram' => $companyProfile->instagram_url, 'Facebook' => $companyProfile->facebook_url, 'LinkedIn' => $companyProfile->linkedin_url, 'TikTok' => $companyProfile->tiktok_url] as $network => $url)
                        @if ($url)<a class="rounded-lg border border-outline-variant px-3 py-2 text-sm font-semibold text-primary hover:bg-surface-container" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $network }}</a>@endif
                    @endforeach
                </div>
            @endif
        </aside>

        <section class="rounded-2xl border border-outline-variant/50 bg-surface-container-lowest p-6 shadow-sm md:p-8">
            <h2 class="text-2xl font-bold text-primary">Kirim pesan</h2>
            <p class="mt-2 text-on-surface-variant">Pesan tersimpan di database dan dapat ditinjau Admin. Data tidak dipakai sebagai klaim publik.</p>
            @if (session('success'))
                <p class="mt-5 rounded-lg bg-emerald-100 p-4 text-emerald-900" role="status">{{ session('success') }}</p>
            @endif
            @if ($errors->any())
                <div class="mt-5 rounded-lg bg-red-100 p-4 text-red-900" role="alert">
                    <p class="font-semibold">Periksa kembali formulir:</p>
                    <ul class="mt-2 list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form class="mt-6 grid gap-4 sm:grid-cols-2" action="{{ route('project-inquiries.store') }}" method="POST">
                @csrf
                <label class="grid gap-2 font-semibold text-on-surface">Nama lengkap
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="name" value="{{ old('name') }}" required maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Perusahaan / instansi
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="company_name" value="{{ old('company_name') }}" required maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Email
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="email" type="email" value="{{ old('email') }}" required maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Nomor telepon / WhatsApp
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="40">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface sm:col-span-2">Jenis layanan yang dibutuhkan
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="service_type" value="{{ old('service_type') }}" required maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface sm:col-span-2">Lokasi proyek
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="project_location" value="{{ old('project_location') }}" required maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface sm:col-span-2">Rincian kebutuhan
                    <textarea class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="project_scope" rows="5" required maxlength="5000">{{ old('project_scope') }}</textarea>
                </label>
                <label class="flex items-start gap-3 text-sm text-on-surface-variant sm:col-span-2">
                    <input class="mt-1" name="survey_consent" value="1" type="checkbox" @checked(old('survey_consent'))>
                    <span>Saya bersedia dihubungi untuk membahas permintaan ini.</span>
                </label>
                <button class="rounded-lg bg-primary px-6 py-3 font-bold text-on-primary hover:bg-primary-container sm:col-span-2" type="submit">Kirim pesan</button>
            </form>
        </section>
    </section>
</main>
@endsection
