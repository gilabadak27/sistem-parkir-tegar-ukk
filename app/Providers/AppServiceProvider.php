<?php

namespace App\Providers;

use App\Models\AreaParkir;
use App\Models\JenisKendaraan;
use App\Models\Kendaraan;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use App\Observers\AreaParkirObserver;
use App\Observers\jenisKendaraanObserver;
use App\Observers\KendaraanObserver;
use App\Observers\TarifObserver;
use App\Observers\TransaksiObserver;
use App\Observers\UserObserver;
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
        //
        Transaksi::observe(TransaksiObserver::class);
        User::observe(UserObserver::class);
        AreaParkir::observe(AreaParkirObserver::class);
        JenisKendaraan::observe(JenisKendaraanObserver::class);
        Tarif::observe(TarifObserver::class);
        Kendaraan::observe(KendaraanObserver::class);
    }
}
