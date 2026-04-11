<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('access-admin', fn (User $user) => $user->isAdmin());

        View::composer('*', function ($view): void {
            $view->with('navigationCategories', Category::query()->orderBy('sort_order')->get());
            $view->with('navigationCities', City::query()->orderBy('sort_order')->get());
            $view->with('listingConditions', [
                'New',
                'Used - Like New',
                'Used - Good',
                'Used - Fair',
                'Service',
            ]);
        });
    }
}
