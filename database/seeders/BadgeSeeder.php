<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Badge;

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
