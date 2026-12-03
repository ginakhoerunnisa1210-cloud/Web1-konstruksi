<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ProjectInquirySubmissionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_contact_form_persists_a_valid_project_inquiry(): void
    {
        $inquiry = [
            'name' => 'Pemohon Contoh',
            'company_name' => 'Perusahaan Contoh',
            'email' => 'pemohon@example.test',
            'phone' => '081234567890',
            'service_type' => 'gedung',
            'project_location' => 'Jakarta',
            'project_budget' => '2.000 m2',
            'project_scope' => 'Konsultasi pembangunan gedung.',
            'survey_consent' => '1',
        ];

        $response = $this->from(route('company-profile.kontak'))
            ->post(route('project-inquiries.store'), $inquiry);

        $response->assertRedirect(route('company-profile.kontak'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('project_inquiries', [
            'name' => 'Pemohon Contoh',
            'email' => 'pemohon@example.test',
            'service_type' => 'gedung',
            'survey_consent' => true,
            'source' => 'contact',
        ]);
    }

    public function test_contact_form_rejects_invalid_input_without_persisting_an_inquiry(): void
    {
        $response = $this->from(route('company-profile.kontak'))
            ->post(route('project-inquiries.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'service_type' => 'unknown',
            ]);

        $response->assertRedirect(route('company-profile.kontak'))
            ->assertSessionHasErrors(['name', 'company_name', 'email', 'phone', 'project_location', 'project_scope']);

        $this->assertDatabaseCount('project_inquiries', 0);
    }

    public function test_survey_form_persists_a_valid_survey_request(): void
    {
        $response = $this->from(route('company-profile.layanan'))
            ->post(route('project-inquiries.store-survey'), [
                'name' => 'Pemohon Survei',
                'phone' => '081234567891',
                'survey_date' => today()->addDay()->toDateString(),
                'service_type' => 'infrastruktur',
                'project_location' => 'Bandung',
                'project_scope' => 'Mohon jadwalkan survei lokasi.',
            ]);

        $response->assertRedirect(route('company-profile.layanan'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('project_inquiries', [
            'name' => 'Pemohon Survei',
            'phone' => '081234567891',
            'service_type' => 'infrastruktur',
            'project_location' => 'Bandung',
            'source' => 'survey',
        ]);
    }

    public function test_survey_form_rejects_past_dates_without_persisting_an_inquiry(): void
    {
        $response = $this->from(route('company-profile.layanan'))
            ->post(route('project-inquiries.store-survey'), [
                'name' => 'Pemohon Survei',
                'phone' => '081234567891',
                'survey_date' => today()->subDay()->toDateString(),
                'service_type' => 'gedung',
            ]);

        $response->assertRedirect(route('company-profile.layanan'))
            ->assertSessionHasErrors('survey_date');

        $this->assertDatabaseCount('project_inquiries', 0);
    }
}
