<?php

namespace App\Http\Controllers;

use App\Models\Chave;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KeyImageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Chave $key): StreamedResponse
    {
        abort_unless($key->image_path, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($key->image_path), 404);

        $mimeType = $disk->mimeType($key->image_path) ?: 'application/octet-stream';
        abort_unless(in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return response()->stream(function () use ($disk, $key): void {
            $stream = $disk->readStream($key->image_path);

            if (is_resource($stream)) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
