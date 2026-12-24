<?php

namespace Database\Factories;

use App\Models\Sesi;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sesi>
 */
class SesiFactory extends Factory
{
    public function definition(): array
    {
        $skill = Skill::inRandomOrder()->first()
            ?? Skill::factory()->create();

        $penerima = User::where('id', '!=', $skill->user_id)
            ->inRandomOrder()
            ->first() ?? User::factory()->create();

        $durasiJam = fake()->numberBetween(1, 3);

        $status = fake()->randomElement([
            'diajukan',
            'diterima',
            'ditolak',
            'dibatalkan',
        ]);

        if (
            in_array($status, ['diajukan', 'diterima'])
            && $penerima->saldoTersedia() < $durasiJam
        ) {
            $status = 'ditolak';
        }

        return [
            'skill_id' => $skill->id,
            'pemberi_id' => $skill->user_id,
            'penerima_id' => $penerima->id,
            'jadwal_mulai' => fake()->dateTimeBetween('+1 day', '+30 days'),
            'durasi_jam' => $durasiJam,
            'lokasi' => fake()->city(),
            'status' => $status,
            'konfirmasi_pemberi' => false,
            'konfirmasi_penerima' => false,
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
