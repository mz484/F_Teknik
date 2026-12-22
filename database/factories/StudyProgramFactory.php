<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'name' => Str::headline($slug),
            'slug' => $slug,
            'degree' => fake()->randomElement(['S1', 'S2', 'S3']),
            'description' => fake()->paragraph(),
        ];
    }
}
