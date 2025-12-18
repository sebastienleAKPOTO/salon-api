<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coiffeur extends Model
{
    use HasFactory;

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'user_id',
        'salon_id',
        'specialite',
        'annees_experience',
        'bio',
        'statut',
    ];

    /**
     * Les types de données à convertir
     */
    protected $casts = [
        'annees_experience' => 'integer',
    ];

    // ========== RELATIONS ==========

    /**
     * Un coiffeur appartient à un user (relation 1-1 inverse)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un coiffeur appartient à un salon (relation N-1)
     */
    public function salon()
    {
        return $this->belongsTo(Salon::class);
    }

    /**
     * Un coiffeur a plusieurs disponibilités (relation 1-N)
     */
    public function disponibilites()
    {
        return $this->hasMany(Disponibilite::class);
    }

    /**
     * Un coiffeur a plusieurs réservations (relation 1-N)
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Un coiffeur a plusieurs commentaires (relation 1-N)
     */
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    /**
     * Un coiffeur peut être en favori de plusieurs clients (relation 1-N)
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    // ========== MÉTHODES UTILES ==========

    /**
     * Vérifier si le coiffeur est actif
     */
    public function estActif(): bool
    {
        return $this->statut === 'actif';
    }

    /**
     * Obtenir la note moyenne du coiffeur
     */
    public function getNoteMoyenneAttribute()
    {
        return round($this->commentaires()->avg('note') ?? 0, 1);
    }

    /**
     * Obtenir le nombre d'avis
     */
    public function getNombreAvisAttribute()
    {
        return $this->commentaires()->count();
    }
}
