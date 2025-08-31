<?php

namespace App\Http\Controllers;

use App\Models\Placanje;
use Illuminate\Http\Request;

class PlacanjeController extends Controller
{
    // Prikaz svih plaćanja
    public function index()
    {
        return response()->json(Placanje::all(), 200);
    }

    // Prikaz pojedinačnog plaćanja
    public function show($id)
    {
        $placanje = Placanje::findOrFail($id);
        return response()->json($placanje, 200);
    }

    // Dodavanje novog plaćanja
    public function store(Request $request)
    {
        $request->validate([
            'rezervacija_id' => 'required|exists:rezervacija,id',
            'iznos' => 'required|numeric|min:0',
            'nacin_placanja' => 'required|string'
        ]);

        $placanje = Placanje::create($request->all());

        return response()->json([
            'message' => 'Plaćanje uspješno dodano!',
            'data' => $placanje
        ], 201);
    }

    // Ažuriranje plaćanja
    public function update(Request $request, $id)
    {
        $placanje = Placanje::findOrFail($id);
        $placanje->update($request->all());

        return response()->json([
            'message' => 'Plaćanje uspješno ažurirano!',
            'data' => $placanje
        ], 200);
    }

    // Brisanje plaćanja
    public function destroy($id)
    {
        $placanje = Placanje::findOrFail($id);
        $placanje->delete();

        return response()->json(['message' => 'Plaćanje obrisano!'], 200);
    }
}
