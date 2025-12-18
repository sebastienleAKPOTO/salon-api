<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * 📝 INSCRIPTION D'UN NOUVEL UTILISATEUR
     * 
     * Route : POST /api/register
     * Body : nom, prenom, email, telephone, password, password_confirmation, role
     */
    public function register(RegisterRequest $request)
    {
        try {
            // Les données sont déjà validées par RegisterRequest
            // Créer le nouvel utilisateur
            
        // $request-> validate();
         $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password), // Hasher le mot de passe
            'role' => $request->role ?? 'client', // Par défaut : client
        ]);

        // Créer un token d'authentification pour l'utilisateur
        $token = $user->createToken('auth_token')->plainTextToken;

        // Retourner la réponse JSON
        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'email' => $user->email,
                    'telephone' => $user->telephone,
                    'role' => $user->role,
                    'photo' => $user->photo,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ]
        ], 201); // Code HTTP 201 = Created
       } catch (\Throwable $th) {
        //throw $th;
        return  $th->getMessage();
       }
    }

    /**
     * 🔐 CONNEXION D'UN UTILISATEUR
     * 
     * Route : POST /api/login
     * Body : email, password
     */
    public function login(LoginRequest $request)
    {
        try {
            // Vérifier les identifiants (email + password)
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect.'
            ], 401); // Code HTTP 401 = Unauthorized
        }

        // Récupérer l'utilisateur connecté
        $user = User::where('email', $request->email)->firstOrFail();

        // Créer un nouveau token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Retourner la réponse avec le token
        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'email' => $user->email,
                    'telephone' => $user->telephone,
                    'role' => $user->role,
                    'photo' => $user->photo,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ]
        ], 200); // Code HTTP 200 = OK

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🚪 DÉCONNEXION (supprime le token actuel)
     * 
     * Route : POST /api/logout
     * Headers : Authorization: Bearer {token}
     */
    public function logout(Request $request)
    {
        try {
            // Supprimer le token actuel de l'utilisateur
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie.'
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 👤 RÉCUPÉRER LES INFOS DE L'UTILISATEUR CONNECTÉ
     * 
     * Route : GET /api/me
     * Headers : Authorization: Bearer {token}
     */
    public function me(Request $request)
    {
        try {
            // $request->user() retourne l'utilisateur authentifié
        return response()->json([
            'success' => true,
            'data' => [
                'user' => $request->user()
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
