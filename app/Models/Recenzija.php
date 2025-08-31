<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recenzija extends Model
{
    use HasFactory;

    protected $table = 'recenzija';

    protected $fillable = [
        'auto_id', 'korisnik_id', 'komentar', 'ocjena', 'rezervacija_id'
    ];

    public function auto()
    {
        return $this->belongsTo(Auto::class);
    }

    public function korisnik()
    {
        return $this->belongsTo(Korisnik::class);
    }

    public function rezervacija()
    {
        return $this->belongsTo(Rezervacija::class, 'rezervacija_id');
    }
}
