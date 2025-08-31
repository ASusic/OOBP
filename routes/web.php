<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RezervacijaController;
use App\Http\Controllers\KorisnikRezervacijaController;
use App\Http\Controllers\KategorijaController;
use App\Http\Controllers\AutoController;
use App\Http\Controllers\RecenzijaController;
use App\Http\Controllers\PorukaController;
use App\Http\Controllers\AdminRezervacijaController;
use App\Http\Controllers\FrontController;



Route::get('/', [FrontController::class, 'home'])->name('home');

// Autentifikacija
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Statičke stranice
Route::get('/o-nama', function () {
    return view('o-nama');
})->name('o-nama');

Route::get('/kontakt', function () {
    return view('kontakt');
})->name('kontakt');

// JAVNO
Route::get('/recenzije', [\App\Http\Controllers\RecenzijaController::class, 'publicIndex'])
    ->name('recenzije.public');


Route::get('/auti/{auto}/recenzije', [\App\Http\Controllers\RecenzijaController::class, 'byCar'])
    ->name('recenzije.byCar');

// (opciono) jedna recenzija
Route::get('/recenzije/{recenzija}', [\App\Http\Controllers\RecenzijaController::class, 'showPublic'])
    ->name('recenzije.showPublic');




// Slanje poruke (samo prijavljeni korisnici)
Route::post('/kontakt', [PorukaController::class, 'store'])->name('poruka.store')->middleware('auth');

// Korisničke rute (samo prijavljeni korisnici)
    Route::middleware(['auth'])->group(function () {
        Route::get('/moje-rezervacije', [RezervacijaController::class, 'index'])->name('moje.rezervacije');

      Route::get('/rezervacija/{rezervacija}/recenzija', [RecenzijaController::class, 'create'])
        ->name('recenzije.create')->middleware('auth'); ;

    Route::post('/rezervacija/{rezervacija}/recenzija', [RecenzijaController::class, 'store'])
        ->name('recenzije.store')->middleware('auth'); ;

    Route::get('/moje-recenzije', [RecenzijaController::class, 'mojeRecenzije'])
        ->name('moje-recenzije');

        Route::get('/kategorije', [KategorijaController::class, 'index'])->name('kategorija.index');
        Route::get('/kategorija/kreiraj', [KategorijaController::class, 'create'])->name('kategorija.create');
  
         // Korisnici mogu pregledati aute
    Route::get('/korisnik/auta', [\App\Http\Controllers\KorisnikAutoController::class, 'index'])
        ->name('korisnik.auta.index');

    // Pregled detalja jednog auta
    Route::get('/korisnik/auta/{auto}', [\App\Http\Controllers\KorisnikAutoController::class, 'show'])
        ->name('korisnik.auta.show');

    // Rezervacija auta (forma)
    Route::get('/korisnik/auta/{auto}/rezervisi', [\App\Http\Controllers\KorisnikAutoController::class, 'rezervisi'])
        ->name('korisnik.auta.rezervisi');

    // Spremanje rezervacije
    Route::post('/korisnik/auta/{auto}/rezervisi', [\App\Http\Controllers\KorisnikAutoController::class, 'storeRezervacija'])
        ->name('korisnik.auta.storeRezervacija');

        Route::get('/korisnik/rezervacije', [KorisnikRezervacijaController::class, 'index'])->name('korisnik.rezervacije.index');

        Route::get('/moje-poruke', [PorukaController::class, 'mojePoruke'])->name('korisnik.poruke');
        Route::delete('/moje-poruke/{id}', [PorukaController::class, 'destroy'])
            ->name('korisnik.poruke.destroy')
            ->middleware('auth'); 

    });

// Admin rute (samo prijavljeni admini)
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class]) // Eksplicitno navođenje klase
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        Route::get('/poruke', [PorukaController::class, 'index'])->name('poruke.index');
        Route::get('/poruke/{id}', [PorukaController::class, 'show'])->name('poruke.show');
        Route::post('/poruke/{id}/odgovor', [PorukaController::class, 'odgovori'])->name('poruke.odgovori');

       Route::resource('auta', \App\Http\Controllers\AutoController::class)->parameters([
            'auta' => 'auto'
            ]);


            
Route::get('/rezervacije', [AdminRezervacijaController::class, 'index'])
            ->name('rezervacije.index');  // Puni naziv rute: admin.rezervacije.index

        Route::get('kategorije/{kategorija}/vozila', [\App\Http\Controllers\KategorijaController::class, 'vozila'])->name('admin.kategorije.vozila');
        Route::resource('kategorije', KategorijaController::class)->parameters([
        'kategorije' => 'kategorija'
    ]);

// Promjena statusa rezervacije (admin)
Route::patch('/admin/rezervacije/{id}/status/{status}', [RezervacijaController::class, 'promijeniStatus'])
    ->name('admin.rezervacije.status');
    Route::patch('/rezervacije/{id}/odobri', [RezervacijaController::class, 'odobri'])->name('rezervacije.odobri');
Route::patch('/rezervacije/{id}/odbij', [RezervacijaController::class, 'odbij'])->name('rezervacije.odbij');


    });

