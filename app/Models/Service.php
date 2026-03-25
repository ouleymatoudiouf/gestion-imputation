<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Nom de la table si ce n'est pas le nom par défaut 'services'
    // protected $table = 'services';

    // Colonnes qui peuvent être remplies via create() ou update()
    protected $fillable = ['libelle'];

    // Si tu veux gérer les relations avec Agent
    public function agents()
    {
        return $this->hasMany(Agent::class);
    }
}
