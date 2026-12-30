<?php

namespace Fusion\Console\Uninstaller;

use File;
use Fusion\Services\Builders\GeneratedModels;

class DeleteModelFiles
{
    /**
     * Execute the command.
     *
     * @return void
     */
    public function handle()
    {
        File::delete(glob(GeneratedModels::path('Collections').'/*.php'));
        File::delete(glob(GeneratedModels::path('Fieldsets').'/*.php'));
        File::delete(glob(GeneratedModels::path('Forms').'/*.php'));
        File::delete(glob(GeneratedModels::path('Navigation').'/*.php'));
        File::delete(glob(GeneratedModels::path('Settings').'/*.php'));
        File::delete(glob(GeneratedModels::path('Singles').'/*.php'));
        File::delete(glob(GeneratedModels::path('Taxonomies').'/*.php'));
        File::delete(glob(GeneratedModels::path('Replicators').'/*.php'));
    }
}
