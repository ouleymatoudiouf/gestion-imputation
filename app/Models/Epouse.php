<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Epouse extends Model
{
    protected $fillable = [
        'agent_id',
        'nom',
        'prenom'
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
