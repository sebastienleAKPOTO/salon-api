<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentaireRequest extends FormRequest
{
    /**
     * Autoriser la requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour créer un commentaire
     */
    public function rules(): array
    {
        return [
            // ID de la réservation est obligatoire
            'reservation_id' => 'required', 'exists:reservations,id',
            
            // Note entre 1 et 5
            'note' => 'required', 'integer', 'min:1', 'max:5',
            
            // Commentaire optionnel
            'commentaire' => 'nullable', 'string', 'max:1000',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'reservation_id.required' => 'La réservation est obligatoire.',
            'reservation_id.exists' => 'Cette réservation n\'existe pas.',
            'note.required' => 'La note est obligatoire.',
            'note.integer' => 'La note doit être un nombre.',
            'note.min' => 'La note doit être au minimum 1.',
            'note.max' => 'La note doit être au maximum 5.',
            'commentaire.max' => 'Le commentaire ne peut pas dépasser 1000 caractères.',
        ];
    }
}