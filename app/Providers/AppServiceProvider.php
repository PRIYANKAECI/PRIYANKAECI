<?php

namespace App\Providers;

use App\Encryption\CustomEncrypter;
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Encrypter::class, function () {
            $key = config('app.key');
            if (str_starts_with($key, 'base64:')) { $key = base64_decode(substr($key, 7)); }
            return new CustomEncrypter($key);
        });
    }
}
