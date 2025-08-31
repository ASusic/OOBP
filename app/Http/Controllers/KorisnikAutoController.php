<?php

namespace App\Http\Controllers;

use App\Models\Auto;
use App\Models\Rezervacija;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KorisnikAutoController extends Controller
{
    // Lista svih auta (bez paginacije)
    public function index()
    {
        $auta = Auto::with('kategorija')->get();
        return view('korisnik.auta.index', compact('auta'));
    }

    // Detalji jednog auta + forma za rezervaciju
    public function show(Auto $auto)
    {
        $auto->load('kategorija');
        return view('korisnik.auta.show', compact('auto'));
    }

    // Kreiraj rezervaciju (sa provjerom zauzeća)
    public function rezervisi(Request $request, Auto $auto)
    {
        $request->validate([
            'datum_pocetka' => ['required', 'date', 'after_or_equal:today'],
            'datum_zavrsetka' => ['required', 'date', 'after:datum_pocetka'],
        ]);

        $datumPocetka = Carbon::parse($request->datum_pocetka);
        $datumZavrsetka = Carbon::parse($request->datum_zavrsetka);

        // Provjera preklapanja: postoji li rezervacija za isti auto gdje se periodi sijeku?
        $zauzeto = Rezervacija::where('auto_id', $auto->id)
            ->whereIn('status', ['na cekanju', 'potvrđena'])
            ->where(function ($q) use ($datumPocetka, $datumZavrsetka) {
                $q->whereDate('datum_pocetka', '<=', $datumPocetka)
                  ->whereDate('datum_zavrsetka', '>=', $datumZavrsetka);
            })
            ->exists();

        if ($zauzeto) {
            return back()->with('error', 'Odabrani termini su zauzeti za ovo vozilo. Pokušaj drugi period.');
        }

        // Izračun cijene: broj dana * cijena_po_danu
        $brojDana = $datumPocetka->diffInDays($datumZavrsetka); // npr. 2025-08-01 -> 2025-08-05 = 4 dana
        if ($brojDana < 1) {
            return back()->with('error', 'Minimalno trajanje rezervacije je 1 dan.');
        }

        $ukupno = $brojDana * (float) $auto->cijena_po_danu;

        Rezervacija::create([
            'auto_id'      => $auto->id,
            'korisnik_id'  => auth()->id(),
            'datum_pocetka'     => $datumPocetka->toDateString(),
            'datum_zavrsetka'     => $datumZavrsetka->toDateString(),
            'status'       => 'na cekanju',
            'ukupna_cijena'=> $ukupno,
        ]);

        return redirect()
            ->route('korisnik.auta.show', $auto->id)
            ->with('success', 'Zahtjev za rezervaciju je poslan! Čeka odobrenje.');
    }

    public function storeRezervacija(Request $request, Auto $auto)
    {
        $request->validate([
            'datum_pocetka' => 'required|date|after_or_equal:today',
            'datum_zavrsetka' => 'required|date|after:datum_pocetka',
        ]);

        // izračunaj broj dana
        $days = \Carbon\Carbon::parse($request->datum_pocetka)
            ->diffInDays(\Carbon\Carbon::parse($request->datum_zavrsetka));

        $ukupna_cijena = $days * $auto->cijena_po_danu;

        Rezervacija::create([
            'auto_id'       => $auto->id,
            'korisnik_id'   => auth()->id(),
            'datum_pocetka'      => $request->datum_pocetka,
            'datum_zavrsetka'      => $request->datum_zavrsetka,
            'status'        => 'na cekanju',
            'ukupna_cijena' => $ukupna_cijena,
        ]);

        return redirect()->route('korisnik.rezervacije.index')
            ->with('success', 'Rezervacija uspješno kreirana!');
    }
}
