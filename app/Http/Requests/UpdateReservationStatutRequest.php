<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReservationStatutRequest extends FormRequest
{
    /**
     * Autoriser la requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour changer le statut
     */
    public function rules(): array
    {
        return [
            // Le statut doit être valide
            'statut' => 
                'required',
                Rule::in('confirmee', 'annulee', 'terminee')
            ,
            
            // Note du coiffeur (optionnelle)
            'note_coiffeur' => 'nullable', 'string', 'max:500',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in' => 'Le statut doit être : confirmee, annulee ou terminee.',
            'note_coiffeur.max' => 'La note ne peut pas dépasser 500 caractères.',
        ];
    }
}
