<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategorija extends Model
{
    use HasFactory;

    protected $table = 'kategorija';

    protected $fillable = ['naziv'];

     public function auta()
    {
        return $this->hasMany(Auto::class, 'kategorija_id');
    }
}

