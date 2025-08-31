<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poruka extends Model
{
    use HasFactory;

    protected $table = 'poruka';

    protected $fillable = [
        'ime',
        'email',
        'predmet',
        'korisnik_id', 
        'poruka',
    ];

    public function korisnik()
    {
        return $this->belongsTo(Korisnik::class);
    }
}
