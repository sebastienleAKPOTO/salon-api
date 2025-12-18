<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\User;
use App\Models\Coiffeur;
use App\Models\Salon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * 📊 DASHBOARD PRINCIPAL (adapté au rôle)
     * 
     * Route : GET /api/dashboard
     * Accessible par : Utilisateur authentifié
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

        // Rediriger vers le bon dashboard selon le rôle
        if ($user->isClient()) {
            return $this->dashboardClient($user);
        } elseif ($user->isCoiffeur()) {
            return $this->dashboardCoiffeur($user);
        } elseif ($user->isAdmin()) {
            return $this->dashboardAdmin();
        }

        return response()->json([
            'success' => false,
            'message' => 'Rôle non reconnu.'
        ], 403);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 👤 DASHBOARD CLIENT
     */
    private function dashboardClient(User $user)
    {
        // ========== STATISTIQUES CLIENT ==========
        
        try {
            // Nombre total de réservations
        $totalReservations = Reservation::where('client_id', $user->id)->count();
        
        // Réservations en attente
        $enAttente = Reservation::where('client_id', $user->id)
            ->where('statut', 'en_attente')
            ->count();
        
        // Réservations confirmées
        $confirmees = Reservation::where('client_id', $user->id)
            ->where('statut', 'confirmee')
            ->count();
        
        // Réservations terminées
        $terminees = Reservation::where('client_id', $user->id)
            ->where('statut', 'terminee')
            ->count();
        
        // Prochaine réservation
        $prochaineReservation = Reservation::where('client_id', $user->id)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where('date_reservation', '>=', Carbon::today())
            ->orderBy('date_reservation', 'asc')
            ->orderBy('heure_debut', 'asc')
            ->with(['coiffeur.user', 'coiffeur.salon', 'service'])
            ->first();
        
        // Historique récent (5 dernières)
        $historiqueRecent = Reservation::where('client_id', $user->id)
            ->orderBy('date_reservation', 'desc')
            ->orderBy('heure_debut', 'desc')
            ->with(['coiffeur.user', 'coiffeur.salon', 'service'])
            ->limit(5)
            ->get();
        
        // Service le plus réservé par le client
        $serviceFavori = Reservation::where('client_id', $user->id)
            ->select('service_id', DB::raw('COUNT(*) as total'))
            ->groupBy('service_id')
            ->orderBy('total', 'desc')
            ->with('service')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'role' => 'client',
                'statistiques' => [
                    'total_reservations' => $totalReservations,
                    'en_attente' => $enAttente,
                    'confirmees' => $confirmees,
                    'terminees' => $terminees,
                ],
                'prochaine_reservation' => $prochaineReservation,
                'historique_recent' => $historiqueRecent,
                'service_favori' => $serviceFavori ? $serviceFavori->service : null,
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ✂️ DASHBOARD COIFFEUR
     */
    private function dashboardCoiffeur(User $user)
    {
        try {
            // Récupérer le profil coiffeur
        $coiffeur = $user->coiffeur;

        if (!$coiffeur) {
            return response()->json([
                'success' => false,
                'message' => 'Profil coiffeur non trouvé.'
            ], 404);
        }

        // ========== STATISTIQUES COIFFEUR ==========
        
        // Nombre total de réservations
        $totalReservations = Reservation::where('coiffeur_id', $coiffeur->id)->count();
        
        // Réservations d'aujourd'hui
        $aujourdhui = Carbon::today();
        $reservationsAujourdhui = Reservation::where('coiffeur_id', $coiffeur->id)
            ->whereDate('date_reservation', $aujourdhui)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->with(['client', 'service'])
            ->orderBy('heure_debut', 'asc')
            ->get();
        
        // Nombre de réservations aujourd'hui
        $nombreAujourdhui = $reservationsAujourdhui->count();
        
        // Réservations en attente (à confirmer)
        $enAttente = Reservation::where('coiffeur_id', $coiffeur->id)
            ->where('statut', 'en_attente')
            ->count();
        
        // Réservations confirmées à venir
        $aVenir = Reservation::where('coiffeur_id', $coiffeur->id)
            ->where('statut', 'confirmee')
            ->where('date_reservation', '>=', $aujourdhui)
            ->count();
        
        // Réservations terminées ce mois-ci
        $debutMois = Carbon::now()->startOfMonth();
        $finMois = Carbon::now()->endOfMonth();
        $termineeCeMois = Reservation::where('coiffeur_id', $coiffeur->id)
            ->where('statut', 'terminee')
            ->whereBetween('date_reservation', [$debutMois, $finMois])
            ->count();
        
        // Services les plus demandés
        $servicesPopulaires = Reservation::where('coiffeur_id', $coiffeur->id)
            ->select('service_id', DB::raw('COUNT(*) as total'))
            ->groupBy('service_id')
            ->orderBy('total', 'desc')
            ->with('service')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return [
                    'service' => $item->service,
                    'nombre_reservations' => $item->total
                ];
            });
        
        // Revenu estimé ce mois (basé sur les réservations terminées)
        $revenuEstime = Reservation::where('coiffeur_id', $coiffeur->id)
            ->where('statut', 'terminee')
            ->whereBetween('date_reservation', [$debutMois, $finMois])
            ->join('services', 'reservations.service_id', '=', 'services.id')
            ->sum('services.prix');
        
        // Prochaines réservations (5 prochaines)
        $prochaines = Reservation::where('coiffeur_id', $coiffeur->id)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where(function($query) use ($aujourdhui) {
                $query->where('date_reservation', '>', $aujourdhui)
                    ->orWhere(function($q) use ($aujourdhui) {
                        $q->where('date_reservation', '=', $aujourdhui)
                          ->where('heure_debut', '>', Carbon::now()->format('H:i'));
                    });
            })
            ->orderBy('date_reservation', 'asc')
            ->orderBy('heure_debut', 'asc')
            ->with(['client', 'service'])
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'role' => 'coiffeur',
                'coiffeur' => $coiffeur->load('salon'),
                'statistiques' => [
                    'total_reservations' => $totalReservations,
                    'aujourd_hui' => $nombreAujourdhui,
                    'en_attente' => $enAttente,
                    'a_venir' => $aVenir,
                    'terminees_ce_mois' => $termineeCeMois,
                    'revenu_estime_mois' => $revenuEstime,
                ],
                'reservations_aujourdhui' => $reservationsAujourdhui,
                'prochaines_reservations' => $prochaines,
                'services_populaires' => $servicesPopulaires,
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 👨‍💼 DASHBOARD ADMIN
     */
    private function dashboardAdmin()
    {
        // ========== STATISTIQUES GLOBALES ==========
        
        // Nombre total d'utilisateurs
        try {
            $totalUsers = User::count();
        $totalClients = User::where('role', 'client')->count();
        $totalCoiffeurs = User::where('role', 'coiffeur')->count();
        
        // Nombre de salons
        $totalSalons = Salon::count();
        
        // Nombre de services
        $totalServices = Service::count();
        
        // Nombre total de réservations
        $totalReservations = Reservation::count();
        
        // Réservations par statut
        $parStatut = Reservation::select('statut', DB::raw('COUNT(*) as total'))
            ->groupBy('statut')
            ->get()
            ->pluck('total', 'statut');
        
        // Réservations aujourd'hui
        $aujourdhui = Carbon::today();
        $reservationsAujourdhui = Reservation::whereDate('date_reservation', $aujourdhui)
            ->count();
        
        // Réservations ce mois
        $debutMois = Carbon::now()->startOfMonth();
        $finMois = Carbon::now()->endOfMonth();
        $reservationsCeMois = Reservation::whereBetween('date_reservation', [$debutMois, $finMois])
            ->count();
        
        // Services les plus populaires
        $servicesPopulaires = Reservation::select('service_id', DB::raw('COUNT(*) as total'))
            ->groupBy('service_id')
            ->orderBy('total', 'desc')
            ->with('service')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return [
                    'service' => $item->service,
                    'nombre_reservations' => $item->total
                ];
            });
        
        // Coiffeurs les plus demandés
        $coiffeursPopulaires = Reservation::select('coiffeur_id', DB::raw('COUNT(*) as total'))
            ->groupBy('coiffeur_id')
            ->orderBy('total', 'desc')
            ->with('coiffeur.user')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return [
                    'coiffeur' => $item->coiffeur,
                    'nombre_reservations' => $item->total
                ];
            });
        
        // Chiffre d'affaires estimé ce mois
        $chiffreAffairesMois = Reservation::where('statut', 'terminee')
            ->whereBetween('date_reservation', [$debutMois, $finMois])
            ->join('services', 'reservations.service_id', '=', 'services.id')
            ->sum('services.prix');
        
        // Réservations des 7 derniers jours (pour un graphique)
        $reservations7Jours = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Reservation::whereDate('date_reservation', $date)->count();
            $reservations7Jours[] = [
                'date' => $date->format('Y-m-d'),
                'jour' => $date->locale('fr')->isoFormat('ddd'),
                'nombre' => $count
            ];
        }
        
        // Dernières réservations
        $dernieresReservations = Reservation::with(['client', 'coiffeur.user', 'service'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'role' => 'admin',
                'statistiques' => [
                    'utilisateurs' => [
                        'total' => $totalUsers,
                        'clients' => $totalClients,
                        'coiffeurs' => $totalCoiffeurs,
                    ],
                    'salons' => $totalSalons,
                    'services' => $totalServices,
                    'reservations' => [
                        'total' => $totalReservations,
                        'aujourd_hui' => $reservationsAujourdhui,
                        'ce_mois' => $reservationsCeMois,
                        'en_attente' => $parStatut['en_attente'] ?? 0,
                        'confirmees' => $parStatut['confirmee'] ?? 0,
                        'annulees' => $parStatut['annulee'] ?? 0,
                        'terminees' => $parStatut['terminee'] ?? 0,
                    ],
                    'chiffre_affaires_mois' => $chiffreAffairesMois,
                ],
                'services_populaires' => $servicesPopulaires,
                'coiffeurs_populaires' => $coiffeursPopulaires,
                'reservations_7_jours' => $reservations7Jours,
                'dernieres_reservations' => $dernieresReservations,
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 📊 STATISTIQUES PERSONNALISÉES (par période)
     * 
     * Route : GET /api/dashboard/stats
     * Accessible par : Utilisateur authentifié
     */
    public function stats(Request $request)
    {
        try {
            // Valider les paramètres
        $request->validate([
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ]);

        $user = $request->user();
        $dateDebut = $request->date_debut ? Carbon::parse($request->date_debut) : Carbon::now()->subDays(30);
        $dateFin = $request->date_fin ? Carbon::parse($request->date_fin) : Carbon::now();

        // Stats selon le rôle
        if ($user->isCoiffeur()) {
            $coiffeur = $user->coiffeur;
            
            $reservations = Reservation::where('coiffeur_id', $coiffeur->id)
                ->whereBetween('date_reservation', [$dateDebut, $dateFin])
                ->get();
            
            $stats = [
                'total' => $reservations->count(),
                'confirmees' => $reservations->where('statut', 'confirmee')->count(),
                'terminees' => $reservations->where('statut', 'terminee')->count(),
                'annulees' => $reservations->where('statut', 'annulee')->count(),
                'revenu_estime' => $reservations->where('statut', 'terminee')->sum('service.prix'),
            ];
            
        } elseif ($user->isClient()) {
            $reservations = Reservation::where('client_id', $user->id)
                ->whereBetween('date_reservation', [$dateDebut, $dateFin])
                ->get();
            
            $stats = [
                'total' => $reservations->count(),
                'en_attente' => $reservations->where('statut', 'en_attente')->count(),
                'confirmees' => $reservations->where('statut', 'confirmee')->count(),
                'terminees' => $reservations->where('statut', 'terminee')->count(),
            ];
            
        } else {
            // Admin - stats globales
            $reservations = Reservation::whereBetween('date_reservation', [$dateDebut, $dateFin])
                ->get();
            
            $stats = [
                'total' => $reservations->count(),
                'en_attente' => $reservations->where('statut', 'en_attente')->count(),
                'confirmees' => $reservations->where('statut', 'confirmee')->count(),
                'terminees' => $reservations->where('statut', 'terminee')->count(),
                'annulees' => $reservations->where('statut', 'annulee')->count(),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'periode' => [
                    'debut' => $dateDebut->format('Y-m-d'),
                    'fin' => $dateFin->format('Y-m-d'),
                ],
                'statistiques' => $stats,
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
