<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FuncionarioPhotoController extends Controller
{
    public function __invoke(Funcionario $funcionario): StreamedResponse
    {
        return $this->streamPhoto($funcionario);
    }

    public function own(Request $request): StreamedResponse
    {
        $funcionario = Funcionario::query()
            ->where('email', $request->user()->email)
            ->firstOrFail();

        return $this->streamPhoto($funcionario);
    }

    private function streamPhoto(Funcionario $funcionario): StreamedResponse
    {
        abort_unless($funcionario->foto_path, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($funcionario->foto_path), 404);

        $mimeType = $disk->mimeType($funcionario->foto_path) ?: 'application/octet-stream';
        abort_unless(in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return response()->stream(function () use ($disk, $funcionario): void {
            $stream = $disk->readStream($funcionario->foto_path);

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
