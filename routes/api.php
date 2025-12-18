<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CoiffeurController;
use App\Http\Controllers\Api\CommentaireController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DisponibiliteController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\SalonController;
use App\Http\Controllers\Api\ServiceController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// ========== ROUTES PUBLIQUES (sans authentification) ==========

/**
 * Inscription d'un nouvel utilisateur
 * POST /api/register
 */
Route::post('/register', [AuthController::class, 'register']);

/**
 * Connexion d'un utilisateur
 * POST /api/login
 */
Route::post('/login', [AuthController::class, 'login']);

/**
 * Lister tous les services (avec filtres et recherche)
 * GET /api/services
 */
Route::get('/services', [ServiceController::class, 'index']);

/**
 * Afficher un service spécifique
 * GET /api/services/{id}
 */
Route::get('/services/{id}', [ServiceController::class, 'show']);

/**
 * Lister les disponibilités d'un coiffeur spécifique
 * GET /api/coiffeurs/{coiffeur_id}/disponibilites
 */
Route::get('/coiffeurs/{coiffeur_id}/disponibilites', [DisponibiliteController::class, 'index']);

/**
 * Afficher une disponibilité spécifique
 * GET /api/disponibilites/{id}
 */
Route::get('/disponibilites/{id}', [DisponibiliteController::class, 'show']);

/**
 * Rechercher et lister les coiffeurs
 * GET /api/coiffeurs?search=Jean&salon_id=1&note_min=4
 */
Route::get('/coiffeurs', [CoiffeurController::class, 'index']);

/**
 * Afficher un coiffeur
 * GET /api/coiffeurs/{id}
 */
Route::get('/coiffeurs/{id}', [CoiffeurController::class, 'show']);

/**
 * Lister les commentaires d'un coiffeur
 * GET /api/coiffeurs/{coiffeur_id}/commentaires
 */
Route::get('/coiffeurs/{coiffeur_id}/commentaires', [CommentaireController::class, 'index']);

/**
 * Afficher un commentaire
 * GET /api/commentaires/{id}
 */
Route::get('/commentaires/{id}', [CommentaireController::class, 'show']);

/**
 * Lister les salons
 * GET /api/salons
 */
Route::get('/salons', [SalonController::class, 'index']);

Route::post('/salons', [SalonController::class, 'store']);

/**
 * Afficher un salon
 * GET /api/salons/{id}
 */
Route::get('/salons/{id}', [SalonController::class, 'show']);



// ========== ROUTES PROTÉGÉES (nécessitent un token) ==========

/**
 * Groupe de routes qui nécessitent une authentification
 * Toutes ces routes doivent avoir le header : Authorization: Bearer {token}
 */
Route::middleware('auth:sanctum')->group(function () {
    
    /**
     * Déconnexion de l'utilisateur
     * POST /api/logout
     */
    Route::post('/logout', [AuthController::class, 'logout']);
    
    /**
     * Récupérer les infos de l'utilisateur connecté
     * GET /api/me
     */
    Route::get('/me', [AuthController::class, 'me']);
    
    // 📌 Ici tu ajouteras les autres routes protégées plus tard
    // Route::apiResource('services', ServiceController::class);
    // Route::apiResource('reservations', ReservationController::class);

    // ========== GESTION DU PROFIL ==========
    
    /**
     * Afficher le profil de l'utilisateur connecté
     * GET /api/profile
     */
    Route::get('/profile', [ProfileController::class, 'show']);
    
    /**
     * Mettre à jour le profil
     * PUT/PATCH /api/profile
     */
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::patch('/profile', [ProfileController::class, 'update']);
    
    /**
     * Supprimer la photo de profil
     * DELETE /api/profile/photo
     */
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);

        // ========== authentification requise ==========

    /**
     * Lister mes réservations
     * GET /api/reservations
     */
    Route::get('/reservations', [ReservationController::class, 'index']);
    
    /**
     * Afficher une réservation
     * GET /api/reservations/{id}
     */
    Route::get('/reservations/{id}', [ReservationController::class, 'show']);
    
    /**
     * Vérifier la disponibilité d'un créneau
     * POST /api/reservations/check-disponibilite
     */
    Route::post('/reservations/check-disponibilite', [ReservationController::class, 'checkDisponibilite']);
    
    /**
     * Créer une réservation (Client uniquement)
     * POST /api/reservations
     */
    Route::post('/reservations', [ReservationController::class, 'store']);
    
    /**
     * Mettre à jour le statut (Coiffeur ou Client)
     * PUT /api/reservations/{id}/statut
     */
    Route::put('/reservations/{id}/statut', [ReservationController::class, 'updateStatut']);

    /**
     * Dashboard principal (adapté au rôle)
     * GET /api/dashboard
     */
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    /**
     * Statistiques personnalisées par période
     * GET /api/dashboard/stats?date_debut=2024-01-01&date_fin=2024-12-31
     */
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    /**
     * Créer un commentaire (Client)
     * POST /api/commentaires
     */
    Route::post('/commentaires', [CommentaireController::class, 'store']);
    
    /**
     * Supprimer un commentaire
     * DELETE /api/commentaires/{id}
     */
    Route::delete('/commentaires/{id}', [CommentaireController::class, 'destroy']);

});

