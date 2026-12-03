@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><h1 class="text-3xl font-bold">Pesan &amp; Permintaan Survei</h1><p class="mt-2 text-slate-600">Tinjau dan perbarui status permintaan yang masuk.</p></div>
</div>
<form class="mt-6 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4" method="GET">
    <label class="grid gap-1 text-sm font-semibold">Jenis
        <select class="rounded-lg border border-slate-300 px-3 py-2" name="source">
            <option value="">Semua jenis</option>
            <option value="contact" @selected(($filters['source'] ?? '') === 'contact')>Pesan kontak</option>
            <option value="survey" @selected(($filters['source'] ?? '') === 'survey')>Permintaan survei</option>
        </select>
    </label>
    <label class="grid gap-1 text-sm font-semibold">Status
        <select class="rounded-lg border border-slate-300 px-3 py-2" name="status">
            <option value="">Semua status</option>
            @foreach ($statuses as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach
        </select>
    </label>
    <button class="rounded-lg bg-blue-900 px-4 py-2 font-semibold text-white" type="submit">Terapkan</button>
    <a class="rounded-lg border border-slate-300 px-4 py-2 font-semibold" href="{{ route('admin.inquiries.index') }}">Reset</a>
</form>
<div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[760px] text-left text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Layanan</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Diterima</th><th class="px-4 py-3">Detail</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($inquiries as $inquiry)
                <tr>
                    <td class="px-4 py-4"><span class="font-semibold">{{ $inquiry->name }}</span><span class="block text-slate-500">{{ $inquiry->email ?: $inquiry->phone }}</span></td>
                    <td class="px-4 py-4">{{ $inquiry->source === 'survey' ? 'Survei' : 'Kontak' }}</td>
                    <td class="px-4 py-4">{{ $inquiry->service_type }}</td>
                    <td class="px-4 py-4">{{ $statuses[$inquiry->status] ?? $inquiry->status }}</td>
                    <td class="px-4 py-4">{{ $inquiry->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-4"><a class="font-semibold text-blue-800 hover:underline" href="{{ route('admin.inquiries.show', $inquiry) }}">Buka</a></td>
                </tr>
            @empty
                <tr><td class="px-4 py-10 text-center text-slate-500" colspan="6">Belum ada pesan yang sesuai filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $inquiries->links() }}</div>
@endsection
