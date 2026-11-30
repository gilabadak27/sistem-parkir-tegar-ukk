<?php

namespace App\Observers;

use App\Models\AreaParkir;
use App\Models\LogAktivitas;

class AreaParkirObserver
{
    /**
     * Handle the AreaParkir "created" event.
     */
    public function created(AreaParkir $areaParkir): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Area parkir baru ditambahkan: '.$areaParkir->nama_area,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the AreaParkir "updated" event.
     */
    public function updated(AreaParkir $areaParkir): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Area parkir diperbarui: '.$areaParkir->nama_area,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the AreaParkir "deleted" event.
     */
    public function deleted(AreaParkir $areaParkir): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Area parkir dihapus: '.$areaParkir->nama_area,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the AreaParkir "restored" event.
     */
    public function restored(AreaParkir $areaParkir): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Area parkir dikembalikan: '.$areaParkir->nama_area,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the AreaParkir "force deleted" event.
     */
    public function forceDeleted(AreaParkir $areaParkir): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Area parkir dihapus permanen: '.$areaParkir->nama_area,
            'waktu_aktivitas' => now(),
        ]);
    }
}