// ========== ROUTES ADMIN ==========

// Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/services', [ServiceController::class, 'store']);
    
    /**
     * Créer un nouveau service
     * POST /api/services
     */
    
    /**
     * Mettre à jour un service
     * PUT/PATCH /api/services/{id}
     */
    Route::put('/services/{id}', [ServiceController::class, 'update']);
    Route::patch('/services/{id}', [ServiceController::class, 'update']);
    
    /**
     * Supprimer un service
     * DELETE /api/services/{id}
     */
    Route::delete('/services/{id}', [ServiceController::class, 'destroy']);


    /**
     * Supprimer une réservation
     * DELETE /api/reservations/{id}
     */
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']);
// });

// Route::middleware(['auth:sanctum', 'role:coiffeur'])->group(function () {
    
    /**
     * Voir mes disponibilités
     * GET /api/mes-disponibilites
     */
    Route::get('/mes-disponibilites', [DisponibiliteController::class, 'mesDisponibilites']);
    
    /**
     * Créer une disponibilité
     * POST /api/disponibilites
     */
    Route::post('/disponibilites', [DisponibiliteController::class, 'store']);
    
    /**
     * Définir toutes les disponibilités en une fois
     * POST /api/disponibilites/batch
     */
    Route::post('/disponibilites/batch', [DisponibiliteController::class, 'storeBatch']);
    
    /**
     * Mettre à jour une disponibilité
     * PUT/PATCH /api/disponibilites/{id}
     */
    Route::put('/disponibilites/{id}', [DisponibiliteController::class, 'update']);
    Route::patch('/disponibilites/{id}', [DisponibiliteController::class, 'update']);
    
    /**
     * Supprimer une disponibilité
     * DELETE /api/disponibilites/{id}
     */
    Route::delete('/disponibilites/{id}', [DisponibiliteController::class, 'destroy']);
// });

// ========== ROUTES PROTÉGÉES - CLIENT ==========

// Route::middleware(['auth:sanctum', 'role:client'])->group(function () {
    
    /**
     * Mes favoris
     * GET /api/mes-favoris
     */
    Route::get('/mes-favoris', [FavoriteController::class, 'index']);
    
    /**
     * Ajouter un favori
     * POST /api/favoris
     */
    Route::post('/favoris', [FavoriteController::class, 'store']);
    
    /**
     * Vérifier si un coiffeur est favori
     * GET /api/favoris/check/{coiffeur_id}
     */
    Route::get('/favoris/check/{coiffeur_id}', [FavoriteController::class, 'check']);
    
    /**
     * Retirer un favori
     * DELETE /api/favoris/{coiffeur_id}
     */
    Route::delete('/favoris/{coiffeur_id}', [FavoriteController::class, 'destroy']);
// });


// ========== ROUTES PROTÉGÉES - ADMIN ==========

// Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    
    /**
     * Créer un salon
     * POST /api/salons
     */
    Route::post('/salons', [SalonController::class, 'store']);
    
    /**
     * Mettre à jour un salon
     * PUT/PATCH /api/salons/{id}
     */
    Route::put('/salons/{id}', [SalonController::class, 'update']);
    Route::patch('/salons/{id}', [SalonController::class, 'update']);
    
    /**
     * Supprimer un salon
     * DELETE /api/salons/{id}
     */
    Route::delete('/salons/{id}', [SalonController::class, 'destroy']);
// });