<?php

namespace App\Http\Controllers;

use App\Models\Poruka;
use Illuminate\Http\Request;

class PorukaController extends Controller
{
   public function store(Request $request)
{
    $request->validate([
        'ime' => 'required|string|max:255',
        'email' => 'required|email',
        'predmet' => 'required|string|max:255',
        'poruka' => 'required|string',
    ]);

    Poruka::create([
        'ime' => $request->ime,
        'email' => $request->email,
        'predmet' => $request->predmet,
        'poruka' => $request->poruka,
        'korisnik_id' => auth()->id(), // <--- ovdje dodaješ ID ulogovanog korisnika
    ]);

    return redirect()->back()->with('success', 'Poruka je poslana.');
}


public function index()
{
    $poruke = Poruka::all();
    return view('admin.poruke.index', compact('poruke'));
}

public function show($id)
{
    $poruka = Poruka::findOrFail($id);
    return view('admin.poruke.show', compact('poruka'));
}

public function odgovori(Request $request, $id)
{
    $poruka = Poruka::findOrFail($id);
    $poruka->odgovor = $request->input('odgovor');
    $poruka->odgovoreno = true;
    $poruka->save();

    return redirect()->route('admin.poruke.index')->with('success', 'Odgovoreno na poruku.');
}

public function mojePoruke()
{
    $korisnikId = auth()->id(); // Trenutno prijavljeni korisnik
    $poruke = Poruka::where('korisnik_id', $korisnikId)->latest()->get();

    return view('korisnik.poruke', compact('poruke'));
}

public function destroy($id)
{
    $poruka = Poruka::findOrFail($id);

    // Provjera da li poruka pripada trenutnom korisniku
    if ($poruka->korisnik_id !== auth()->id()) {
        abort(403, 'Nemate dozvolu da obrišete ovu poruku.');
    }

    $poruka->delete();

    return redirect()->route('korisnik.poruke')
        ->with('success', 'Poruka je uspješno obrisana.');
}


}
