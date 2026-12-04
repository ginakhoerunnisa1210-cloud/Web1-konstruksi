<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicMediaControllerTest extends TestCase
{
    public function test_uploaded_public_images_are_served_without_a_storage_symlink(): void
    {
        Storage::fake('public');

        foreach (['company', 'services', 'portfolio'] as $directory) {
            $path = UploadedFile::fake()->image('image.png')->store($directory, 'public');
            $filename = basename($path);

            $this->get(route('public-media.show', [
                'directory' => $directory,
                'filename' => $filename,
            ]))
                ->assertOk()
                ->assertHeader('Content-Type', 'image/png')
                ->assertHeader('X-Content-Type-Options', 'nosniff');
        }
    }

    public function test_public_media_route_rejects_missing_files_and_non_image_content(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('company/script.php', '<?php echo "no";');

        $this->get(route('public-media.show', [
            'directory' => 'company',
            'filename' => 'missing.png',
        ]))->assertNotFound();

        $this->get(route('public-media.show', [
            'directory' => 'company',
            'filename' => 'script.php',
        ]))->assertNotFound();

        $this->get('/media/other/private.png')->assertNotFound();
    }
}
