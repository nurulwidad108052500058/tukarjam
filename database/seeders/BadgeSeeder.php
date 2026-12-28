<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Mentor Pemula' => 5, 'Mentor Aktif' => 10, 'Mentor Andal' => 25] as $nama => $jam) {
            Badge::firstOrCreate(
                ['nama' => $nama],
                ['syarat_jam' => $jam, 'deskripsi' => "Mengajar total $jam jam"],
            );
        }
    }
}
