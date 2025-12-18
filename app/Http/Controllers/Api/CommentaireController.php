<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentaireRequest;
use App\Models\Commentaire;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentaireController extends Controller
{
    /**
     * 📋 LISTER LES COMMENTAIRES D'UN COIFFEUR
     * 
     * Route : GET /api/coiffeurs/{coiffeur_id}/commentaires
     * Accessible par : Tout le monde
     */
    public function index(string $coiffeur_id)
    {
        try {
            // Récupérer les commentaires approuvés du coiffeur
        $commentaires = Commentaire::where('coiffeur_id', $coiffeur_id)
            ->where('approuve', true)
            ->with(['client', 'reservation.service'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Calculer la note moyenne
        $noteMoyenne = Commentaire::where('coiffeur_id', $coiffeur_id)
            ->where('approuve', true)
            ->avg('note');
        
        // Répartition des notes (1 à 5 étoiles)
        $repartitionNotes = Commentaire::where('coiffeur_id', $coiffeur_id)
            ->where('approuve', true)
            ->select('note', DB::raw('COUNT(*) as total'))
            ->groupBy('note')
            ->orderBy('note', 'desc')
            ->get()
            ->pluck('total', 'note');

        return response()->json([
            'success' => true,
            'data' => [
                'commentaires' => $commentaires,
                'note_moyenne' => round($noteMoyenne, 1),
                'repartition_notes' => $repartitionNotes,
            ]
        ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ➕ CRÉER UN COMMENTAIRE (Client)
     * 
     * Route : POST /api/commentaires
     * Accessible par : Client uniquement
     */
    public function store(StoreCommentaireRequest $request)
    {
        try {
            $user = $request->user();

        // Vérifier que c'est un client
        if (!$user->isClient()) {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les clients peuvent laisser des commentaires.'
            ], 403);
        }

        // Récupérer la réservation
        $reservation = Reservation::find($request->reservation_id);

        // ========== VÉRIFICATIONS ==========
        
        // 1. Vérifier que la réservation appartient au client
        if ($reservation->client_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez commenter que vos propres réservations.'
            ], 403);
        }

        // 2. Vérifier que la réservation est terminée
        if ($reservation->statut !== 'terminee') {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez commenter qu\'une réservation terminée.'
            ], 422);
        }

        // 3. Vérifier qu'un commentaire n'existe pas déjà
        $existe = Commentaire::where('reservation_id', $request->reservation_id)->exists();
        
        if ($existe) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà commenté cette réservation.'
            ], 422);
        }

        // ========== CRÉER LE COMMENTAIRE ==========
        
        $commentaire = Commentaire::create([
            'reservation_id' => $request->reservation_id,
            'client_id' => $user->id,
            'coiffeur_id' => $reservation->coiffeur_id,
            'note' => $request->note,
            'commentaire' => $request->commentaire,
            'approuve' => true, // Approuvé par défaut (ou false si modération)
        ]);

        // Charger les relations
        $commentaire->load(['client', 'reservation.service']);

        return response()->json([
            'success' => true,
            'message' => 'Commentaire ajouté avec succès.',
            'data' => [
                'commentaire' => $commentaire
            ]
        ], 201);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
        
    }

    /**
     * 🔍 AFFICHER UN COMMENTAIRE SPÉCIFIQUE
     * 
     * Route : GET /api/commentaires/{id}
     * Accessible par : Tout le monde
     */
    public function show(string $id)
    {
        try {
            $commentaire = Commentaire::with(['client', 'coiffeur.user', 'reservation.service'])
            ->find($id);

        if (!$commentaire) {
            return response()->json([
                'success' => false,
                'message' => 'Commentaire non trouvé.'
            ], 404);
        }

        // Ne montrer que les commentaires approuvés (sauf si admin)
        if (!$commentaire->approuve) {
            return response()->json([
                'success' => false,
                'message' => 'Ce commentaire n\'est pas disponible.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'commentaire' => $commentaire
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🗑️ SUPPRIMER UN COMMENTAIRE
     * 
     * Route : DELETE /api/commentaires/{id}
     * Accessible par : Admin ou le client propriétaire
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $user = $request->user();
        $commentaire = Commentaire::find($id);

        if (!$commentaire) {
            return response()->json([
                'success' => false,
                'message' => 'Commentaire non trouvé.'
            ], 404);
        }

        // Vérifier que c'est le propriétaire ou un admin
        if (!$user->isAdmin() && $commentaire->client_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez supprimer que vos propres commentaires.'
            ], 403);
        }

        $commentaire->delete();

        return response()->json([
            'success' => true,
            'message' => 'Commentaire supprimé avec succès.'
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
