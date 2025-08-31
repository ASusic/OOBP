<?php

namespace App\Http\Controllers;

use App\Models\Rezervacija;
use Illuminate\Http\Request;

class KorisnikRezervacijaController extends Controller
{
    public function index()
    {
        $rez = Rezervacija::with('auto', 'recenzija')
            ->where('korisnik_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        return view('korisnik.rezervacije.index', compact('rez'));
    }
}


