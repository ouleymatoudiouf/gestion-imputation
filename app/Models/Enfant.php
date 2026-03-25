<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enfant extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'nom',
        'prenom',
        'date_naissance',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    // Relation inverse : un enfant appartient à un agent
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
