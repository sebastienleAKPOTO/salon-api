<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSalonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'required', 'string', 'max:150',
            'adresse' => 'required', 'string',
            'telephone' => 'required', 'string', 'max:20',
            'email' => 'nullable', 'email', 'max:255',
            'description' => 'nullable', 'string',
            'horaire_ouverture' => 'required', 'date_format:H:i',
            'horaire_fermeture' => 'required', 'date_format:H:i', 'after:horaire_ouverture',
            'photo' => 'nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048',
            'actif' => 'nullable', 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du salon est obligatoire.',
            'adresse.required' => 'L\'adresse est obligatoire.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'horaire_ouverture.required' => 'L\'heure d\'ouverture est obligatoire.',
            'horaire_fermeture.required' => 'L\'heure de fermeture est obligatoire.',
            'horaire_fermeture.after' => 'L\'heure de fermeture doit être après l\'heure d\'ouverture.',
        ];
    }
}