<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route as RouteFacade;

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
        // Register authorization policies
        $this->registerPolicies();

        // Ensure the 'role' middleware alias is registered early so routes can use 'role:...' syntax.
        if (method_exists($this->app, 'make')) {
            $router = $this->app->make('router');
            if (method_exists($router, 'aliasMiddleware')) {
                $router->aliasMiddleware('role', \App\Http\Middleware\RoleMiddleware::class);
            }
        }
    }

    /**
     * Register model policies
     */
    protected function registerPolicies(): void
    {
        $policies = [
            \App\Models\Event::class => \App\Policies\EventPolicy::class,
            \App\Models\Guest::class => \App\Policies\GuestPolicy::class,
            \App\Models\Vendor::class => \App\Policies\VendorPolicy::class,
        ];

        foreach ($policies as $model => $policy) {
            \Illuminate\Support\Facades\Gate::policy($model, $policy);
        }
    }
}
