<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class LaboratoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Laboratorium '.Str::title(fake()->unique()->words(2, true));

        return [
            'study_program_id' => StudyProgram::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'location' => 'Gedung '.fake()->randomElement(['A', 'B', 'C', 'D']).' Lt. '.fake()->numberBetween(1, 4),
            'capacity' => fake()->numberBetween(16, 48),
            'head_name' => fake()->name(),
            'description' => fake()->paragraph(),
            'image_path' => null,
        ];
    }

    public function forProgram(StudyProgram $program): static
    {
        return $this->state(fn () => ['study_program_id' => $program->id]);
    }
}
