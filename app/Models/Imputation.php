<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imputation extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'type_imputation_id',
        'malade_nom',
        'degre_parente',
        'numero_imputation',
        'gestion',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function type()
    {
        return $this->belongsTo(TypeImputation::class, 'type_imputation_id');
    }
}
