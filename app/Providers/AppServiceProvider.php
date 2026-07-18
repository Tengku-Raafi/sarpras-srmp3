<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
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
        // Paksa semua nama bulan/hari (format('F'), format('l'), dst),
        // diffForHumans() ("2 jam yang lalu"), dan isoFormat() pakai
        // Bahasa Indonesia di seluruh aplikasi — cukup diset sekali di
        // sini, tidak perlu ubah tiap view satu-satu.
        Carbon::setLocale('id');
    }
}