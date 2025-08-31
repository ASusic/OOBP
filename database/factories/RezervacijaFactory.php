<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rezervacija>
 */
class RezervacijaFactory extends Factory
{
    public function definition()
    {
        $datum_pocetka = $this->faker->dateTimeBetween('now', '+1 month');
        $datum_zavrsetka = Carbon::parse($datum_pocetka)->addDays(rand(1, 14));

        return [
            'korisnik_id' => \App\Models\Korisnik::factory(),
            'auto_id' => \App\Models\Auto::factory(),
            'datum_pocetka' => $datum_pocetka,
            'datum_zavrsetka' => $datum_zavrsetka,
        ];
    }
}
