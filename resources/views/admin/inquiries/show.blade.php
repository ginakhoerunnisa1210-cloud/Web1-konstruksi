@extends('layouts.admin')

@section('title', 'Detail Permintaan')

@section('content')
<a class="text-sm font-semibold text-blue-800 hover:underline" href="{{ route('admin.inquiries.index') }}">← Kembali ke pesan</a>
<div class="mt-4 flex flex-wrap items-start justify-between gap-4">
    <div><p class="text-sm text-slate-500">Permintaan #{{ $inquiry->id }}</p><h1 class="mt-1 text-3xl font-bold">{{ $inquiry->name }}</h1></div>
    <span class="rounded-full bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-900">{{ $inquiry->source === 'survey' ? 'Permintaan survei' : 'Pesan kontak' }}</span>
</div>
<div class="mt-7 grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-bold">Informasi pemohon</h2>
        <dl class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><dt class="text-sm text-slate-500">Perusahaan</dt><dd class="mt-1">{{ $inquiry->company_name ?: 'Tidak diisi' }}</dd></div>
            <div><dt class="text-sm text-slate-500">Email</dt><dd class="mt-1">{{ $inquiry->email ?: 'Tidak diisi' }}</dd></div>
            <div><dt class="text-sm text-slate-500">Telepon</dt><dd class="mt-1">{{ $inquiry->phone }}</dd></div>
            <div><dt class="text-sm text-slate-500">Layanan</dt><dd class="mt-1">{{ $inquiry->service_type }}</dd></div>
            <div><dt class="text-sm text-slate-500">Lokasi</dt><dd class="mt-1">{{ $inquiry->project_location ?: 'Tidak diisi' }}</dd></div>
            <div><dt class="text-sm text-slate-500">Tanggal survei</dt><dd class="mt-1">{{ $inquiry->survey_date?->format('d/m/Y') ?: 'Tidak ditentukan' }}</dd></div>
            <div><dt class="text-sm text-slate-500">Estimasi</dt><dd class="mt-1">{{ $inquiry->project_budget ?: 'Tidak diisi' }}</dd></div>
            <div><dt class="text-sm text-slate-500">Persetujuan survei</dt><dd class="mt-1">{{ $inquiry->survey_consent ? 'Ya' : 'Tidak' }}</dd></div>
        </dl>
        <div class="mt-6"><h3 class="font-semibold">Rincian kebutuhan</h3><p class="mt-2 whitespace-pre-line leading-relaxed text-slate-700">{{ $inquiry->project_scope ?: 'Tidak ada catatan.' }}</p></div>
    </section>
    <aside class="h-fit rounded-xl border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-bold">Tindak lanjut</h2>
        <form class="mt-4 grid gap-4" action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">
            @csrf
            @method('PUT')
            <label class="grid gap-2 text-sm font-semibold">Status
                <select class="rounded-lg border border-slate-300 px-3 py-2" name="status" required>
                    @foreach ($statuses as $value => $label)<option value="{{ $value }}" @selected(old('status', $inquiry->status) === $value)>{{ $label }}</option>@endforeach
                </select>
            </label>
            <label class="grid gap-2 text-sm font-semibold">Catatan internal
                <textarea class="rounded-lg border border-slate-300 px-3 py-2 font-normal" name="admin_notes" rows="5" maxlength="5000">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
            </label>
            <button class="rounded-lg bg-blue-900 px-4 py-2.5 font-semibold text-white hover:bg-blue-800" type="submit">Simpan perubahan</button>
        </form>
        <form class="mt-6 border-t border-slate-200 pt-5" action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Hapus pesan ini secara permanen?')">
            @csrf
            @method('DELETE')
            <button class="rounded-lg border border-red-300 px-4 py-2 font-semibold text-red-700 hover:bg-red-50" type="submit">Hapus pesan</button>
        </form>
    </aside>
</div>
@endsection
