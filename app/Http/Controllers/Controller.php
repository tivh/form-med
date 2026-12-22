<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

abstract class Controller
{
    protected function downloadPrivateFile(string $path, ?string $name = null): BinaryFileResponse
    {
        // Stray output (BOM, whitespace, PHP notices) buffered before the response
        // would be prepended to the file and corrupt binaries such as images.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download(
            Storage::disk('private_uploads')->path($path),
            $name ?: basename($path)
        );
    }
}
