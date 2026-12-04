<?php

use App\Http\Controllers\Admin\CompanyProfileSettingsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\ProjectInquiryManagementController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Auth\AdminAuthenticatedSessionController;
use App\Http\Controllers\ProjectInquiryController;
use App\Http\Controllers\PublicCompanyProfileController;
use App\Http\Controllers\PublicMediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicCompanyProfileController::class, 'home'])->name('home');
Route::get('/media/{directory}/{filename}', [PublicMediaController::class, 'show'])
    ->whereIn('directory', ['company', 'services', 'portfolio'])
    ->where('filename', '[A-Za-z0-9][A-Za-z0-9._-]*')
    ->name('public-media.show');

Route::get('/tentang-kami', [PublicCompanyProfileController::class, 'about'])
    ->name('company-profile.tentang-kami');

Route::get('/layanan', [PublicCompanyProfileController::class, 'services'])
    ->name('company-profile.layanan');

Route::get('/portofolio', [PublicCompanyProfileController::class, 'portfolio'])
    ->name('company-profile.portofolio');

Route::get('/kontak', [PublicCompanyProfileController::class, 'contact'])
    ->name('company-profile.kontak');

Route::post('/kontak/permintaan', [ProjectInquiryController::class, 'storeContact'])
    ->name('project-inquiries.store');

Route::post('/layanan/permintaan-survei', [ProjectInquiryController::class, 'storeSurvey'])
    ->name('project-inquiries.store-survey');

Route::get('/admin/login', [AdminAuthenticatedSessionController::class, 'create'])
    ->name('admin.login');
Route::post('/admin/login', [AdminAuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AdminAuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::resource('inquiries', ProjectInquiryManagementController::class)
        ->only(['index', 'show', 'update', 'destroy'])
        ->parameters(['inquiries' => 'inquiry']);
    Route::resource('services', AdminServiceController::class)
        ->except(['show'])
        ->parameters(['services' => 'service']);
    Route::resource('portfolio', AdminPortfolioController::class)
        ->except(['show'])
        ->parameters(['portfolio' => 'portfolio']);
    Route::get('/settings', [CompanyProfileSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [CompanyProfileSettingsController::class, 'update'])->name('settings.update');
});
