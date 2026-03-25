<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeImputation extends Model
{
    use HasFactory;

    protected $fillable = ['libelle', 'service_id', 'compte'];

    // Relation vers Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }


    public function compte()
    {
        return $this->belongsTo(Compte::class); // ✅ AJOUT ICI
    }
    // Relation vers les imputations
    public function imputations()
    {
        return $this->hasMany(Imputation::class, 'type_imputation_id');
    }
}
