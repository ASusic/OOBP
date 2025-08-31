<?php

namespace App\Http\Controllers;

use App\Models\Kategorija;
use Illuminate\Http\Request;

class KategorijaController extends Controller
{
    // Dohvati sve kategorije
    public function index()
{
    $kategorije = Kategorija::all();
    return view('admin.kategorije.index', compact('kategorije'));
}
      // Prikaz forme za kreiranje nove kategorije
    public function create()
    {
        return view('admin.kategorije.create');
    }

    // Prikaz forme za uređivanje kategorije
    public function edit(Kategorija $kategorija)  // Parametar se zove $kategorija (jednina)
    {
        return view('admin.kategorije.edit', compact('kategorija'));  // Prosleđujemo $kategorija (jednina)
    }

        // Ažuriraj kategoriju
    public function update(Request $request, $id)
{
    $kategorija = Kategorija::findOrFail($id);
    $kategorija->update($request->all());

    return redirect()->route('admin.kategorije.index');
}


    // Kreiraj novu kategoriju
    public function store(Request $request)
    {
        $request->validate([
            'naziv' => 'required|string|max:255|unique:kategorija,naziv',
        ]);

        $kategorija = Kategorija::create($request->all());

           return redirect()->route('admin.kategorije.index');
    }

    // Dohvati jednu kategoriju po ID-u
    public function show(Kategorija $kategorija)
    {
        return response()->json($kategorija, 200);
    }

    // Obriši kategoriju
    public function destroy($id)
{
    $kategorija = Kategorija::findOrFail($id);
    $kategorija->delete();

    return redirect()->route('admin.kategorije.index');
}

public function vozila(Kategorija $kategorija)
{
    $auta = $kategorija->auta()->paginate(10);
    return view('admin.kategorije.vozila', compact('auta', 'kategorija'));
}


}
