<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ← Importer HasApiTokens

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens; // ← Ajouter HasApiTokens ici

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'password',
        'role',
        'photo',
    ];

    /**
     * Les champs qui doivent être cachés (sécurité)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les types de données à convertir automatiquement
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Hash automatique du mot de passe
        ];
    }

    // ========== RELATIONS ==========

    /**
     * Relation : un user peut être un coiffeur
     */
    public function coiffeur()
    {
        return $this->hasOne(Coiffeur::class);
    }

    // ========== MÉTHODES UTILES ==========

    /**
     * Vérifier si l'utilisateur est admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifier si l'utilisateur est coiffeur
     */
    public function isCoiffeur(): bool
    {
        return $this->role === 'coiffeur';
    }

    /**
     * Vérifier si l'utilisateur est client
     */
    public function isClient(): bool
    {
        return $this->role === 'client';
    }
}