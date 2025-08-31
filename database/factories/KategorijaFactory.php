<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kategorija>
 */
class KategorijaFactory extends Factory
{
    public function definition()
    {
        return [
            'naziv' => $this->faker->randomElement(['Limuzina', 'SUV', 'Kabriolet', 'Kombi', 'Hatchback']),
        ];
    }
}
