<?php

namespace App\Providers;

use App\Models\CompanyProfileSetting;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ViewFacade::composer([
            'layouts.admin',
            'company_profile.home',
            'company_profile.tentang_kami.index',
            'company_profile.layanan.index',
            'company_profile.portofolio.index',
            'company_profile.kontak.index',
        ], function (View $view): void {
            $view->with('companyProfile', CompanyProfileSetting::current());
        });
    }
}
