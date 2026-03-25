<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    protected $fillable = [
        'numero', // ex: 656
        'libelle' // ex: Dépenses médicales
    ];
}
