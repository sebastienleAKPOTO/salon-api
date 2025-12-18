<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * AFFICHER LE PROFIL DE L'UTILISATEUR CONNECTÉ
     * 
     * Route : GET /api/profile
     * Headers : Authorization: Bearer {token}
     */
    public function show(Request $request)
    {
        try {
            // Récupérer l'utilisateur connecté
        $user = $request->user();

        // Charger la relation coiffeur si l'utilisateur est un coiffeur
        if ($user->isCoiffeur()) {
            $user->load('coiffeur.salon');
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ✏️ METTRE À JOUR LE PROFIL
     * 
     * Route : PUT/PATCH /api/profile
     * Headers : Authorization: Bearer {token}
     * Body : nom, prenom, email, telephone, password, password_confirmation, photo
     */
    public function update(UpdateProfileRequest $request)
    {
        try {
            // Récupérer l'utilisateur connecté
        $user = $request->user();

        // Tableau des données à mettre à jour
        $dataToUpdate = [];

        // ========== METTRE À JOUR LES CHAMPS TEXTE ==========
        
        // Si le nom est fourni, l'ajouter
        if ($request->filled('nom')) {
            $dataToUpdate['nom'] = $request->nom;
        }

        // Si le prénom est fourni, l'ajouter
        if ($request->filled('prenom')) {
            $dataToUpdate['prenom'] = $request->prenom;
        }

        // Si l'email est fourni, l'ajouter
        if ($request->filled('email')) {
            $dataToUpdate['email'] = $request->email;
        }

        // Si le téléphone est fourni, l'ajouter
        if ($request->filled('telephone')) {
            $dataToUpdate['telephone'] = $request->telephone;
        }

        // Si le mot de passe est fourni, le hasher et l'ajouter
        if ($request->filled('password')) {
            $dataToUpdate['password'] = Hash::make($request->password);
        }

        // ========== GÉRER L'UPLOAD DE LA PHOTO ==========
        
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Uploader la nouvelle photo
            // Le fichier sera stocké dans storage/app/public/users/
            $photoPath = $request->file('photo')->store('users', 'public');
            
            // Ajouter le chemin de la photo aux données à mettre à jour
            $dataToUpdate['photo'] = $photoPath;
        }

        // ========== METTRE À JOUR L'UTILISATEUR ==========
        
        // Appliquer toutes les modifications
        $user->update($dataToUpdate);

        // Recharger l'utilisateur pour avoir les données à jour
        $user->refresh();

        // Charger la relation coiffeur si nécessaire
        if ($user->isCoiffeur()) {
            $user->load('coiffeur.salon');
        }

        // Retourner la réponse
        return response()->json([
            'success' => true,
            'message' => 'Profil mis à jour avec succès.',
            'data' => [
                'user' => $user
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🗑️ SUPPRIMER LA PHOTO DE PROFIL
     * 
     * Route : DELETE /api/profile/photo
     * Headers : Authorization: Bearer {token}
     */
    public function deletePhoto(Request $request)
    {
       try {
         // Récupérer l'utilisateur connecté
        $user = $request->user();

        // Vérifier si l'utilisateur a une photo
        if (!$user->photo) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune photo à supprimer.'
            ], 404);
        }

        // Supprimer le fichier physique
        if (Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        // Mettre à jour le champ photo à null dans la base de données
        $user->update(['photo' => null]);

        return response()->json([
            'success' => true,
            'message' => 'Photo supprimée avec succès.',
            'data' => [
                'user' => $user
            ]
        ], 200);

       } catch (\Throwable $th) {
        //throw $th;
        return $th->getMessage();
       }
    }
}

