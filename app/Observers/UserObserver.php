<?php

namespace App\Observers;

use App\Models\LogAktivitas;
use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'User baru ditambahkan: '.$user->name,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'User diperbarui: '.$user->name,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'User dihapus: '.$user->name,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'User dikembalikan: '.$user->name,
            'waktu_aktivitas' => now(),
        ]);
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'User dihapus permanen: '.$user->name,
            'waktu_aktivitas' => now(),
        ]);
    }
}
