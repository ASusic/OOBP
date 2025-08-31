<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rezervacija extends Model
{
    use HasFactory;

    protected $table = 'rezervacija';

    protected $fillable = [
        'korisnik_id', 'auto_id', 'datum_pocetka', 'datum_zavrsetka', 'status', 'ukupna_cijena'
    ];

    public function korisnik()
    {
        return $this->belongsTo(Korisnik::class);
    }

    public function auto()
    {
        return $this->belongsTo(Auto::class);
    }

    public function placanje()
    {
        return $this->hasOne(Placanje::class);
    }

  public function recenzija()
    {
        // relacija preko rezervacija_id
        return $this->hasOne(Recenzija::class, 'rezervacija_id', 'id');
    }



}

