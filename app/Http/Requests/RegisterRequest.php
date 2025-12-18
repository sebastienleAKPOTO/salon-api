<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Déterminer si l'utilisateur est autorisé à faire cette requête
     * true = tout le monde peut s'inscrire
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour l'inscription
     */
    public function rules(): array
    {
        return [
            // Le nom est obligatoire, maximum 100 caractères
            'nom' => 'required', 'string', 'max:100',
            
            // Le prénom est obligatoire
            'prenom' => 'required', 'string', 'max:100',
            
            // L'email doit être unique dans la table users
            'email' => 'required', 'string', 'email', 'max:255', 'unique:users',
            
            // Le téléphone doit être unique
            'telephone' => 'required', 'string', 'max:20', 'unique:users',
            
            // Le mot de passe doit être confirmé (password_confirmation)
            // Minimum 6 caractères
            'password' => 'required', Password::min(6),
            
            // Le rôle est optionnel, par défaut = client
            'role' => 'nullable', 'in:client,coiffeur',
        ];
    }

    /**
     * Messages d'erreur personnalisés en français
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Le format de l\'email est invalide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'telephone.unique' => 'Ce numéro est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        ];
    }
}