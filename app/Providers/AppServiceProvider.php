<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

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
        // Set default locale and timezone globally for Carbon and App
        Carbon::setLocale('id');
        config(['app.locale' => 'id']);
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');

        // Blade Directive for Date only (e.g. 02 Agustus 2026)
        Blade::directive('tglIndo', function ($expression) {
            return "<?php 
                if ($expression) {
                    echo \Carbon\Carbon::parse($expression)->locale('id')->translatedFormat('d F Y');
                } else {
                    echo '-';
                }
            ?>";
        });

        // Blade Directive for Date & Time (e.g. 02 Agustus 2026 10:24 WIB)
        Blade::directive('waktuIndo', function ($expression) {
            return "<?php 
                if ($expression) {
                    echo \Carbon\Carbon::parse($expression)->locale('id')->translatedFormat('d F Y H:i') . ' WIB';
                } else {
                    echo '-';
                }
            ?>";
        });

        // Gate before callback for Super-Admin bypass
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super-Admin') ? true : null;
        });
    }
}
