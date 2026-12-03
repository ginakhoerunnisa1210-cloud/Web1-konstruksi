<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CompanyProfilePagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_company_profile_pages_render_with_named_navigation(): void
    {
        $pages = [
            'company-profile.tentang-kami' => 'TUKANG AJA',
            'company-profile.layanan' => 'Layanan yang tersedia',
            'company-profile.portofolio' => 'Proyek yang dipublikasikan',
            'company-profile.kontak' => 'Hubungi TUKANG AJA',
        ];

        foreach ($pages as $routeName => $heading) {
            $response = $this->get(route($routeName));

            $response->assertOk()
                ->assertSee($heading)
                ->assertSee('href="'.route('company-profile.kontak').'"', false);
        }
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
