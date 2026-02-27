<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Blade;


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
        // Force HTTPS in production environment
        if (config('app.env') === 'production') {
            URL::forceRootUrl(config('app.url'));
            URL::forceScheme('https');
        }

        Blade::directive('activeClass', function ($route) {
            return "<?php echo request()->routeIs($route) ? 'active' : ''; ?>";
        });

        if (class_exists(\L5Swagger\L5SwaggerServiceProvider::class)) {
            app()->register(\L5Swagger\L5SwaggerServiceProvider::class);
        }
    }
}
