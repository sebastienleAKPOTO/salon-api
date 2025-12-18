<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Autoriser la requête (l'utilisateur doit être connecté)
     */
    public function authorize(): bool
    {
        return true; // Le middleware auth:sanctum s'en charge
    }

    /**
     * Règles de validation pour la mise à jour du profil
     */
    public function rules(): array
    {
        // Récupérer l'ID de l'utilisateur connecté
        $userId = $this->user()->id;

        return [
            // Le nom est optionnel, max 100 caractères
            'nom' => 'nullable', 'string', 'max:100',
            
            // Le prénom est optionnel
            'prenom' => 'nullable', 'string', 'max:100',
            
            // L'email doit être unique SAUF pour l'utilisateur actuel
            'email' => 
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId)
            ,
            
            // Le téléphone doit être unique SAUF pour l'utilisateur actuel
            'telephone' => 
                'nullable',
                'string',
                'max:20',
                Rule::unique('users')->ignore($userId)
            ,
            
            // Le mot de passe est optionnel
            // S'il est fourni, il doit être confirmé
            'password' => 'nullable', 'confirmed', 'min:6',
            
            // La photo doit être une image (jpg, png, jpeg)
            // Taille max : 2MB (2048 KB)
            'photo' => 'nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048',
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'nom.max' => 'Le nom ne peut pas dépasser 100 caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 100 caractères.',
            'email.email' => 'Le format de l\'email est invalide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'telephone.unique' => 'Ce numéro est déjà utilisé.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format jpeg, jpg ou png.',
            'photo.max' => 'L\'image ne peut pas dépasser 2MB.',
        ];
    }
}