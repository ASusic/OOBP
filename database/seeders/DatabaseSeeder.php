<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Korisnik;
use App\Models\Kategorija;
use App\Models\Auto;
use App\Models\Rezervacija;
use App\Models\Placanje;
use App\Models\Recenzija;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Korisnik::factory(10)->create();
        Kategorija::factory(5)->create();
        Auto::factory(10)->create();
        Rezervacija::factory(10)->create();
        Placanje::factory(10)->create();
        Recenzija::factory(10)->create();
    }
}
