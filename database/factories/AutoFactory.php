<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Auto>
 */
class AutoFactory extends Factory
{
    public function definition()
    {
        return [
            'model' => $this->faker->word,
            'marka' => $this->faker->company,
            'godiste' => $this->faker->numberBetween(2015, 2024),
            'cijena_po_danu' => $this->faker->randomFloat(2, 50, 200),
            'kategorija_id' => \App\Models\Kategorija::factory(),
        ];
    }
}
