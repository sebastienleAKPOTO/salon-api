<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Coiffeur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * 📋 LISTER MES COIFFEURS FAVORIS
     * 
     * Route : GET /api/mes-favoris
     * Accessible par : Client uniquement
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

        // Vérifier que c'est un client
        if (!$user->isClient()) {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les clients peuvent avoir des favoris.'
            ], 403);
        }

        // Récupérer les favoris avec les infos du coiffeur
        $favoris = Favorite::where('client_id', $user->id)
            ->with(['coiffeur.user', 'coiffeur.salon'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Ajouter la note moyenne de chaque coiffeur
        $favoris->transform(function($favori) {
            $favori->coiffeur->note_moyenne = round($favori->coiffeur->commentaires()->avg('note') ?? 0, 1);
            $favori->coiffeur->nombre_avis = $favori->coiffeur->commentaires()->count();
            return $favori;
        });

        return response()->json([
            'success' => true,
            'data' => [
                'favoris' => $favoris
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ➕ AJOUTER UN COIFFEUR EN FAVORI
     * 
     * Route : POST /api/favoris
     * Accessible par : Client uniquement
     */
    public function store(Request $request)
    {
        try {
            $user = $request->user();

        // Vérifier que c'est un client
        if (!$user->isClient()) {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les clients peuvent ajouter des favoris.'
            ], 403);
        }

        // Validation
        $request->validate([
            'coiffeur_id' => ['required', 'exists:coiffeurs,id'],
        ]);

        // Vérifier si déjà en favori
        $existe = Favorite::where('client_id', $user->id)
            ->where('coiffeur_id', $request->coiffeur_id)
            ->exists();

        if ($existe) {
            return response()->json([
                'success' => false,
                'message' => 'Ce coiffeur est déjà dans vos favoris.'
            ], 422);
        }

        // Créer le favori
        $favori = Favorite::create([
            'client_id' => $user->id,
            'coiffeur_id' => $request->coiffeur_id,
        ]);

        // Charger les relations
        $favori->load(['coiffeur.user', 'coiffeur.salon']);

        return response()->json([
            'success' => true,
            'message' => 'Coiffeur ajouté aux favoris.',
            'data' => [
                'favori' => $favori
            ]
        ], 201);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🗑️ RETIRER UN COIFFEUR DES FAVORIS
     * 
     * Route : DELETE /api/favoris/{coiffeur_id}
     * Accessible par : Client uniquement
     */
    public function destroy(Request $request, string $coiffeur_id)
    {
        try {
            $user = $request->user();

        // Récupérer le favori
        $favori = Favorite::where('client_id', $user->id)
            ->where('coiffeur_id', $coiffeur_id)
            ->first();

        if (!$favori) {
            return response()->json([
                'success' => false,
                'message' => 'Ce coiffeur n\'est pas dans vos favoris.'
            ], 404);
        }

        // Supprimer
        $favori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Coiffeur retiré des favoris.'
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ✅ VÉRIFIER SI UN COIFFEUR EST EN FAVORI
     * 
     * Route : GET /api/favoris/check/{coiffeur_id}
     * Accessible par : Client uniquement
     */
    public function check(Request $request, string $coiffeur_id)
    {
        try {
            $user = $request->user();

        $estFavori = Favorite::where('client_id', $user->id)
            ->where('coiffeur_id', $coiffeur_id)
            ->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'est_favori' => $estFavori
            ]
        ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}