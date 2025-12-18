<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salon extends Model
{
    use HasFactory;

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'email',
        'description',
        'horaire_ouverture',
        'horaire_fermeture',
        'photo',
        'actif',
    ];

    /**
     * Les types de données à convertir
     */
    protected $casts = [
        'actif' => 'boolean',
        'horaire_ouverture' => 'datetime:H:i',
        'horaire_fermeture' => 'datetime:H:i',
    ];

    // ========== RELATIONS ==========

    /**
     * Un salon a plusieurs coiffeurs (relation 1-N)
     */
    public function coiffeurs()
    {
        return $this->hasMany(Coiffeur::class);
    }
}
