<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Placanje>
 */
class PlacanjeFactory extends Factory
{
    public function definition()
    {
        return [
            'rezervacija_id' => \App\Models\Rezervacija::factory(),
            'iznos' => $this->faker->randomFloat(2, 100, 2000),
            'nacin_placanja' => $this->faker->randomElement(['kartica', 'gotovina', 'paypal']),
        ];
    }
}
