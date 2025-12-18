<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationStatutRequest;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Coiffeur;
use App\Models\Disponibilite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Mail\ReservationCreatedMail;
use App\Mail\ReservationConfirmedMail;
use App\Mail\ReservationCanceledMail;
use App\Mail\NewReservationCoiffeurMail;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    /**
     * 📋 LISTER LES RÉSERVATIONS
     * 
     * Route : GET /api/reservations
     * Accessible par : Utilisateur connecté (voit ses propres réservations)
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
        
        // Si l'utilisateur est un client
        if ($user->isClient()) {
            // Afficher ses réservations en tant que client
            $reservations = Reservation::where('client_id', $user->id)
                ->with(['coiffeur.user', 'coiffeur.salon', 'service'])
                ->orderBy('date_reservation', 'desc')
                ->orderBy('heure_debut', 'desc')
                ->paginate(15);
        } 
        // Si l'utilisateur est un coiffeur
        elseif ($user->isCoiffeur()) {
            // Afficher ses réservations en tant que coiffeur
            $coiffeur = $user->coiffeur;
            $reservations = Reservation::where('coiffeur_id', $coiffeur->id)
                ->with(['client', 'service'])
                ->orderBy('date_reservation', 'desc')
                ->orderBy('heure_debut', 'desc')
                ->paginate(15);
        } 
        // Si l'utilisateur est admin
        else {
            // Afficher toutes les réservations
            $reservations = Reservation::with(['client', 'coiffeur.user', 'service'])
                ->orderBy('date_reservation', 'desc')
                ->orderBy('heure_debut', 'desc')
                ->paginate(15);
        }

        return response()->json([
            'success' => true,
            'data' => $reservations
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ➕ CRÉER UNE RÉSERVATION (Client)
     * 
     * Route : POST /api/reservations
     * Accessible par : Client uniquement
     */
    public function store(StoreReservationRequest $request)
    {
        try {
            $user = $request->user();

        // Vérifier que c'est un client
        if (!$user->isClient()) {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les clients peuvent créer des réservations.'
            ], 403);
        }

        // Récupérer le service pour avoir la durée
        $service = Service::find($request->service_id);
        
        // Récupérer le coiffeur
        $coiffeur = Coiffeur::find($request->coiffeur_id);

        // ========== VÉRIFICATION 1 : LE COIFFEUR TRAVAILLE CE JOUR ==========
        
        // Convertir la date en objet Carbon
        $date = Carbon::parse($request->date_reservation);
        $jourSemaine = $this->getJourSemaine($date->dayOfWeek);
        
        // Vérifier si le coiffeur a défini ses horaires pour ce jour
        $disponibilite = Disponibilite::where('coiffeur_id', $request->coiffeur_id)
            ->where('jour_semaine', $jourSemaine)
            ->first();

        if (!$disponibilite) {
            return response()->json([
                'success' => false,
                'message' => 'Le coiffeur ne travaille pas ce jour-là.'
            ], 422);
        }

        // ========== VÉRIFICATION 2 : L'HEURE EST DANS LES HORAIRES ==========
        
        $heureDebut = Carbon::parse($request->heure_debut);
        $heureFin = $heureDebut->copy()->addMinutes($service->duree);
        
        $dispoDebut = Carbon::parse($disponibilite->heure_debut);
        $dispoFin = Carbon::parse($disponibilite->heure_fin);

        // Vérifier que le créneau est dans les horaires de travail
        if ($heureDebut->lt($dispoDebut) || $heureFin->gt($dispoFin)) {
            return response()->json([
                'success' => false,
                'message' => "Le créneau demandé est en dehors des horaires de travail du coiffeur ({$disponibilite->heure_debut} - {$disponibilite->heure_fin})."
            ], 422);
        }

        // ========== VÉRIFICATION 3 : PAS DE CONFLIT AVEC D'AUTRES RÉSERVATIONS ==========
        
        $conflits = Reservation::where('coiffeur_id', $request->coiffeur_id)
            ->where('date_reservation', $request->date_reservation)
            ->whereIn('statut', ['en_attente', 'confirmee']) // Ignorer les annulées
            ->where(function($query) use ($heureDebut, $heureFin) {
                // Vérifier les chevauchements
                $query->whereBetween('heure_debut', [$heureDebut->format('H:i'), $heureFin->format('H:i')])
                    ->orWhereBetween('heure_fin', [$heureDebut->format('H:i'), $heureFin->format('H:i')])
                    ->orWhere(function($q) use ($heureDebut, $heureFin) {
                        $q->where('heure_debut', '<=', $heureDebut->format('H:i'))
                          ->where('heure_fin', '>=', $heureFin->format('H:i'));
                    });
            })
            ->exists();

        if ($conflits) {
            return response()->json([
                'success' => false,
                'message' => 'Ce créneau horaire n\'est pas disponible. Le coiffeur a déjà une réservation.'
            ], 422);
        }

        // ========== CRÉER LA RÉSERVATION ==========
        
        $reservation = Reservation::create([
            'client_id' => $user->id,
            'coiffeur_id' => $request->coiffeur_id,
            'service_id' => $request->service_id,
            'date_reservation' => $request->date_reservation,
            'heure_debut' => $heureDebut->format('H:i'),
            'heure_fin' => $heureFin->format('H:i'),
            'statut' => 'en_attente', // Statut par défaut
            'note_client' => $request->note_client,
        ]);

        // // Charger les relations pour la réponse
        // $reservation->load(['coiffeur.user', 'coiffeur.salon', 'service', 'client']);

        // // Envoyer l'email au client
        // try {
        //     Mail::to($user->email)->send(new ReservationCreatedMail($reservation));
        // } catch (\Exception $e) {
        //     // Log l'erreur mais ne bloque pas la réservation
        //     \Log::error('Erreur envoi email client: ' . $e->getMessage());
        // }

        // // Envoyer l'email au coiffeur
        // try {
        //     Mail::to($reservation->coiffeur->user->email)->send(new NewReservationCoiffeurMail($reservation));
        // } catch (\Exception $e) {
        //     \Log::error('Erreur envoi email coiffeur: ' . $e->getMessage());
        // }


        // Charger les relations pour la réponse
        $reservation->load(['coiffeur.user', 'coiffeur.salon', 'service']);

        return response()->json([
            'success' => true,
            'message' => 'Réservation créée avec succès. En attente de confirmation du coiffeur.',
            'data' => [
                'reservation' => $reservation
            ]
        ], 201);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        } 
    }

    /**
     * 🔍 AFFICHER UNE RÉSERVATION SPÉCIFIQUE
     * 
     * Route : GET /api/reservations/{id}
     * Accessible par : Le client ou le coiffeur concerné
     */
    public function show(Request $request, string $id)
    {
        try {
            $user = $request->user();
        
        // Récupérer la réservation avec toutes les relations
        $reservation = Reservation::with(['client', 'coiffeur.user', 'coiffeur.salon', 'service'])
            ->find($id);

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Réservation non trouvée.'
            ], 404);
        }

        // Vérifier que l'utilisateur a le droit de voir cette réservation
        $estProprietaire = ($user->isClient() && $reservation->client_id === $user->id) ||
                          ($user->isCoiffeur() && $reservation->coiffeur_id === $user->coiffeur->id) ||
                          $user->isAdmin();

        if (!$estProprietaire) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'avez pas accès à cette réservation.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'reservation' => $reservation
            ]
        ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ✏️ METTRE À JOUR LE STATUT (Coiffeur ou Client)
     * 
     * Route : PUT /api/reservations/{id}/statut
     * Accessible par : Le coiffeur (confirmer/refuser/terminer) ou le client (annuler)
     */
    public function updateStatut(UpdateReservationStatutRequest $request, string $id)
    {
        try {
            $user = $request->user();
        
        // Récupérer la réservation
        $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Réservation non trouvée.'
            ], 404);
        }

        // ========== LOGIQUE SELON LE RÔLE ==========
        
        if ($user->isCoiffeur()) {
            // Le coiffeur peut confirmer, refuser ou terminer
            $coiffeur = $user->coiffeur;
            
            if ($reservation->coiffeur_id !== $coiffeur->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez modifier que vos propres réservations.'
                ], 403);
            }

            // Le coiffeur peut changer le statut
            $reservation->update([
                'statut' => $request->statut,
                'note_coiffeur' => $request->note_coiffeur,
            ]);

            $message = match($request->statut) {
                'confirmee' => 'Réservation confirmée.',
                'annulee' => 'Réservation refusée.',
                'terminee' => 'Réservation marquée comme terminée.',
                default => 'Statut mis à jour.'
            };

        } elseif ($user->isClient()) {
            // Le client ne peut qu'annuler
            if ($reservation->client_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez modifier que vos propres réservations.'
                ], 403);
            }

            if ($request->statut !== 'annulee') {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez qu\'annuler votre réservation.'
                ], 403);
            }

            $reservation->update(['statut' => 'annulee']);
            $message = 'Réservation annulée.';

        } else {
            // Admin peut tout faire
            $reservation->update([
                'statut' => $request->statut,
                'note_coiffeur' => $request->note_coiffeur,
            ]);
            $message = 'Statut mis à jour.';
        }

        // // Dans la méthode updateStatut() - APRÈS la mise à jour du statut :
        // $reservation->refresh();
        // $reservation->load(['client', 'coiffeur.user', 'service']);

        // // Envoyer l'email selon le statut
        // try {
        //     if ($request->statut === 'confirmee') {
        //         Mail::to($reservation->client->email)->send(new ReservationConfirmedMail($reservation));
        //     } elseif ($request->statut === 'annulee') {
        //         Mail::to($reservation->client->email)->send(new ReservationCanceledMail($reservation));
        //         // Notifier aussi le coiffeur
        //         Mail::to($reservation->coiffeur->user->email)->send(new ReservationCanceledMail($reservation));
        //     }
        // } catch (\Exception $e) {
        //     \Log::error('Erreur envoi email statut: ' . $e->getMessage());
        // }

        $reservation->refresh();
        $reservation->load(['client', 'coiffeur.user', 'service']);

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'reservation' => $reservation
            ]
        ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🗑️ SUPPRIMER UNE RÉSERVATION
     * 
     * Route : DELETE /api/reservations/{id}
     * Accessible par : Admin uniquement
     */
    public function destroy(string $id)
    {
        try {
            $reservation = Reservation::find($id);

        if (!$reservation) {
            return response()->json([
                'success' => false,
                'message' => 'Réservation non trouvée.'
            ], 404);
        }

        $reservation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Réservation supprimée avec succès.'
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 📅 VÉRIFIER LA DISPONIBILITÉ D'UN CRÉNEAU
     * 
     * Route : POST /api/reservations/check-disponibilite
     * Accessible par : Tout utilisateur authentifié
     */
    public function checkDisponibilite(Request $request)
    {
        try {
            $request->validate([
            'coiffeur_id' => ['required', 'exists:coiffeurs,id'],
            'service_id' => ['required', 'exists:services,id'],
            'date_reservation' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
        ]);

        $service = Service::find($request->service_id);
        $date = Carbon::parse($request->date_reservation);
        $jourSemaine = $this->getJourSemaine($date->dayOfWeek);
        
        // Vérifier la disponibilité du coiffeur
        $disponibilite = Disponibilite::where('coiffeur_id', $request->coiffeur_id)
            ->where('jour_semaine', $jourSemaine)
            ->first();

        if (!$disponibilite) {
            return response()->json([
                'success' => false,
                'disponible' => false,
                'message' => 'Le coiffeur ne travaille pas ce jour-là.'
            ], 200);
        }

        // Calculer l'heure de fin
        $heureDebut = Carbon::parse($request->heure_debut);
        $heureFin = $heureDebut->copy()->addMinutes($service->duree);

        // Vérifier les conflits
        $conflits = Reservation::where('coiffeur_id', $request->coiffeur_id)
            ->where('date_reservation', $request->date_reservation)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function($query) use ($heureDebut, $heureFin) {
                $query->whereBetween('heure_debut', [$heureDebut->format('H:i'), $heureFin->format('H:i')])
                    ->orWhereBetween('heure_fin', [$heureDebut->format('H:i'), $heureFin->format('H:i')])
                    ->orWhere(function($q) use ($heureDebut, $heureFin) {
                        $q->where('heure_debut', '<=', $heureDebut->format('H:i'))
                          ->where('heure_fin', '>=', $heureFin->format('H:i'));
                    });
            })
            ->exists();

        return response()->json([
            'success' => true,
            'disponible' => !$conflits,
            'message' => $conflits ? 'Créneau indisponible.' : 'Créneau disponible.',
            'details' => [
                'heure_debut' => $heureDebut->format('H:i'),
                'heure_fin' => $heureFin->format('H:i'),
                'duree' => $service->duree . ' minutes'
            ]
        ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * Convertir le numéro du jour en nom français
     */
    private function getJourSemaine(int $dayOfWeek): string
    {
        try {
            return match($dayOfWeek) {
            1 => 'lundi',
            2 => 'mardi',
            3 => 'mercredi',
            4 => 'jeudi',
            5 => 'vendredi',
            6 => 'samedi',
            0 => 'dimanche',
            default => 'lundi'
        };
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
