<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCompanyProfileRequest;
use App\Models\AdminActivity;
use App\Models\CompanyProfileSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CompanyProfileSettingsController extends Controller
{
    public function edit(): View
    {
        $settings = CompanyProfileSetting::query()->find(1)
            ?? new CompanyProfileSetting(['company_name' => 'TUKANG AJA']);

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(UpdateCompanyProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $logo = $data['logo'] ?? null;
        unset($data['logo']);
        $settings = CompanyProfileSetting::query()->find(1)
            ?? new CompanyProfileSetting(['id' => 1, 'company_name' => 'TUKANG AJA']);
        $oldLogo = $settings->logo_path;

        if ($logo) {
            $data['logo_path'] = $logo->store('company', 'public');
        }

        $settings->fill($data)->save();

        if ($logo && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        AdminActivity::query()->create([
            'user_id' => $request->user()->id,
            'event' => 'company_profile.updated',
            'subject_type' => CompanyProfileSetting::class,
            'subject_id' => $settings->id,
            'description' => 'Pengaturan profil perusahaan diperbarui.',
        ]);

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan profil berhasil disimpan.');
    }
}
