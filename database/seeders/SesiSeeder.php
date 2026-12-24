<?php

namespace Database\Seeders;

use App\Models\Sesi;
use Illuminate\Database\Seeder;

class SesiSeeder extends Seeder
{
    public function run(): void
    {
        Sesi::factory(20)->create();
    }
}
