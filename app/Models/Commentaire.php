<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    use HasFactory;

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'reservation_id',
        'client_id',
        'coiffeur_id',
        'note',
        'commentaire',
        'approuve',
    ];

    /**
     * Les types de données à convertir
     */
    protected $casts = [
        'note' => 'integer',
        'approuve' => 'boolean',
    ];

    // ========== RELATIONS ==========

    /**
     * Un commentaire appartient à une réservation (relation 1-1 inverse)
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Un commentaire appartient à un client (relation N-1)
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Un commentaire appartient à un coiffeur (relation N-1)
     */
    public function coiffeur()
    {
        return $this->belongsTo(Coiffeur::class);
    }

    // ========== MÉTHODES UTILES ==========

    /**
     * Vérifier si le commentaire est approuvé
     */
    public function estApprouve(): bool
    {
        return $this->approuve === true;
    }

    /**
     * Obtenir le nombre d'étoiles en texte
     */
    public function getEtoilesAttribute(): string
    {
        return str_repeat('⭐', $this->note);
    }
}