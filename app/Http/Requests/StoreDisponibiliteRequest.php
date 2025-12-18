<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDisponibiliteRequest extends FormRequest
{
    /**
     * Autoriser la requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour créer une disponibilité
     */
    public function rules(): array
    {
        return [
            // Le jour de la semaine est obligatoire
            'jour_semaine' => 
                'required',
                Rule::in('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'),
            
            // L'heure de début est obligatoire (format HH:MM)
            'heure_debut' => 'required', 'date_format:H:i',
            
            // L'heure de fin est obligatoire
            'heure_fin' => 'required', 'date_format:H:i', 'after:heure_debut',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'jour_semaine.required' => 'Le jour de la semaine est obligatoire.',
            'jour_semaine.in' => 'Le jour doit être : lundi, mardi, mercredi, jeudi, vendredi, samedi ou dimanche.',
            'heure_debut.required' => 'L\'heure de début est obligatoire.',
            'heure_debut.date_format' => 'L\'heure de début doit être au format HH:MM (ex: 09:00).',
            'heure_fin.required' => 'L\'heure de fin est obligatoire.',
            'heure_fin.date_format' => 'L\'heure de fin doit être au format HH:MM (ex: 18:00).',
            'heure_fin.after' => 'L\'heure de fin doit être après l\'heure de début.',
        ];
    }
}