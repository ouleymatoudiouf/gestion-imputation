<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indice extends Model
{
    use HasFactory;

    // Colonnes que l'on peut remplir via create() ou update()
    protected $fillable = ['nom'];

    // Relation : un indice peut avoir plusieurs agents
    public function agents()
    {
        // Indique explicitement la clé étrangère 'indice_id' si besoin
        return $this->hasMany(Agent::class, 'indice_id');
    }
}
