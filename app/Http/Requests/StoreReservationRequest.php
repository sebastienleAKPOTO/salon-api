<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    /**
     * Autoriser la requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour créer une réservation
     */
    public function rules(): array
    {
        return [
            // ID du coiffeur est obligatoire
            'coiffeur_id' => 'required', 'exists:coiffeurs,id',
            
            // ID du service est obligatoire
            'service_id' => 'required', 'exists:services,id',
            
            // Date de réservation (format: YYYY-MM-DD)
            'date_reservation' => 'required', 'date', 'after_or_equal:today',
            
            // Heure de début (format: HH:MM)
            'heure_debut' => 'required', 'date_format:H:i',
            
            // Note du client (optionnelle)
            'note_client' => 'nullable', 'string', 'max:500',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'coiffeur_id.required' => 'Le coiffeur est obligatoire.',
            'coiffeur_id.exists' => 'Ce coiffeur n\'existe pas.',
            'service_id.required' => 'Le service est obligatoire.',
            'service_id.exists' => 'Ce service n\'existe pas.',
            'date_reservation.required' => 'La date de réservation est obligatoire.',
            'date_reservation.date' => 'La date doit être valide.',
            'date_reservation.after_or_equal' => 'La date ne peut pas être dans le passé.',
            'heure_debut.required' => 'L\'heure de début est obligatoire.',
            'heure_debut.date_format' => 'L\'heure doit être au format HH:MM (ex: 14:30).',
            'note_client.max' => 'La note ne peut pas dépasser 500 caractères.',
        ];
    }
}