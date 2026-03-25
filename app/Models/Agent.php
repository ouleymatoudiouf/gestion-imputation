<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'date_embauche',
        'sexe',
        'situation_matrimoniale',
        'fonction',
        'service_id',
        'indice_id',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_embauche' => 'date',
    ];

    // Relations
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function indice()
    {
        return $this->belongsTo(Indice::class);
    }

    public function epouses()
    {
        return $this->hasMany(Epouse::class);
    }

    public function enfants()
    {
        return $this->hasMany(Enfant::class);
    }

    // Génération automatique du matricule
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($agent) {
            do {
                $matricule = 'AG'
                    . strtoupper(substr($agent->nom, 0, 2))
                    . strtoupper(substr($agent->prenom, 0, 2))
                    . rand(100, 999);
            } while (self::where('matricule', $matricule)->exists());

            $agent->matricule = $matricule;
        });
    }
}
