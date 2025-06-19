<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Blade::directive('canAccess', function ($expression) {
            return "<?php if(hasPermissionAccess($expression)): ?>";
        });

        Blade::directive('endcanAccess', function () {
            return "<?php endif; ?>";
        });
    }
}
