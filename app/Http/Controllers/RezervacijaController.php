<?php

namespace App\Http\Controllers;

use App\Models\Rezervacija;
use Illuminate\Http\Request;

class RezervacijaController extends Controller
{
    // Prikaz svih rezervacija
    public function index()
    {
        return response()->json(Rezervacija::all(), 200);
    }

    // Dodavanje nove rezervacije
public function store(Request $request, $rezervacija_id)
{
    try {
        $rezervacija = Rezervacija::where('id', $rezervacija_id)
            ->where('korisnik_id', Auth::id())
            ->where('status', 'odobreno')
            ->whereDoesntHave('recenzija')
            ->firstOrFail();

        $validated = $request->validate([
            'komentar' => 'required|string|max:500',
            'ocjena' => 'required|integer|min:1|max:5',
        ]);

        Recenzija::create([
            'auto_id' => $rezervacija->auto_id,
            'korisnik_id' => Auth::id(),
            'komentar' => $validated['komentar'],
            'ocjena' => $validated['ocjena'],
        ]);

        return redirect()->route('korisnik.rezervacije.index')
            ->with('success', 'Recenzija uspješno dodana!');
            
    } catch (\Exception $e) {
        return back()->with('error', 'Došlo je do greške: ' . $e->getMessage());
    }
}

    


    // Prikaz jedne rezervacije
    public function show($id)
    {
        $rezervacija = Rezervacija::findOrFail($id);
        return response()->json($rezervacija, 200);
    }

    // Ažuriranje rezervacije
    public function update(Request $request, $id)
    {
        $rezervacija = Rezervacija::findOrFail($id);
        $rezervacija->update($request->all());

        return response()->json([
            'message' => 'Rezervacija uspješno ažurirana!',
            'data' => $rezervacija
        ], 200);
    }

    // Brisanje rezervacije
    public function destroy($id)
    {
        $rezervacija = Rezervacija::findOrFail($id);
        $rezervacija->delete();

        return response()->json(['message' => 'Rezervacija obrisana!'], 200);
    }

    // Promjena statusa rezervacije (odobri/odbij)
public function promijeniStatus($id, $status)
{
    $rezervacija = Rezervacija::findOrFail($id);

    // Dozvoljeni statusi
    if (!in_array($status, ['odobreno', 'odbijeno'])) {
        return response()->json(['message' => 'Nevažeći status.'], 400);
    }

    $rezervacija->status = $status;
    $rezervacija->save();

    return response()->json([
        'message' => "Rezervacija je $status!",
        'data' => $rezervacija
    ], 200);
}

// Odobri rezervaciju
public function odobri($id)
{
    $rezervacija = Rezervacija::findOrFail($id);
    $rezervacija->status = 'odobrena';
    $rezervacija->save();

    return redirect()->back()->with('success', 'Rezervacija je odobrena.');
}

// Odbij rezervaciju
public function odbij($id)
{
    $rezervacija = Rezervacija::findOrFail($id);
    $rezervacija->status = 'odbijena';
    $rezervacija->save();

    return redirect()->back()->with('success', 'Rezervacija je odbijena.');
}


}
