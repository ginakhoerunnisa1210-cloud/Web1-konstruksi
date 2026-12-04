<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePortfolioRequest;
use App\Models\AdminActivity;
use App\Models\Portfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolio.index', [
            'portfolios' => Portfolio::query()->latest()->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolio.create', ['portfolio' => new Portfolio]);
    }

    public function store(SavePortfolioRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $image->store('portfolio', 'public');
        }

        $portfolio = Portfolio::query()->create($data);
        $this->recordActivity($request, 'portfolio.created', $portfolio, 'Proyek portofolio ditambahkan: '.$portfolio->title);

        $message = $portfolio->status === 'published'
            ? 'Proyek berhasil ditambahkan dan langsung tampil di website.'
            : 'Proyek berhasil disimpan sebagai draft. Ubah status ke Terpublikasi agar tampil di website.';

        return redirect()->route('admin.portfolio.index')->with('success', $message);
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolio.edit', compact('portfolio'));
    }

    public function update(SavePortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $oldImage = $portfolio->image_path;

        if ($image) {
            $data['image_path'] = $image->store('portfolio', 'public');
        }

        $portfolio->update($data);

        if ($image && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        $this->recordActivity($request, 'portfolio.updated', $portfolio, 'Proyek diperbarui: '.$portfolio->title);

        $message = $portfolio->status === 'published'
            ? 'Proyek berhasil diperbarui dan tampil di website.'
            : 'Perubahan tersimpan. Proyek berstatus draft dan tidak tampil di website.';

        return redirect()->route('admin.portfolio.index')->with('success', $message);
    }

    public function destroy(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->recordActivity($request, 'portfolio.deleted', $portfolio, 'Proyek dihapus: '.$portfolio->title);
        $imagePath = $portfolio->image_path;
        $portfolio->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.portfolio.index')->with('success', 'Proyek berhasil dihapus.');
    }

    private function recordActivity(Request $request, string $event, Portfolio $portfolio, string $description): void
    {
        AdminActivity::query()->create([
            'user_id' => $request->user()->id,
            'event' => $event,
            'subject_type' => Portfolio::class,
            'subject_id' => $portfolio->id,
            'description' => $description,
        ]);
    }
}
