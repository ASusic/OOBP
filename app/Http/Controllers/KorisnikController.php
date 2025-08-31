<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Korisnik;

class KorisnikController extends Controller
{
    public function index()
    {
        return response()->json(Korisnik::all(), 200);
    }

    public function store(Request $request)
    {
        $korisnik = Korisnik::create($request->all());
        return response()->json($korisnik, 201);
    }

    public function show($id)
    {
        return response()->json(Korisnik::findOrFail($id), 200);
    }

    public function update(Request $request, $id)
    {
        $korisnik = Korisnik::findOrFail($id);
        $korisnik->update($request->all());
        return response()->json($korisnik, 200);
    }

    public function destroy($id)
    {
        Korisnik::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
