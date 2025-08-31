<?php

namespace App\Http\Controllers;

use App\Models\Auto;

class FrontController extends Controller
{
    public function home()
    {
        // sanity check (po želji na 2 sekunde):
        // dd('FrontController@home HIT');

        $auta = Auto::withAvg('recenzije', 'ocjena')
            ->latest('id')
            ->take(6)
            ->get();

        return view('home', compact('auta')); // <— NEMOJ zaboraviti "return"
    }
}
