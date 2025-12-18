<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'nom',
        'description',
        'prix',
        'duree',
        'categorie',
        'photo',
        'populaire',
        'actif',
    ];

    /**
     * Les types de données à convertir
     */
    protected $casts = [
        'prix' => 'decimal:2',
        'duree' => 'integer',
        'populaire' => 'boolean',
        'actif' => 'boolean',
    ];

    // ========== RELATIONS ==========

    /**
     * Un service a plusieurs réservations (relation 1-N)
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // ========== MÉTHODES UTILES ==========

    /**
     * Vérifier si le service est actif
     */
    public function estActif(): bool
    {
        return $this->actif === true;
    }

    /**
     * Obtenir le nombre de fois que le service a été réservé
     */
    public function getNombreReservationsAttribute()
    {
        return $this->reservations()->count();
    }
}
