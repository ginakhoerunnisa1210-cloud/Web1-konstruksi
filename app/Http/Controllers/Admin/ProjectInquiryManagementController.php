<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateInquiryStatusRequest;
use App\Models\AdminActivity;
use App\Models\ProjectInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectInquiryManagementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:new,in_progress,handled,archived'],
            'source' => ['nullable', 'in:contact,survey'],
        ]);

        $inquiries = ProjectInquiry::query()
            ->with('statusUpdatedBy')
            ->when($filters['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where('status', $status))
            ->when($filters['source'] ?? null, fn (Builder $query, string $source): Builder => $query->where('source', $source))
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'filters' => $filters,
            'statuses' => $this->statuses(),
        ]);
    }

    public function show(ProjectInquiry $inquiry): View
    {
        return view('admin.inquiries.show', [
            'inquiry' => $inquiry->load('statusUpdatedBy'),
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(UpdateInquiryStatusRequest $request, ProjectInquiry $inquiry): RedirectResponse
    {
        $inquiry->update([
            ...$request->validated(),
            'status_updated_by' => $request->user()->id,
        ]);

        AdminActivity::query()->create([
            'user_id' => $request->user()->id,
            'event' => 'inquiry.updated',
            'subject_type' => ProjectInquiry::class,
            'subject_id' => $inquiry->id,
            'description' => 'Status permintaan #'.$inquiry->id.' diperbarui.',
        ]);

        return redirect()->route('admin.inquiries.show', $inquiry)->with('success', 'Permintaan berhasil diperbarui.');
    }

    public function destroy(Request $request, ProjectInquiry $inquiry): RedirectResponse
    {
        AdminActivity::query()->create([
            'user_id' => $request->user()->id,
            'event' => 'inquiry.deleted',
            'subject_type' => ProjectInquiry::class,
            'subject_id' => $inquiry->id,
            'description' => 'Permintaan #'.$inquiry->id.' dihapus.',
        ]);

        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Permintaan berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function statuses(): array
    {
        return [
            'new' => 'Baru',
            'in_progress' => 'Diproses',
            'handled' => 'Selesai',
            'archived' => 'Diarsipkan',
        ];
    }
}
