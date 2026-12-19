<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicStorageController extends Controller
{
    /**
     * Serve public storage files when the web server symlink is missing or bypassed.
     */
    public function __invoke(Request $request, string $path): BinaryFileResponse
    {
        $decoded = str_replace('\\', '/', rawurldecode($path));
        $normalized = ltrim(trim($decoded), '/');

        if ($normalized === '' || str_contains($normalized, "\0")) {
            abort(404);
        }

        $segments = explode('/', $normalized);
        if (in_array('.', $segments, true) || in_array('..', $segments, true)) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($normalized)) {
            abort(404);
        }

        $rootPath = realpath($disk->path(''));
        $filePath = realpath($disk->path($normalized));

        if ($rootPath === false || $filePath === false || ! is_file($filePath)) {
            abort(404);
        }

        if (! str_starts_with($filePath, rtrim($rootPath, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)) {
            abort(404);
        }

        return response()->file($filePath);
    }
}
