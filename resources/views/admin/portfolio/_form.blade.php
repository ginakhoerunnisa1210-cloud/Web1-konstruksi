<form class="mt-6 grid max-w-3xl gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7" action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEditing)@method('PUT')@endif
    <label class="grid gap-2 font-semibold">Nama proyek
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="title" value="{{ old('title', $portfolio->title ?? '') }}" maxlength="180" required>
    </label>
    <label class="grid gap-2 font-semibold">Slug URL
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="slug" value="{{ old('slug', $portfolio->slug ?? '') }}" maxlength="200" required>
    </label>
    <label class="grid gap-2 font-semibold">Kategori <span class="font-normal text-slate-500">Opsional</span>
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="category" value="{{ old('category', $portfolio->category ?? '') }}" maxlength="100">
    </label>
    <label class="grid gap-2 font-semibold">Lokasi <span class="font-normal text-slate-500">Opsional</span>
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="location" value="{{ old('location', $portfolio->location ?? '') }}" maxlength="255">
    </label>
    <label class="grid gap-2 font-semibold">Deskripsi
        <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="description" rows="5" maxlength="10000" required>{{ old('description', $portfolio->description ?? '') }}</textarea>
    </label>
    <label class="grid gap-2 font-semibold">Informasi pendukung <span class="font-normal text-slate-500">Opsional</span>
        <textarea class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="supporting_information" rows="4" maxlength="10000">{{ old('supporting_information', $portfolio->supporting_information ?? '') }}</textarea>
    </label>
    <label class="grid gap-2 font-semibold">Tanggal proyek <span class="font-normal text-slate-500">Opsional</span>
        <input class="w-fit rounded-lg border border-slate-300 px-4 py-3 font-normal" name="project_date" type="date" value="{{ old('project_date', isset($portfolio->project_date) ? $portfolio->project_date->toDateString() : '') }}">
    </label>
    @if ($isEditing && $portfolio->image_path && Storage::disk('public')->exists($portfolio->image_path))<img class="h-48 w-fit rounded-lg object-cover" src="{{ route('public-media.show', ['directory' => dirname($portfolio->image_path), 'filename' => basename($portfolio->image_path)]) }}" alt="Gambar {{ $portfolio->title }}">@endif
    <label class="grid gap-2 font-semibold">Gambar proyek <span class="font-normal text-slate-500">JPEG, PNG, atau WebP, maksimal 5 MB</span>
        <input class="rounded-lg border border-slate-300 px-4 py-3 font-normal" name="image" type="file" accept="image/jpeg,image/png,image/webp">
    </label>
    <label class="grid gap-2 font-semibold">Status publikasi
        <select class="w-fit rounded-lg border border-slate-300 px-4 py-3 font-normal" name="status" required>
            <option value="draft" @selected(old('status', $portfolio->status ?? 'draft') === 'draft')>Draft — tidak tampil publik</option>
            <option value="published" @selected(old('status', $portfolio->status ?? 'draft') === 'published')>Terpublikasi</option>
        </select>
    </label>
    <div class="flex flex-wrap gap-3">
        <button class="rounded-lg bg-blue-900 px-5 py-3 font-bold text-white hover:bg-blue-800" type="submit">Simpan proyek</button>
        <a class="rounded-lg border border-slate-300 px-5 py-3 font-semibold" href="{{ route('admin.portfolio.index') }}">Batal</a>
    </div>
</form>
