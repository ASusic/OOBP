<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recenzija>
 */
class RecenzijaFactory extends Factory
{
    public function definition()
    {
        return [
            'auto_id' => \App\Models\Auto::factory(),
            'korisnik_id' => \App\Models\Korisnik::factory(),
            'ocjena' => $this->faker->numberBetween(1, 5),
            'komentar' => $this->faker->sentence(),
        ];
    }
}
