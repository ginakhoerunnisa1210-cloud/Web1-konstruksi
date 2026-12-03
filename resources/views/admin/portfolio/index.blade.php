@extends('layouts.admin')

@section('title', 'Kelola Portofolio')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><h1 class="text-3xl font-bold">Portofolio</h1><p class="mt-2 text-slate-600">Proyek draft tidak akan terlihat oleh pengunjung.</p></div>
    <a class="rounded-lg bg-blue-900 px-4 py-2.5 font-semibold text-white hover:bg-blue-800" href="{{ route('admin.portfolio.create') }}">Tambah proyek</a>
</div>
<div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[760px] text-left text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-3">Proyek</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Lokasi</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($portfolios as $project)
                <tr>
                    <td class="px-4 py-4"><span class="font-semibold">{{ $project->title }}</span><span class="block text-slate-500">/{{ $project->slug }}</span></td>
                    <td class="px-4 py-4">{{ $project->category ?: '—' }}</td>
                    <td class="px-4 py-4">{{ $project->location ?: '—' }}</td>
                    <td class="px-4 py-4">{{ $project->status === 'published' ? 'Terpublikasi' : 'Draft' }}</td>
                    <td class="px-4 py-4">
                        <div class="flex gap-3">
                            <a class="font-semibold text-blue-800 hover:underline" href="{{ route('admin.portfolio.edit', $project) }}">Edit</a>
                            <form action="{{ route('admin.portfolio.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus proyek ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="font-semibold text-red-700 hover:underline" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="px-4 py-10 text-center text-slate-500" colspan="5">Belum ada proyek portofolio. Tidak ada data contoh yang dibuat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $portfolios->links() }}</div>
@endsection
