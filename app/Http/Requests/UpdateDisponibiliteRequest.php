<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDisponibiliteRequest extends FormRequest
{
    /**
     * Autoriser la requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour mettre à jour une disponibilité
     * Tous les champs sont optionnels
     */
    public function rules(): array
    {
        return [
            'jour_semaine' => 
                'nullable',
                Rule::in('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche')
            ,
            'heure_debut' => 'nullable', 'date_format:H:i',
            'heure_fin' => 'nullable', 'date_format:H:i', 'after:heure_debut',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'jour_semaine.in' => 'Le jour doit être valide.',
            'heure_debut.date_format' => 'L\'heure de début doit être au format HH:MM.',
            'heure_fin.date_format' => 'L\'heure de fin doit être au format HH:MM.',
            'heure_fin.after' => 'L\'heure de fin doit être après l\'heure de début.',
        ];
    }
}