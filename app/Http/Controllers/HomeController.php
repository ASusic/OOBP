<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auto;
use App\Models\Recenzija;

class HomeController extends Controller
{
    public function index()
    {
        $automobili = Auto::with('kategorija')->get();
        $recenzije = Recenzija::with('korisnik')->get();

        return view('home', compact('automobili', 'recenzije'));
    }
}
