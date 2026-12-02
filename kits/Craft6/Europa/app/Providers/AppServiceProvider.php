<?php

namespace App\Providers;

use CraftCms\Cms\Support\Facades\ProjectConfig;
use Illuminate\Support\ServiceProvider;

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
        // The hosted demos' project files are read-only, so keep project config
        // changes in the database instead of writing them to config/craft/project.
        if (env('CRAFT_EPHEMERAL')) {
            ProjectConfig::writeYamlAutomatically(false);
        }
    }
}
