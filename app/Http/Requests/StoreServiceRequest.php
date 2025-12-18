<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    /**
     * Autoriser la requête (vérifié par le middleware)
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour créer un service
     */
    public function rules(): array
    {
        return [
            // Le nom du service est obligatoire
            'nom' => 'required', 'string', 'max:150',
            
            // La description est optionnelle
            'description' => 'nullable', 'string',
            
            // Le prix est obligatoire, doit être un nombre >= 0
            'prix' => 'required', 'numeric', 'min:0',
            
            // La durée en minutes est obligatoire
            'duree' => 'required', 'integer', 'min:1',
            
            // La catégorie est optionnelle
            'categorie' => 'nullable', 'string', 'max:100',
            
            // La photo est optionnelle
            'photo' => 'nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048',
            
            // Populaire : booléen (true/false)
            'populaire' => 'nullable', 'boolean',
            
            // Actif : booléen (true/false)
            'actif' => 'nullable', 'boolean',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du service est obligatoire.',
            'nom.max' => 'Le nom ne peut pas dépasser 150 caractères.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.min' => 'Le prix ne peut pas être négatif.',
            'duree.required' => 'La durée est obligatoire.',
            'duree.integer' => 'La durée doit être un nombre entier.',
            'duree.min' => 'La durée doit être au moins 1 minute.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format jpeg, jpg ou png.',
            'photo.max' => 'L\'image ne peut pas dépasser 2MB.',
        ];
    }
}