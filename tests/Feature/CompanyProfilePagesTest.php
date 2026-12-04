<?php

namespace Tests\Feature;

use App\Models\CompanyProfileSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyProfilePagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_company_profile_pages_render_with_named_navigation(): void
    {
        $pages = [
            'company-profile.tentang-kami' => 'RAKIT RUANG',
            'company-profile.layanan' => 'Layanan yang tersedia',
            'company-profile.portofolio' => 'Proyek yang dipublikasikan',
            'company-profile.kontak' => 'Hubungi RAKIT RUANG',
        ];

        foreach ($pages as $routeName => $heading) {
            $response = $this->get(route($routeName));

            $response->assertOk()
                ->assertSee($heading)
                ->assertSee('href="'.route('company-profile.kontak').'"', false);
        }
    }

    public function test_public_pages_render_the_company_name_from_settings(): void
    {
        CompanyProfileSetting::query()->create([
            'company_name' => 'RAKIT RUANG',
            'tagline' => 'Ruang yang dirancang untuk hidup.',
        ]);

        foreach (['home', 'company-profile.tentang-kami', 'company-profile.layanan', 'company-profile.portofolio', 'company-profile.kontak'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('RAKIT RUANG');
        }

        $this->get(route('home'))
            ->assertSee('Ruang yang dirancang untuk hidup.');
    }

    public function test_missing_company_logo_uses_a_public_fallback_and_an_admin_notice(): void
    {
        Storage::fake('public');
        CompanyProfileSetting::query()->create([
            'company_name' => 'RAKIT RUANG',
            'logo_path' => 'company/missing.png',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('RR')
            ->assertDontSee('media/company/missing.png');

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('File logo tidak ditemukan di penyimpanan.')
            ->assertDontSee('media/company/missing.png');
    }

    public function test_every_customer_page_shows_admin_login_in_the_shared_footer(): void
    {
        $pages = [
            'home',
            'company-profile.tentang-kami',
            'company-profile.layanan',
            'company-profile.portofolio',
            'company-profile.kontak',
        ];

        foreach ($pages as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('Admin Login')
                ->assertSee('href="'.route('admin.login').'"', false);
        }
    }

    public function test_public_pages_do_not_publish_unverified_company_information(): void
    {
        $this->get(route('company-profile.kontak'))
            ->assertOk()
            ->assertSee('Belum diisi Admin')
            ->assertDontSee('+62 21 8976 5432')
            ->assertDontSee('majukonstruksi.co.id');
    }

    public function test_inquiry_forms_are_connected_to_named_post_routes(): void
    {
        $this->get(route('company-profile.kontak'))
            ->assertOk()
            ->assertSee('action="'.route('project-inquiries.store').'"', false)
            ->assertSee('name="project_scope"', false)
            ->assertSee('name="_token"', false);

        $this->get(route('company-profile.layanan'))
            ->assertOk()
            ->assertSee('action="'.route('project-inquiries.store-survey').'"', false)
            ->assertSee('name="survey_date"', false);
    }
}
