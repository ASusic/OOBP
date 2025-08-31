<?php

namespace App\Http\Controllers;


use App\Models\Auto;
use App\Models\Kategorija;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class AutoController extends Controller
{
    // Prikaz svih auta
    public function index()
    {
        $auta = Auto::with('kategorija')->get();
        return view('admin.auta.index', compact('auta'));
    }

    // Forma za dodavanje auta
    public function create()
    {
        $kategorije = Kategorija::all();
        return view('admin.auta.create', compact('kategorije'));
    }

    // Spremanje auta
   public function store(Request $request)
{
    $data = $request->validate([
        'model'          => 'required|string|max:255',
        'marka'          => 'required|string|max:255',
        'godiste'        => 'required|integer',
        'cijena_po_danu' => 'required|numeric',
        'kategorija_id'  => 'required|exists:kategorija,id', // tabela "kategorija"
        'slika'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('slika')) {
        $data['slika'] = $request->file('slika')->store('auta', 'public');
    }

    Auto::create($data); // <-- važno: koristi $data

    return redirect()->route('admin.auta.index')
        ->with('success', 'Vozilo uspješno dodano!');
}

    // Forma za uređivanje auta
    public function edit(Auto $auto)
    {
        $kategorije = Kategorija::all();
        return view('admin.auta.edit', compact('auto', 'kategorije'));
    }

    // Ažuriranje auta
public function update(Request $request, Auto $auto)
{
    $data = $request->validate([
        'model'          => 'required|string|max:255',
        'marka'          => 'required|string|max:255',
        'godiste'        => 'required|integer',
        'cijena_po_danu' => 'required|numeric',
        'kategorija_id'  => 'required|exists:kategorija,id',
        'slika'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('slika')) {
        if ($auto->slika) {
            Storage::disk('public')->delete($auto->slika);
        }
        $data['slika'] = $request->file('slika')->store('auta', 'public');
    }

    $auto->update($data); // <-- važno: koristi $data

    return redirect()->route('admin.auta.index')
        ->with('success', 'Vozilo uspješno ažurirano!');
}

    

    // Brisanje auta
   
    public function destroy($id)
{
    $auto = Auto::findOrFail($id); // (mala ispravka imena varijable)

    if ($auto->slika) {
        Storage::disk('public')->delete($auto->slika);
    }

    $auto->delete();
    return redirect()->route('admin.auta.index')->with('success', 'Vozilo obrisano.');
}
}