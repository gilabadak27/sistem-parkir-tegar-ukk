<?php

namespace App\Observers;

use App\Models\Kendaraan;
use App\Models\LogAktivitas;

class KendaraanObserver
{
    /**
     * Handle the Kendaraan "created" event.
     */
    public function created(Kendaraan $kendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Kendaraan baru ditambahkan: '.$kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Kendaraan "updated" event.
     */
    public function updated(Kendaraan $kendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Kendaraan diperbarui: '.$kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Kendaraan "deleted" event.
     */
    public function deleted(Kendaraan $kendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Kendaraan dihapus: '.$kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Kendaraan "restored" event.
     */
    public function restored(Kendaraan $kendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Kendaraan dikembalikan: '.$kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Kendaraan "force deleted" event.
     */
    public function forceDeleted(Kendaraan $kendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Kendaraan dihapus permanen: '.$kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);
    }
}
