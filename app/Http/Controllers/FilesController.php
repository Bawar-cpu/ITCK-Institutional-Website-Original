<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilesController extends Controller
{
    /**
     * Serve files from the public disk (storage/app/public).
     * This is a fallback when the public/storage symlink is not available.
     */
    public function show($path)
    {
        $path = urldecode($path);

        // basic sanitization
        if (strpos($path, '..') !== false) {
            abort(404);
        }

        // Allow only a whitelist of folders to be served through this proxy
        $allowedPrefixes = ['labs/', 'students/', 'teachers/', 'research_files/', 'admins/'];
        $allowed = false;
        foreach ($allowedPrefixes as $prefix) {
            if (str_starts_with($path, $prefix) || str_starts_with($path, trim($prefix, '/'))) {
                $allowed = true;
                break;
            }
        }

        if (! $allowed) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);

        // Return the file with sensible cache headers for public files
        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
