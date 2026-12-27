<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Sesi;
use App\Models\User;

class BadgeService
{
    public static function cek(User $user): void
    {
        $totalJam = (int) Sesi::where('pemberi_id', $user->id)
            ->where('status', 'selesai')
            ->sum('durasi_jam');

        $user->badges()->syncWithoutDetaching(
            Badge::where('syarat_jam', '<=', $totalJam)->pluck('id')->all()
        );
    }
}
