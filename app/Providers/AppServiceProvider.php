<?php

namespace App\Providers;

use App\Support\SafeValueBinder;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;
use PhpOffice\PhpSpreadsheet\Cell\Cell;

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
        Carbon::setLocale('id');

        // Semua export Excel: teks dari pengguna tidak boleh jadi rumus
        Cell::setValueBinder(new SafeValueBinder());
    }
}