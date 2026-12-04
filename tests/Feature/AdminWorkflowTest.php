<?php

namespace Tests\Feature;

use App\Models\CompanyProfileSetting;
use App\Models\Portfolio;
use App\Models\ProjectInquiry;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_routes_require_authentication_and_admin_authorization(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_log_in_and_log_out_with_a_hashed_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'is_admin' => true,
            'password' => 'a-strong-test-password',
        ]);

        $this->assertTrue(Hash::check('a-strong-test-password', $admin->fresh()->password));

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'a-strong-test-password',
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('admin_activities', ['user_id' => $admin->id, 'event' => 'admin.login']);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
        $this->assertDatabaseHas('admin_activities', ['user_id' => $admin->id, 'event' => 'admin.logout']);
    }

    public function test_non_admin_account_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'member@example.test',
            'password' => 'a-strong-test-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'member@example.test',
            'password' => 'a-strong-test-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_rejects_an_incorrect_password_without_authenticating(): void
    {
        User::factory()->create([
            'email' => 'admin@example.test',
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_first_admin_can_be_created_with_a_hidden_console_password(): void
    {
        $this->artisan('admin:create', [
            '--name' => 'Bootstrap Admin',
            '--email' => 'bootstrap@example.test',
        ])
            ->expectsQuestion('Password admin (minimal 12 karakter)', 'testing-password-123')
            ->expectsQuestion('Ulangi password admin', 'testing-password-123')
            ->expectsOutputToContain('Password tidak ditampilkan.')
            ->doesntExpectOutputToContain('testing-password-123')
            ->assertSuccessful();

        $admin = User::query()->where('email', 'bootstrap@example.test')->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('testing-password-123', $admin->password));
    }

    public function test_first_admin_command_refuses_to_create_another_administrator(): void
    {
        User::factory()->create(['is_admin' => true]);

        $this->artisan('admin:create')
            ->expectsOutputToContain('Perintah ini hanya dapat membuat admin pertama.')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_can_create_update_and_delete_services_with_validated_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $this->post(route('admin.services.store'), [
            'name' => 'Pekerjaan Contoh',
            'slug' => 'pekerjaan-contoh',
            'category' => 'Kategori Uji',
            'summary' => 'Ringkasan uji.',
            'description' => 'Deskripsi uji.',
            'image' => UploadedFile::fake()->image('layanan.png'),
            'is_active' => '1',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('slug', 'pekerjaan-contoh')->firstOrFail();
        $oldImage = $service->image_path;
        $this->assertNotNull($oldImage);
        Storage::disk('public')->assertExists($oldImage);
        $imageUrl = route('public-media.show', [
            'directory' => 'services',
            'filename' => basename($oldImage),
        ]);
        $this->get(route('admin.services.edit', $service))
            ->assertOk()
            ->assertSee($imageUrl, false);
        $this->get(route('company-profile.layanan'))
            ->assertOk()
            ->assertSee('Pekerjaan Contoh')
            ->assertSee($imageUrl, false);

        $this->put(route('admin.services.update', $service), [
            'name' => 'Pekerjaan Diperbarui',
            'slug' => 'pekerjaan-diperbarui',
            'description' => 'Deskripsi terbaru.',
            'image' => UploadedFile::fake()->image('layanan-baru.png'),
            'sort_order' => 0,
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $this->assertSame('Pekerjaan Diperbarui', $service->name);
        $this->assertFalse($service->is_active);
        $this->get(route('company-profile.layanan'))
            ->assertOk()
            ->assertDontSee('Pekerjaan Diperbarui');
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($service->image_path);

        $this->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        Storage::disk('public')->assertMissing($service->image_path);
    }

    public function test_admin_can_manage_portfolio_and_only_published_projects_are_public(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post(route('admin.portfolio.store'), [
            'title' => 'Proyek Uji',
            'slug' => 'proyek-uji',
            'category' => 'Kategori uji',
            'location' => 'Lokasi uji',
            'description' => 'Deskripsi proyek uji.',
            'supporting_information' => 'Informasi tambahan uji.',
            'image' => UploadedFile::fake()->image('proyek.png'),
            'status' => 'draft',
        ])->assertRedirect(route('admin.portfolio.index'))
            ->assertSessionHas('success', 'Proyek berhasil disimpan sebagai draft. Ubah status ke Terpublikasi agar tampil di website.');

        $project = Portfolio::query()->where('slug', 'proyek-uji')->firstOrFail();
        $this->assertSame('draft', $project->status);
        Storage::disk('public')->assertExists($project->image_path);
        $imageUrl = route('public-media.show', [
            'directory' => 'portfolio',
            'filename' => basename($project->image_path),
        ]);
        $this->get(route('admin.portfolio.edit', $project))
            ->assertOk()
            ->assertSee($imageUrl, false);
        $this->get(route('company-profile.portofolio'))->assertDontSee('Proyek Uji');
        $this->get(route('home'))->assertOk()->assertDontSee('Proyek Uji');

        $this->put(route('admin.portfolio.update', $project), [
            'title' => 'Proyek Uji',
            'slug' => 'proyek-uji',
            'description' => 'Deskripsi proyek uji.',
            'location' => 'Lokasi uji',
            'status' => 'published',
        ])->assertRedirect(route('admin.portfolio.index'))
            ->assertSessionHas('success', 'Proyek berhasil diperbarui dan tampil di website.');

        $this->get(route('company-profile.portofolio'))
            ->assertOk()
            ->assertSee('Proyek Uji')
            ->assertSee('Lokasi uji')
            ->assertSee($imageUrl, false);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Proyek Uji')
            ->assertSee($imageUrl, false);

        $this->delete(route('admin.portfolio.destroy', $project))
            ->assertRedirect(route('admin.portfolio.index'));

        $this->assertDatabaseMissing('portfolios', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($project->image_path);
        $this->get(route('company-profile.portofolio'))->assertDontSee('Proyek Uji');
        $this->get(route('home'))->assertDontSee('Proyek Uji');
    }

    public function test_new_published_portfolio_is_visible_on_home_and_portfolio_pages(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post(route('admin.portfolio.store'), [
            'title' => 'Proyek Terpublikasi',
            'slug' => 'proyek-terpublikasi',
            'description' => 'Deskripsi proyek terpublikasi.',
            'status' => 'published',
        ])->assertRedirect(route('admin.portfolio.index'))
            ->assertSessionHas('success', 'Proyek berhasil ditambahkan dan langsung tampil di website.');

        $this->assertDatabaseHas('portfolios', [
            'slug' => 'proyek-terpublikasi',
            'status' => 'published',
        ]);

        foreach (['home', 'company-profile.portofolio'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('Proyek Terpublikasi');
        }
    }

    public function test_admin_can_update_company_profile_and_public_pages_reflect_it(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create([
            'email' => 'profile-admin@example.test',
            'password' => 'profile-test-password',
            'is_admin' => true,
        ]);
        $this->actingAs($admin);

        $this->put(route('admin.settings.update'), [
            'company_name' => 'RAKIT RUANG',
            'tagline' => 'Tagline resmi uji',
            'description' => 'Deskripsi resmi uji.',
            'about' => 'Profil resmi uji.',
            'logo' => UploadedFile::fake()->image('logo.png'),
            'address' => 'Alamat uji',
            'phone' => '08123456789',
            'email' => 'resmi@example.test',
            'whatsapp' => '628123456789',
            'business_hours' => 'Jam uji',
            'instagram_url' => 'https://instagram.com/example',
            'facebook_url' => 'https://facebook.com/example',
            'linkedin_url' => 'https://linkedin.com/company/example',
            'tiktok_url' => 'https://tiktok.com/@example',
            'public_information' => 'Info publik uji',
        ])->assertRedirect(route('admin.settings.edit'));

        $settings = CompanyProfileSetting::query()->firstOrFail();
        $this->assertSame('RAKIT RUANG', $settings->company_name);
        Storage::disk('public')->assertExists($settings->logo_path);
        $logoUrl = route('public-media.show', [
            'directory' => 'company',
            'filename' => basename($settings->logo_path),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('RAKIT RUANG')
            ->assertSee('Tagline resmi uji')
            ->assertSee('Deskripsi resmi uji.')
            ->assertSee($logoUrl, false);
        $this->get(route('company-profile.kontak'))
            ->assertOk()
            ->assertSee('Alamat uji')
            ->assertSee('resmi@example.test');
        $this->get(route('company-profile.tentang-kami'))
            ->assertOk()
            ->assertSee('Profil resmi uji')
            ->assertSee('Info publik uji');
        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee($logoUrl, false);
        $this->get($logoUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));
        $this->assertGuest();

        $this->post(route('admin.login.store'), [
            'email' => 'profile-admin@example.test',
            'password' => 'profile-test-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('RAKIT RUANG')
            ->assertSee($logoUrl, false);
    }

    public function test_admin_updates_the_existing_company_profile_record_when_its_id_is_not_one(): void
    {
        $settings = CompanyProfileSetting::query()->create(['company_name' => 'Nama sebelumnya']);
        $settings->forceFill(['id' => 2])->save();
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->put(route('admin.settings.update'), [
            'company_name' => 'RAKIT RUANG',
            'tagline' => 'Tagline terbaru',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseCount('company_profile_settings', 1);
        $this->assertDatabaseHas('company_profile_settings', [
            'id' => 2,
            'company_name' => 'RAKIT RUANG',
            'tagline' => 'Tagline terbaru',
        ]);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('RAKIT RUANG')
            ->assertSee('Tagline terbaru');
    }

    public function test_company_profile_social_links_must_use_https(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->put(route('admin.settings.update'), [
            'company_name' => 'RAKIT RUANG',
            'instagram_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('instagram_url');

        $this->assertDatabaseCount('company_profile_settings', 0);
    }

    public function test_admin_can_update_and_delete_incoming_messages(): void
    {
        $this->from(route('company-profile.kontak'))->post(route('project-inquiries.store'), [
            'name' => 'Pengirim Uji',
            'company_name' => 'Instansi Uji',
            'email' => 'pengirim@example.test',
            'phone' => '08123456789',
            'service_type' => 'Konsultasi umum',
            'project_location' => 'Lokasi uji',
            'project_scope' => 'Rincian uji.',
        ])->assertRedirect(route('company-profile.kontak'));

        $inquiry = ProjectInquiry::query()->firstOrFail();
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee('Pengirim Uji');

        $this->put(route('admin.inquiries.update', $inquiry), [
            'status' => 'in_progress',
            'admin_notes' => 'Catatan tindak lanjut.',
        ])->assertRedirect(route('admin.inquiries.show', $inquiry));

        $this->assertDatabaseHas('project_inquiries', [
            'id' => $inquiry->id,
            'status' => 'in_progress',
            'admin_notes' => 'Catatan tindak lanjut.',
            'status_updated_by' => $admin->id,
        ]);

        $this->delete(route('admin.inquiries.destroy', $inquiry))
            ->assertRedirect(route('admin.inquiries.index'));

        $this->assertDatabaseMissing('project_inquiries', ['id' => $inquiry->id]);
    }

    public function test_dashboard_counts_records_and_lists_recent_activity(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Service::query()->create([
            'name' => 'Layanan uji',
            'slug' => 'layanan-uji',
            'description' => 'Deskripsi.',
            'is_active' => true,
            'sort_order' => 0,
        ]);
        Portfolio::query()->create([
            'title' => 'Proyek uji',
            'slug' => 'proyek-uji-dashboard',
            'description' => 'Deskripsi.',
            'status' => 'draft',
        ]);
        ProjectInquiry::query()->create([
            'name' => 'Pengirim',
            'company_name' => 'Instansi',
            'email' => 'masuk@example.test',
            'phone' => '08123456789',
            'service_type' => 'Konsultasi',
            'project_location' => 'Lokasi',
            'project_scope' => 'Kebutuhan',
            'source' => 'contact',
        ]);
        $admin->adminActivities()->create([
            'event' => 'service.created',
            'description' => 'Layanan ditambahkan: Layanan uji',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Layanan uji')
            ->assertSee('Layanan ditambahkan: Layanan uji');
    }

    public function test_invalid_upload_is_rejected_without_creating_a_service(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post(route('admin.services.store'), [
            'name' => 'Layanan tidak valid',
            'slug' => 'layanan-tidak-valid',
            'description' => 'Deskripsi.',
            'image' => UploadedFile::fake()->create('script.php', 3, 'application/x-php'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('services', ['slug' => 'layanan-tidak-valid']);
    }
}
