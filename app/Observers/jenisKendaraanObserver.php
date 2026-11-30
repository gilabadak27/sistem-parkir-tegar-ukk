<?php

namespace App\Observers;

use App\Models\JenisKendaraan;
use App\Models\LogAktivitas;

class jenisKendaraanObserver
{
    /**
     * Handle the JenisKendaraan "created" event.
     */
    public function created(JenisKendaraan $jenisKendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Jenis kendaraan baru ditambahkan: '.$jenisKendaraan->nama_jenis,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the JenisKendaraan "updated" event.
     */
    public function updated(JenisKendaraan $jenisKendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Jenis kendaraan diperbarui: '.$jenisKendaraan->nama_jenis,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the JenisKendaraan "deleted" event.
     */
    public function deleted(JenisKendaraan $jenisKendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Jenis kendaraan dihapus: '.$jenisKendaraan->nama_jenis,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the JenisKendaraan "restored" event.
     */
    public function restored(JenisKendaraan $jenisKendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Jenis kendaraan dikembalikan: '.$jenisKendaraan->nama_jenis,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the JenisKendaraan "force deleted" event.
     */
    public function forceDeleted(JenisKendaraan $jenisKendaraan): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Jenis kendaraan dihapus permanen: '.$jenisKendaraan->nama_jenis,
            'waktu_aktivitas' => now(),
        ]);
    }
}
