<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivity;
use App\Models\CompanyProfileSetting;
use App\Models\Portfolio;
use App\Models\ProjectInquiry;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $settings = CompanyProfileSetting::query()->first();
        $missingProfileFields = collect([
            'deskripsi perusahaan' => 'description',
            'tentang perusahaan' => 'about',
            'alamat' => 'address',
            'nomor telepon' => 'phone',
            'email' => 'email',
        ])->filter(fn (string $attribute): bool => blank($settings?->getAttribute($attribute)))->keys();

        return view('admin.dashboard', [
            'messageCount' => ProjectInquiry::query()->where('source', 'contact')->count(),
            'surveyCount' => ProjectInquiry::query()->where('source', 'survey')->count(),
            'serviceCount' => Service::query()->count(),
            'portfolioCount' => Portfolio::query()->count(),
            'activities' => AdminActivity::query()->with('user')->latest()->orderByDesc('id')->limit(10)->get(),
            'missingProfileFields' => $missingProfileFields,
        ]);
    }
}
