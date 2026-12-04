<form class="mt-6 grid max-w-3xl gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7" action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEditing)@method('PUT')@endif
    <label class="grid gap-2 font-semibold">Nama layanan
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="name" value="{{ old('name', $service->name ?? '') }}" maxlength="160" required>
    </label>
    <label class="grid gap-2 font-semibold">Slug URL
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="slug" value="{{ old('slug', $service->slug ?? '') }}" maxlength="180" required>
    </label>
    <label class="grid gap-2 font-semibold">Kategori <span class="font-normal text-slate-500">Opsional</span>
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="category" value="{{ old('category', $service->category ?? '') }}" maxlength="100">
    </label>
    <label class="grid gap-2 font-semibold">Ringkasan <span class="font-normal text-slate-500">Opsional</span>
        <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="summary" rows="2" maxlength="500">{{ old('summary', $service->summary ?? '') }}</textarea>
    </label>
    <label class="grid gap-2 font-semibold">Deskripsi
        <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="description" rows="6" maxlength="10000" required>{{ old('description', $service->description ?? '') }}</textarea>
    </label>
    @if ($isEditing && $service->image_path && Storage::disk('public')->exists($service->image_path))<img class="h-48 w-fit rounded-lg object-cover" src="{{ route('public-media.show', ['directory' => dirname($service->image_path), 'filename' => basename($service->image_path)]) }}" alt="Gambar {{ $service->name }}">@endif
    <label class="grid gap-2 font-semibold">Gambar <span class="font-normal text-slate-500">JPEG, PNG, atau WebP, maksimal 5 MB</span>
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="image" type="file" accept="image/jpeg,image/png,image/webp">
    </label>
    <label class="grid gap-2 font-semibold">Urutan tampilan
        <input class="w-40 rounded-lg border border-slate-300 px-4 py-3 font-normal" name="sort_order" type="number" min="0" max="10000" value="{{ old('sort_order', $service->sort_order ?? 0) }}">
    </label>
    <label class="flex items-center gap-3 font-semibold"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $service->is_active ?? true))> Tampilkan sebagai layanan aktif di website publik</label>
    <div class="flex flex-wrap gap-3">
        <button class="rounded-lg bg-blue-900 px-5 py-3 font-bold text-white hover:bg-blue-800" type="submit">Simpan layanan</button>
        <a class="rounded-lg border border-slate-300 px-5 py-3 font-semibold" href="{{ route('admin.services.index') }}">Batal</a>
    </div>
</form>
