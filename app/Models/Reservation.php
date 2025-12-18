<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'client_id',
        'coiffeur_id',
        'service_id',
        'date_reservation',
        'heure_debut',
        'heure_fin',
        'statut',
        'note_client',
        'note_coiffeur',
    ];

    /**
     * Les types de données à convertir
     */
    protected $casts = [
        'date_reservation' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
    ];

    // ========== RELATIONS ==========

    /**
     * Une réservation appartient à un client (relation N-1)
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Une réservation appartient à un coiffeur (relation N-1)
     */
    public function coiffeur()
    {
        return $this->belongsTo(Coiffeur::class);
    }

    /**
     * Une réservation appartient à un service (relation N-1)
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Une réservation a un commentaire (relation 1-1)
     */
    public function commentaire()
    {
        return $this->hasOne(Commentaire::class);
    }

    // ========== MÉTHODES UTILES ==========

    /**
     * Vérifier si la réservation est en attente
     */
    public function estEnAttente(): bool
    {
        return $this->statut === 'en_attente';
    }

    /**
     * Vérifier si la réservation est confirmée
     */
    public function estConfirmee(): bool
    {
        return $this->statut === 'confirmee';
    }

    /**
     * Vérifier si la réservation est annulée
     */
    public function estAnnulee(): bool
    {
        return $this->statut === 'annulee';
    }

    /**
     * Vérifier si la réservation est terminée
     */
    public function estTerminee(): bool
    {
        return $this->statut === 'terminee';
    }

    /**
     * Vérifier si la réservation peut être commentée
     */
    public function peutEtreCommentee(): bool
    {
        return $this->estTerminee() && !$this->commentaire()->exists();
    }
}
