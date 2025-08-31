<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Placanje extends Model
{
    use HasFactory;

    protected $table = 'placanje';

    protected $fillable = [
        'rezervacija_id', 'iznos', 'nacin_placanja', 'status'
    ];

    public function rezervacija()
    {
        return $this->belongsTo(Rezervacija::class);
    }
}
