<?php

namespace App\Http\Controllers;

use App\Models\Rezervacija;

class AdminRezervacijaController extends Controller
{
    public function index()
    {
        $rezervacije = Rezervacija::with('auto', 'korisnik')->orderByDesc('created_at')->get();

        return view('admin.rezervacije.index', compact('rezervacije'));
    }
}
