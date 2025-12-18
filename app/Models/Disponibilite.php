<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disponibilite extends Model
{
    use HasFactory;

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'coiffeur_id',
        'jour_semaine',
        'heure_debut',
        'heure_fin',
    ];

    /**
     * Les types de données à convertir
     */
    protected $casts = [
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
    ];

    // ========== RELATIONS ==========

    /**
     * Une disponibilité appartient à un coiffeur (relation N-1)
     */
    public function coiffeur()
    {
        return $this->belongsTo(Coiffeur::class);
    }

    // ========== MÉTHODES UTILES ==========

    /**
     * Vérifier si une heure est dans cette disponibilité
     */
    public function contientHeure(string $heure): bool
    {
        return $heure >= $this->heure_debut && $heure <= $this->heure_fin;
    }
}
