@extends('company_profile.layouts.app')

@section('title', 'Layanan')

@section('content')
<main class="pt-20">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-6 py-16 md:px-10 lg:py-20">
            <p class="font-label-md text-label-md font-semibold uppercase tracking-[.2em] text-secondary-fixed">Layanan</p>
            <h1 class="mt-4 text-4xl font-bold md:text-5xl">Layanan yang tersedia</h1>
            <p class="mt-5 max-w-3xl leading-relaxed text-on-primary/80">
                {{ $companyProfile?->description ?: 'Daftar layanan dikelola Admin dan hanya layanan aktif yang ditampilkan.' }}
            </p>
            <button class="mt-8 rounded-lg bg-secondary px-6 py-3 font-semibold text-on-secondary hover:bg-secondary-container hover:text-on-secondary-container" type="button" onclick="openSurveyModal()">Ajukan permintaan survei</button>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-16 md:px-10 lg:py-20">
        @if ($services->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <article class="overflow-hidden rounded-2xl border border-outline-variant/50 bg-surface-container-lowest shadow-sm">
                        @if ($service->image_path && Storage::disk('public')->exists($service->image_path))
                            <img class="h-56 w-full object-cover" src="{{ route('public-media.show', ['directory' => dirname($service->image_path), 'filename' => basename($service->image_path)]) }}" alt="{{ $service->name }}">
                        @else
                            <div class="flex h-40 items-center justify-center bg-surface-container-low text-primary" aria-hidden="true">
                                <span class="material-symbols-outlined text-5xl">construction</span>
                            </div>
                        @endif
                        <div class="p-6">
                            @if ($service->category)
                                <p class="text-sm font-semibold text-secondary">{{ $service->category }}</p>
                            @endif
                            <h2 class="mt-2 text-xl font-bold text-primary">{{ $service->name }}</h2>
                            @if ($service->summary)
                                <p class="mt-3 font-medium text-on-surface">{{ $service->summary }}</p>
                            @endif
                            <p class="mt-3 whitespace-pre-line leading-relaxed text-on-surface-variant">{{ $service->description }}</p>
                            <button class="mt-6 font-semibold text-primary underline-offset-4 hover:underline" type="button" data-service-name="{{ $service->name }}" onclick="openSurveyModal(this.dataset.serviceName)">Minta survei layanan ini</button>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low p-10 text-center">
                <h2 class="text-xl font-bold text-primary">Belum ada layanan aktif</h2>
                <p class="mt-3 text-on-surface-variant">Admin dapat menambahkan layanan resmi melalui dashboard. Data contoh tidak ditampilkan.</p>
            </div>
        @endif
    </section>

    <section class="bg-surface-container-low">
        <div class="mx-auto max-w-3xl px-6 py-16 md:px-10">
            <h2 class="text-3xl font-bold text-primary">Permintaan survei</h2>
            <p class="mt-3 text-on-surface-variant">Kirim kebutuhan dan rencana survei. Permintaan akan tersimpan untuk ditinjau Admin.</p>
            @if (session('success'))
                <p class="mt-5 rounded-lg bg-emerald-100 p-4 text-emerald-900" role="status">{{ session('success') }}</p>
            @endif
            @if ($errors->any())
                <div class="mt-5 rounded-lg bg-red-100 p-4 text-red-900" role="alert">
                    <p class="font-semibold">Periksa kembali formulir:</p>
                    <ul class="mt-2 list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form class="mt-6 grid gap-4" id="form-survei" action="{{ route('project-inquiries.store-survey') }}" method="POST">
                @csrf
                <label class="grid gap-2 font-semibold text-on-surface">Nama
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="name" value="{{ old('name') }}" required maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Nomor telepon
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="40">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Jenis layanan yang dibutuhkan
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="service_type" value="{{ old('service_type', request('layanan')) }}" required maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Rencana tanggal survei
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="survey_date" type="date" value="{{ old('survey_date') }}" required min="{{ today()->toDateString() }}">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Lokasi proyek
                    <input class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="project_location" value="{{ old('project_location') }}" maxlength="255">
                </label>
                <label class="grid gap-2 font-semibold text-on-surface">Catatan kebutuhan
                    <textarea class="rounded-lg border border-outline-variant bg-surface-container-lowest px-4 py-3 font-normal" name="project_scope" rows="4" maxlength="5000">{{ old('project_scope') }}</textarea>
                </label>
                <button class="rounded-lg bg-primary px-6 py-3 font-bold text-on-primary hover:bg-primary-container" type="submit">Kirim permintaan survei</button>
            </form>
        </div>
    </section>

    <div class="fixed inset-0 z-[60] hidden items-center justify-center bg-inverse-surface/60 p-4" id="survey-modal" role="dialog" aria-modal="true" aria-labelledby="survey-modal-title">
        <div class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-surface-container-lowest p-6 shadow-2xl md:p-8">
            <button class="absolute right-5 top-5 rounded-lg p-2 text-on-surface-variant hover:bg-surface-container" type="button" onclick="closeSurveyModal()" aria-label="Tutup formulir">✕</button>
            <h2 class="pr-10 text-2xl font-bold text-primary" id="survey-modal-title">Permintaan survei</h2>
            <p class="mt-2 text-on-surface-variant">Formulir ini menyimpan permintaan ke database agar dapat ditinjau Admin.</p>
            <a class="mt-5 inline-block font-semibold text-primary underline" href="#form-survei" onclick="closeSurveyModal()">Isi formulir di halaman</a>
        </div>
    </div>
</main>
@push('scripts')
<script>
    function openSurveyModal(serviceName) {
        const modal = document.getElementById('survey-modal');
        if (serviceName) {
            const input = document.querySelector('[name="service_type"]');
            input.value = serviceName;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSurveyModal() {
        const modal = document.getElementById('survey-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
