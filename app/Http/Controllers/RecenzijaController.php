<?php

namespace App\Http\Controllers;

use App\Models\Recenzija;
use App\Models\Rezervacija;
use App\Models\Auto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecenzijaController extends Controller
{
    public function __construct()
    {
        
        $this->middleware('auth')->except(['publicIndex', 'byCar', 'showPublic']);
    }

        public function create(Rezervacija $rezervacija)
    {
        // Provjera da korisnik ima pravo ostaviti recenziju
        if($rezervacija->korisnik_id !== auth()->id() || $rezervacija->status !== 'odobrena') {
            abort(403, 'Nemate pravo ostaviti recenziju za ovu rezervaciju.');
        }

        // Provjera da recenzija već ne postoji za ovu rezervaciju
        if($rezervacija->recenzija) {
            return redirect()->route('moje-recenzije')
                ->with('error', 'Već ste ostavili recenziju za ovu rezervaciju.');
        }

        return view('korisnik.recenzije.create', compact('rezervacija'));
    }

        // Spremanje recenzije
    public function store(Request $request, Rezervacija $rezervacija)
    {
       

        // Ponovna provjera prava
        if($rezervacija->korisnik_id !== auth()->id() || $rezervacija->status !== 'odobrena') {
            abort(403, 'Nemate pravo ostaviti recenziju za ovu rezervaciju.');
        }

        $request->validate([
            'ocjena' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        // Kreiranje recenzije
        Recenzija::create([
            'auto_id' => $rezervacija->auto_id,
            'korisnik_id' => auth()->id(),
            'rezervacija_id' => $rezervacija->id,
            'ocjena' => $request->ocjena,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('moje-recenzije')
            ->with('success', 'Hvala! Vaša recenzija je uspješno dodana.');

              
    }

    public function mojeRecenzije()
    {
        $recenzije = Auth::user()->recenzije()->with('auto')->latest()->get();
        return view('korisnik.recenzije.index', compact('recenzije'));
    }

public function publicIndex(Request $request)
{
    $query = Recenzija::with(['auto', 'korisnik'])->latest();

    if ($request->filled('auto_id')) {
        $query->where('auto_id', (int) $request->auto_id);
    }
    if ($request->filled('min_ocjena')) {
        $query->where('ocjena', '>=', (int) $request->min_ocjena);
    }

    switch ($request->get('sort')) {
        case 'najvise':  $query->orderBy('ocjena', 'desc')->orderBy('id', 'desc'); break;
        case 'najmanje': $query->orderBy('ocjena', 'asc')->orderBy('id', 'desc');  break;
        default:         $query->latest();
    }

    $recenzije = $query->paginate(10)->withQueryString();
    $auti = \App\Models\Auto::orderBy('marka')->orderBy('model')->get(['id','marka','model','godiste']);

    // >>> koristi NOVI view naziv:
    return view('korisnik.recenzije.public_index', compact('recenzije','auti'));

}


public function byCar(Auto $auto, Request $request)
{
    $recenzije = Recenzija::with(['auto','korisnik'])
        ->where('auto_id', $auto->id)
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('recenzije.by_car', compact('recenzije', 'auto'));
}

// (opciono) javni prikaz jedne recenzije
public function showPublic(Recenzija $recenzija)
{
    $recenzija->load(['auto','korisnik']);
    return view('recenzije.show', compact('recenzija'));
}

   



}
