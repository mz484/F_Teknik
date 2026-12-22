<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Fasilitas '.fake()->unique()->words(2, true),
            'description' => fake()->paragraph(),
            'image_path' => null,
        ];
    }
}
