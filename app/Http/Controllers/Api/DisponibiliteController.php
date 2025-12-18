<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDisponibiliteRequest;
use App\Http\Requests\UpdateDisponibiliteRequest;
use App\Models\Disponibilite;
use App\Models\Coiffeur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DisponibiliteController extends Controller
{
    /**
     * 📋 LISTER LES DISPONIBILITÉS D'UN COIFFEUR
     * 
     * Route : GET /api/coiffeurs/{coiffeur_id}/disponibilites
     * Accessible par : Tout le monde
     */
    public function index(string $coiffeur_id)
    {
        try {
            // Vérifier que le coiffeur existe
        $coiffeur = Coiffeur::find($coiffeur_id);
        
        if (!$coiffeur) {
            return response()->json([
                'success' => false,
                'message' => 'Coiffeur non trouvé.'
            ], 404);
        }

        // Récupérer toutes les disponibilités du coiffeur
        // Triées par ordre des jours de la semaine
        $disponibilites = Disponibilite::where('coiffeur_id', $coiffeur_id)
            ->orderByRaw("CASE jour_semaine 
                WHEN 'lundi' THEN 1 
                WHEN 'mardi' THEN 2 
                WHEN 'mercredi' THEN 3 
                WHEN 'jeudi' THEN 4 
                WHEN 'vendredi' THEN 5 
                WHEN 'samedi' THEN 6 
                WHEN 'dimanche' THEN 7 
            END")
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'coiffeur' => $coiffeur->load('user', 'salon'),
                'disponibilites' => $disponibilites
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 📋 LISTER MES DISPONIBILITÉS (coiffeur connecté)
     * 
     * Route : GET /api/mes-disponibilites
     * Accessible par : Coiffeur connecté uniquement
     */
    public function mesDisponibilites(Request $request)
    {
        try {
            // Récupérer l'utilisateur connecté
        $user = $request->user();

        // Vérifier que l'utilisateur est un coiffeur
        if (!$user->isCoiffeur()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous devez être coiffeur pour accéder à cette ressource.'
            ], 403);
        }

        // Récupérer le profil coiffeur
        $coiffeur = $user->coiffeur;

        if (!$coiffeur) {
            return response()->json([
                'success' => false,
                'message' => 'Profil coiffeur non trouvé.'
            ], 404);
        }

        // Récupérer toutes ses disponibilités
        $disponibilites = $coiffeur->disponibilites()
            ->orderByRaw("CASE jour_semaine 
                WHEN 'lundi' THEN 1 
                WHEN 'mardi' THEN 2 
                WHEN 'mercredi' THEN 3 
                WHEN 'jeudi' THEN 4 
                WHEN 'vendredi' THEN 5 
                WHEN 'samedi' THEN 6 
                WHEN 'dimanche' THEN 7 
            END")
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'disponibilites' => $disponibilites
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ➕ CRÉER UNE DISPONIBILITÉ (coiffeur connecté)
     * 
     * Route : POST /api/disponibilites
     * Accessible par : Coiffeur connecté uniquement
     */
    public function store(StoreDisponibiliteRequest $request)
    {
        try {
            // Récupérer l'utilisateur connecté
        $user = $request->user();

        // Vérifier que l'utilisateur est un coiffeur
        if (!$user->isCoiffeur()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous devez être coiffeur pour créer des disponibilités.'
            ], 403);
        }

        // Récupérer le profil coiffeur
        $coiffeur = $user->coiffeur;

        // Vérifier si une disponibilité existe déjà pour ce jour
        $existe = Disponibilite::where('coiffeur_id', $coiffeur->id)
            ->where('jour_semaine', $request->jour_semaine)
            ->exists();

        if ($existe) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà défini vos horaires pour ce jour. Utilisez la mise à jour.'
            ], 422); // Code 422 = Unprocessable Entity
        }

        // Créer la disponibilité
        $disponibilite = Disponibilite::create([
            'coiffeur_id' => $coiffeur->id,
            'jour_semaine' => $request->jour_semaine,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Disponibilité créée avec succès.',
            'data' => [
                'disponibilite' => $disponibilite
            ]
        ], 201);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🔍 AFFICHER UNE DISPONIBILITÉ SPÉCIFIQUE
     * 
     * Route : GET /api/disponibilites/{id}
     * Accessible par : Tout le monde
     */
    public function show(string $id)
    {
        try {
            // Récupérer la disponibilité avec les infos du coiffeur
        $disponibilite = Disponibilite::with('coiffeur.user', 'coiffeur.salon')->find($id);

        if (!$disponibilite) {
            return response()->json([
                'success' => false,
                'message' => 'Disponibilité non trouvée.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'disponibilite' => $disponibilite
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ✏️ METTRE À JOUR UNE DISPONIBILITÉ
     * 
     * Route : PUT/PATCH /api/disponibilites/{id}
     * Accessible par : Le coiffeur propriétaire uniquement
     */
    public function update(UpdateDisponibiliteRequest $request, string $id)
    {
        try {
            // Récupérer la disponibilité
        $disponibilite = Disponibilite::find($id);

        if (!$disponibilite) {
            return response()->json([
                'success' => false,
                'message' => 'Disponibilité non trouvée.'
            ], 404);
        }

        // Vérifier que c'est bien le coiffeur propriétaire
        $user = $request->user();
        $coiffeur = $user->coiffeur;

        if (!$coiffeur || $disponibilite->coiffeur_id !== $coiffeur->id) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez modifier que vos propres disponibilités.'
            ], 403);
        }

        // Préparer les données à mettre à jour
        $dataToUpdate = [];

        if ($request->filled('jour_semaine')) {
            // Vérifier qu'il n'existe pas déjà une dispo pour ce nouveau jour
            $existe = Disponibilite::where('coiffeur_id', $coiffeur->id)
                ->where('jour_semaine', $request->jour_semaine)
                ->where('id', '!=', $id)
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous avez déjà une disponibilité pour ce jour.'
                ], 422);
            }

            $dataToUpdate['jour_semaine'] = $request->jour_semaine;
        }

        if ($request->filled('heure_debut')) {
            $dataToUpdate['heure_debut'] = $request->heure_debut;
        }

        if ($request->filled('heure_fin')) {
            $dataToUpdate['heure_fin'] = $request->heure_fin;
        }

        // Mettre à jour
        $disponibilite->update($dataToUpdate);
        $disponibilite->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Disponibilité mise à jour avec succès.',
            'data' => [
                'disponibilite' => $disponibilite
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🗑️ SUPPRIMER UNE DISPONIBILITÉ
     * 
     * Route : DELETE /api/disponibilites/{id}
     * Accessible par : Le coiffeur propriétaire uniquement
     */
    public function destroy(Request $request, string $id)
    {
        try {
            // Récupérer la disponibilité
        $disponibilite = Disponibilite::find($id);

        if (!$disponibilite) {
            return response()->json([
                'success' => false,
                'message' => 'Disponibilité non trouvée.'
            ], 404);
        }

        // Vérifier que c'est bien le coiffeur propriétaire
        $user = $request->user();
        $coiffeur = $user->coiffeur;

        if (!$coiffeur || $disponibilite->coiffeur_id !== $coiffeur->id) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez supprimer que vos propres disponibilités.'
            ], 403);
        }

        // Supprimer
        $disponibilite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Disponibilité supprimée avec succès.'
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 📅 DÉFINIR TOUTES LES DISPONIBILITÉS EN UNE FOIS
     * 
     * Route : POST /api/disponibilites/batch
     * Accessible par : Coiffeur connecté uniquement
     * 
     * Body attendu :
     * {
     *   "disponibilites": [
     *     {"jour_semaine": "lundi", "heure_debut": "09:00", "heure_fin": "18:00"},
     *     {"jour_semaine": "mardi", "heure_debut": "09:00", "heure_fin": "18:00"}
     *   ]
     * }
     */
    public function storeBatch(Request $request)
    {
        try {
            // Valider la structure
        $request->validate([
            'disponibilites' => ['required', 'array', 'min:1'],
            'disponibilites.*.jour_semaine' => ['required', 'in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche'],
            'disponibilites.*.heure_debut' => ['required', 'date_format:H:i'],
            'disponibilites.*.heure_fin' => ['required', 'date_format:H:i', 'after:disponibilites.*.heure_debut'],
        ]);

        // Récupérer l'utilisateur connecté
        $user = $request->user();

        if (!$user->isCoiffeur()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous devez être coiffeur.'
            ], 403);
        }

        $coiffeur = $user->coiffeur;

        // Supprimer toutes les anciennes disponibilités
        Disponibilite::where('coiffeur_id', $coiffeur->id)->delete();

        // Créer les nouvelles
        $disponibilites = [];
        foreach ($request->disponibilites as $dispo) {
            $disponibilites[] = Disponibilite::create([
                'coiffeur_id' => $coiffeur->id,
                'jour_semaine' => $dispo['jour_semaine'],
                'heure_debut' => $dispo['heure_debut'],
                'heure_fin' => $dispo['heure_fin'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Disponibilités mises à jour avec succès.',
            'data' => [
                'disponibilites' => $disponibilites
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}