<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicMediaController extends Controller
{
    public function show(string $directory, string $filename): BinaryFileResponse
    {
        if (! \in_array($directory, ['company', 'services', 'portfolio'], true)
            || \preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]*\z/', $filename) !== 1) {
            abort(404);
        }

        $disk = Storage::disk('public');
        $path = $directory.'/'.$filename;

        if (! $disk->exists($path)) {
            abort(404);
        }

        $fileInfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($disk->path($path));

        if (! \is_string($mimeType) || ! \in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            abort(404);
        }

        return response()->file($disk->path($path), [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
