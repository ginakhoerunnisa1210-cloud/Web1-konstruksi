<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class PublicCompanyProfileController extends Controller
{
    public function home(): View
    {
        return view('company_profile.home', [
            'services' => Service::query()->active()->orderBy('sort_order')->orderBy('name')->limit(3)->get(),
            'portfolios' => Portfolio::query()->published()->orderByDesc('project_date')->orderByDesc('id')->limit(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('company_profile.tentang_kami.index');
    }

    public function services(): View
    {
        return view('company_profile.layanan.index', [
            'services' => Service::query()->active()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function portfolio(): View
    {
        return view('company_profile.portofolio.index', [
            'portfolios' => Portfolio::query()->published()->orderByDesc('project_date')->orderByDesc('id')->get(),
        ]);
    }

    public function contact(): View
    {
        return view('company_profile.kontak.index');
    }
}
