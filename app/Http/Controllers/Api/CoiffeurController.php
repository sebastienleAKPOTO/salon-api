<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coiffeur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoiffeurController extends Controller
{
    /**
     * LISTER ET RECHERCHER LES COIFFEURS
     * 
     * Route : GET /api/coiffeurs
     * Paramètres : search, salon_id, specialite, note_min, statut
     */
    public function index(Request $request)
    {
        try {
            $query = Coiffeur::with(['user', 'salon']);

        // ========== FILTRES ==========
        
        // 1. Recherche par nom de coiffeur
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nom', 'LIKE', '%' . $search . '%')
                  ->orWhere('prenom', 'LIKE', '%' . $search . '%');
            });
        }

        // 2. Filtrer par salon
        if ($request->has('salon_id')) {
            $query->where('salon_id', $request->salon_id);
        }

        // 3. Filtrer par spécialité
        if ($request->has('specialite')) {
            $query->where('specialite', 'LIKE', '%' . $request->specialite . '%');
        }

        // 4. Filtrer par statut
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        } else {
            // Par défaut : seulement les actifs
            $query->where('statut', 'actif');
        }

        // 5. Filtrer par note minimum (avec sous-requête)
        if ($request->has('note_min')) {
            $noteMin = $request->note_min;
            $query->whereHas('commentaires', function($q) use ($noteMin) {
                $q->select('coiffeur_id')
                  ->groupBy('coiffeur_id')
                  ->havingRaw('AVG(note) >= ?', [$noteMin]);
            });
        }

        // ========== TRI ==========
        
        // Trier par note moyenne (meilleurs en premier)
        if ($request->has('sort_note')) {
            $query->withAvg('commentaires', 'note')
                  ->orderBy('commentaires_avg_note', 'desc');
        }
        
        // Trier par nombre de réservations
        elseif ($request->has('sort_populaire')) {
            $query->withCount('reservations')
                  ->orderBy('reservations_count', 'desc');
        }
        
        // Tri par défaut : par nom
        else {
            $query->join('users', 'coiffeurs.user_id', '=', 'users.id')
                  ->orderBy('users.nom', 'asc')
                  ->select('coiffeurs.*');
        }

        // Charger les statistiques
        $coiffeurs = $query->paginate(10);

        // Ajouter la note moyenne et le nombre d'avis pour chaque coiffeur
        $coiffeurs->getCollection()->transform(function ($coiffeur) {
            $coiffeur->note_moyenne = round($coiffeur->commentaires()->avg('note') ?? 0, 1);
            $coiffeur->nombre_avis = $coiffeur->commentaires()->count();
            return $coiffeur;
        });

        return response()->json([
            'success' => true,
            'data' => $coiffeurs
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🔍 AFFICHER UN COIFFEUR
     * 
     * Route : GET /api/coiffeurs/{id}
     */
    public function show(string $id)
    {
        try {
            $coiffeur = Coiffeur::with(['user', 'salon', 'disponibilites'])
            ->find($id);

        if (!$coiffeur) {
            return response()->json([
                'success' => false,
                'message' => 'Coiffeur non trouvé.'
            ], 404);
        }

        // Ajouter les statistiques
        $coiffeur->note_moyenne = round($coiffeur->commentaires()->avg('note') ?? 0, 1);
        $coiffeur->nombre_avis = $coiffeur->commentaires()->count();
        $coiffeur->nombre_reservations = $coiffeur->reservations()->count();

        return response()->json([
            'success' => true,
            'data' => [
                'coiffeur' => $coiffeur
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
