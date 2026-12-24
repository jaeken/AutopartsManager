<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
        View::composer(['categories.fields', 'suppliers.fields', 'parts.fields'], function ($view) {
            // A rejected field may contain an array. Only redisplay single values.
            $values = old();
            foreach ($values as $field => $value) {
                if (!is_scalar($value)) {
                    $values[$field] = '';
                }
            }

            $view->with('values', $values);
        });
    }
}
