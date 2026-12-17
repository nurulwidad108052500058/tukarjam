<?php

namespace Database\Seeders;

use App\Models\KategoriSkill;
use Illuminate\Database\Seeder;

class KategoriSkillSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Desain',
            'Coding',
            'Bahasa',
            'Akademik',
            'Musik',
            'Public Speaking',
        ];

        foreach ($kategori as $nama) {
            KategoriSkill::firstOrCreate([
                'nama' => $nama,
            ]);
        }
    }
}
