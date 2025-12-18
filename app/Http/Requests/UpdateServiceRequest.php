<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    /**
     * Autoriser la requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour mettre à jour un service
     * Tous les champs sont optionnels (on met à jour que ce qui est fourni)
     */
    public function rules(): array
    {
        return [
            'nom' => 'nullable', 'string', 'max:150',
            'description' => 'nullable', 'string',
            'prix' => 'nullable', 'numeric', 'min:0',
            'duree' => 'nullable', 'integer', 'min:1',
            'categorie' => 'nullable', 'string', 'max:100',
            'photo' => 'nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048',
            'populaire' => 'nullable', 'boolean',
            'actif' => 'nullable', 'boolean',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'nom.max' => 'Le nom ne peut pas dépasser 150 caractères.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.min' => 'Le prix ne peut pas être négatif.',
            'duree.integer' => 'La durée doit être un nombre entier.',
            'duree.min' => 'La durée doit être au moins 1 minute.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format jpeg, jpg ou png.',
            'photo.max' => 'L\'image ne peut pas dépasser 2MB.',
        ];
    }
}