<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveServiceRequest;
use App\Models\AdminActivity;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->orderBy('sort_order')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.create', ['service' => new Service]);
    }

    public function store(SaveServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($image) {
            $data['image_path'] = $image->store('services', 'public');
        }

        $service = Service::query()->create($data);
        $this->recordActivity($request, 'service.created', $service, 'Layanan ditambahkan: '.$service->name);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(SaveServiceRequest $request, Service $service): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $oldImage = $service->image_path;

        if ($image) {
            $data['image_path'] = $image->store('services', 'public');
        }

        $service->update($data);

        if ($image && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        $this->recordActivity($request, 'service.updated', $service, 'Layanan diperbarui: '.$service->name);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service): RedirectResponse
    {
        $this->recordActivity($request, 'service.deleted', $service, 'Layanan dihapus: '.$service->name);
        $imagePath = $service->image_path;
        $service->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    private function recordActivity(Request $request, string $event, Service $service, string $description): void
    {
        AdminActivity::query()->create([
            'user_id' => $request->user()->id,
            'event' => $event,
            'subject_type' => Service::class,
            'subject_id' => $service->id,
            'description' => $description,
        ]);
    }
}
