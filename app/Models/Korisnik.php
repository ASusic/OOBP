<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Korisnik extends Authenticatable
{
    use HasFactory;

    protected $table = 'korisnik'; // Eksplicitno definiramo tabelu

    protected $fillable = [
        'ime', 'prezime', 'email', 'lozinka', 'is_admin'
    ];
    

    protected $hidden = ['lozinka', 'remember_token'];

    public function getAuthPassword()
{
    return $this->lozinka;
}


    public function rezervacije()
    {
        return $this->hasMany(Rezervacija::class);
    }

    public function recenzije()
    {
        return $this->hasMany(Recenzija::class);
    }
}
