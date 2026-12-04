@extends('layouts.admin')

@section('title', 'Pengaturan Profil Perusahaan')

@section('content')
<h1 class="text-3xl font-bold">Pengaturan profil perusahaan</h1>
<p class="mt-2 max-w-3xl text-slate-600">Isi hanya informasi resmi yang dapat dipublikasikan. Kolom kosong di website akan ditandai “Belum diisi Admin”.</p>
<form class="mt-6 grid max-w-4xl gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label class="grid gap-2 font-semibold">Nama perusahaan
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="company_name" value="{{ old('company_name', $settings->company_name ?: 'RAKIT RUANG') }}" maxlength="255" required>
    </label>
    <label class="grid gap-2 font-semibold">Tagline resmi <span class="font-normal text-slate-500">Opsional</span>
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="tagline" value="{{ old('tagline', $settings->tagline) }}" maxlength="255">
    </label>
    <label class="grid gap-2 font-semibold">Deskripsi singkat
        <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="description" rows="3" maxlength="2000">{{ old('description', $settings->description) }}</textarea>
    </label>
    <label class="grid gap-2 font-semibold">Tentang perusahaan
        <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="about" rows="6" maxlength="10000">{{ old('about', $settings->about) }}</textarea>
    </label>
    @if ($settings->logo_path && Storage::disk('public')->exists($settings->logo_path))
        <img class="h-20 w-fit object-contain" src="{{ route('public-media.show', ['directory' => dirname($settings->logo_path), 'filename' => basename($settings->logo_path)]) }}" alt="Logo perusahaan">
    @elseif ($settings->logo_path)
        <p class="text-sm text-amber-800" role="status">File logo tidak ditemukan di penyimpanan. Unggah ulang logo untuk menampilkannya.</p>
    @endif
    <label class="grid gap-2 font-semibold">Logo <span class="font-normal text-slate-500">JPEG, PNG, atau WebP, maksimal 5 MB</span>
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="logo" type="file" accept="image/jpeg,image/png,image/webp">
    </label>
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="grid gap-2 font-semibold">Alamat
            <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="address" rows="3" maxlength="1000">{{ old('address', $settings->address) }}</textarea>
        </label>
        <label class="grid gap-2 font-semibold">Jam operasional
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="business_hours" value="{{ old('business_hours', $settings->business_hours) }}" maxlength="255">
        </label>
        <label class="grid gap-2 font-semibold">Nomor telepon
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="phone" type="tel" value="{{ old('phone', $settings->phone) }}" maxlength="40">
        </label>
        <label class="grid gap-2 font-semibold">Email
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="email" type="email" value="{{ old('email', $settings->email) }}" maxlength="255">
        </label>
        <label class="grid gap-2 font-semibold">WhatsApp
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="whatsapp" type="tel" value="{{ old('whatsapp', $settings->whatsapp) }}" maxlength="40">
        </label>
        <label class="grid gap-2 font-semibold">Instagram URL
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="instagram_url" type="url" value="{{ old('instagram_url', $settings->instagram_url) }}" maxlength="255">
        </label>
        <label class="grid gap-2 font-semibold">Facebook URL
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="facebook_url" type="url" value="{{ old('facebook_url', $settings->facebook_url) }}" maxlength="255">
        </label>
        <label class="grid gap-2 font-semibold">LinkedIn URL
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="linkedin_url" type="url" value="{{ old('linkedin_url', $settings->linkedin_url) }}" maxlength="255">
        </label>
        <label class="grid gap-2 font-semibold">TikTok URL
            <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="tiktok_url" type="url" value="{{ old('tiktok_url', $settings->tiktok_url) }}" maxlength="255">
        </label>
    </div>
    <label class="grid gap-2 font-semibold">Informasi publik lainnya
        <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="public_information" rows="5" maxlength="5000">{{ old('public_information', $settings->public_information) }}</textarea>
    </label>
    <button class="w-fit rounded-lg bg-blue-900 px-5 py-3 font-bold text-white hover:bg-blue-800" type="submit">Simpan pengaturan</button>
</form>
@endsection
