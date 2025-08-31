<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KorisnikController;
use App\Http\Controllers\AutoController;
use App\Http\Controllers\KategorijaController;
use App\Http\Controllers\RezervacijaController;
use App\Http\Controllers\PlacanjeController;
use App\Http\Controllers\RecenzijaController;
use App\Http\Controllers\PorukaController;


Route::name('api.')->group(function () {
    Route::apiResource('korisnici', KorisnikController::class);
    Route::apiResource('auti', AutoController::class);
    Route::apiResource('kategorije', KategorijaController::class);
    Route::apiResource('rezervacije', RezervacijaController::class);
    Route::apiResource('placanja', PlacanjeController::class);
    Route::apiResource('recenzije', RecenzijaController::class);
    Route::post('poruke/{id}/odgovori', [PorukaController::class, 'odgovori']);
});