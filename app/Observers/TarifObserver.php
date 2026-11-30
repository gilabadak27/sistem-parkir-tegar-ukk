<?php

namespace App\Observers;

use App\Models\LogAktivitas;
use App\Models\Tarif;

class TarifObserver
{
    /**
     * Handle the Tarif "created" event.
     */
    public function created(Tarif $tarif): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tarif baru ditambahkan: '.$tarif->nama_tarif,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Tarif "updated" event.
     */
    public function updated(Tarif $tarif): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tarif diperbarui: '.$tarif->nama_tarif,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Tarif "deleted" event.
     */
    public function deleted(Tarif $tarif): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tarif dihapus: '.$tarif->nama_tarif,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Tarif "restored" event.
     */
    public function restored(Tarif $tarif): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tarif dikembalikan: '.$tarif->nama_tarif,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the Tarif "force deleted" event.
     */
    public function forceDeleted(Tarif $tarif): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tarif dihapus permanen: '.$tarif->nama_tarif,
            'waktu_aktivitas' => now(),
        ]);
    }
}
