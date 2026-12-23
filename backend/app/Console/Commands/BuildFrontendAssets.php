<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

#[Signature('frontend:build')]
#[Description('Build the local role/page CSS and JavaScript assets')]
class BuildFrontendAssets extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(Filesystem $files): int
    {
        $frontendResources = base_path('../frontend/resources');

        foreach (['css', 'js'] as $type) {
            $files->ensureDirectoryExists(public_path('assets/'.$type));
            $files->copyDirectory($frontendResources.'/'.$type, public_path('assets/'.$type));
        }
        $this->components->info('Frontend assets built.');

        return self::SUCCESS;
    }
}
