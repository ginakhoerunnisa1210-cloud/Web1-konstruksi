@extends('layouts.admin')

@section('title', 'Kelola Layanan')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><h1 class="text-3xl font-bold">Layanan</h1><p class="mt-2 text-slate-600">Kelola layanan yang tampil di website publik.</p></div>
    <a class="rounded-lg bg-blue-900 px-4 py-2.5 font-semibold text-white hover:bg-blue-800" href="{{ route('admin.services.create') }}">Tambah layanan</a>
</div>
<div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Tampilan publik</th><th class="px-4 py-3">Urutan</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($services as $service)
                <tr>
                    <td class="px-4 py-4"><span class="font-semibold">{{ $service->name }}</span><span class="block text-slate-500">/{{ $service->slug }}</span></td>
                    <td class="px-4 py-4">{{ $service->category ?: '—' }}</td>
                    <td class="px-4 py-4">{{ $service->is_active ? 'Aktif' : 'Tidak aktif' }}</td>
                    <td class="px-4 py-4">{{ $service->sort_order }}</td>
                    <td class="px-4 py-4">
                        <div class="flex gap-3">
                            <a class="font-semibold text-blue-800 hover:underline" href="{{ route('admin.services.edit', $service) }}">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="font-semibold text-red-700 hover:underline" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="px-4 py-10 text-center text-slate-500" colspan="5">Belum ada layanan. Tambahkan informasi resmi untuk menampilkannya ke publik.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $services->links() }}</div>
@endsection
