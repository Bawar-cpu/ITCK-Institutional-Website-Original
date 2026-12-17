<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class PublishStorageToPublic extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:publish-files {--force : Overwrite files in public/storage}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy files from storage/app/public to public/storage so images are directly accessible.';

    public function handle(Filesystem $files)
    {
        $source = storage_path('app/public');
        $target = public_path('storage');

        if (! $files->isDirectory($source)) {
            $this->error('Source directory does not exist: ' . $source);
            return 1;
        }

        if (! $files->isDirectory($target)) {
            $this->info('Creating target directory: ' . $target);
            $files->makeDirectory($target, 0755, true);
        }

        $this->info('Copying files from: ' . $source . ' to ' . $target);

        $copied = 0;
        $all = $files->allFiles($source);
        foreach ($all as $file) {
            $relative = ltrim(str_replace($source, '', $file->getPathname()), DIRECTORY_SEPARATOR);

            $dest = $target . DIRECTORY_SEPARATOR . $relative;
            $destDir = dirname($dest);
            if (! $files->isDirectory($destDir)) {
                $files->makeDirectory($destDir, 0755, true);
            }

            if ($files->exists($dest) && ! $this->option('force')) {
                // skip existing
                continue;
            }

            $files->copy($file->getPathname(), $dest);
            $copied++;
        }

        $this->info("Copied {$copied} files to public/storage");
        return 0;
    }
}
