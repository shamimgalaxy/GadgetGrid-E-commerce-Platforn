<?php

namespace App\Providers;

use App\Models\Category;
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
        View::composer('website.includes.header', function ($view) {
            $menuCategories = Category::where('status', 1)
                ->with(['subCategories' => fn ($query) => $query->where('status', 1)->orderBy('name')])
                ->orderBy('name')
                ->get();

            $view->with('menuCategories', $menuCategories);
        });
    }
}