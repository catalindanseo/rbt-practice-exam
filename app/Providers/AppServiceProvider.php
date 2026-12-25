<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        //every link uses the public address of the website, whatever address the visitor came from
        if ($url = config('site.url')) {
            URL::forceRootUrl($url);
            URL::forceScheme(parse_url($url, PHP_URL_SCHEME));
        }
    }
}
