<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Filesystem\Filesystem;

use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Ensure public/storage exists by copying from storage/app/public when the symlink is not present.
        $files = new Filesystem();
        $source = storage_path('app/public');
        $target = public_path('storage');

        try {
            if ($files->isDirectory($source) && ! $files->isDirectory($target)) {
                // Create target and copy files once (avoid repeated heavy work)
                $files->makeDirectory($target, 0755, true);
                $all = $files->allFiles($source);
                foreach ($all as $file) {
                    $relative = ltrim(str_replace($source, '', $file->getPathname()), DIRECTORY_SEPARATOR);
                    $dest = $target . DIRECTORY_SEPARATOR . $relative;
                    $destDir = dirname($dest);
                    if (! $files->isDirectory($destDir)) {
                        $files->makeDirectory($destDir, 0755, true);
                    }
                    if (! $files->exists($dest)) {
                        $files->copy($file->getPathname(), $dest);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Don't break the app if copy fails (permissions etc.) — log and continue.
            Log::warning('Failed to copy storage files to public/storage: ' . $e->getMessage());
        }
    }
}
