<?php

namespace Database\Factories;

use App\Models\KategoriSkill;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'kategori_skill_id' => KategoriSkill::inRandomOrder()->value('id'),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'level' => fake()->randomElement([
                'pemula',
                'menengah',
                'mahir',
            ]),
            'photo' => null,
        ];
    }
}
