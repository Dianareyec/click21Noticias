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
        View::composer('news.layout', function ($view): void {
            $socials = collect(config('socials', []))
                ->filter(fn ($url) => is_string($url)
                    && filter_var($url, FILTER_VALIDATE_URL)
                    && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true));

            $view
                ->with('socials', $socials)
                ->with('categories', Category::where('is_active', true)->orderBy('name')->get());
        });
    }
}
