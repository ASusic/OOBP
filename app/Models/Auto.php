<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Auto extends Model
{
    use HasFactory;

    protected $table = 'auto';

    protected $fillable = [
        'model', 'marka', 'godiste', 'cijena_po_danu', 'kategorija_id',  'slika'
    ];

    public function kategorija()
    {
        return $this->belongsTo(Kategorija::class, 'kategorija_id');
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
