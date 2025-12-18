<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * 📋 LISTER TOUS LES SERVICES
     * 
     * Route : GET /api/services
     * Accessible par : Tout le monde (public)
     */
    public function index(Request $request)
    {
        try {
            // Construire la requête de base
        $query = Service::query();

        // ========== FILTRES OPTIONNELS ==========
        
        // Filtrer par catégorie si fournie
        if ($request->has('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        // Filtrer par prix maximum
        if ($request->has('prix_max')) {
            $query->where('prix', '<=', $request->prix_max);
        }

        // Filtrer par prix minimum
        if ($request->has('prix_min')) {
            $query->where('prix', '>=', $request->prix_min);
        }

        // Recherche par nom (contient le texte)
        if ($request->has('search')) {
            $query->where('nom', 'LIKE', '%' . $request->search . '%');
        }

        // Afficher seulement les services actifs par défaut
        if (!$request->has('tous')) {
            $query->where('actif', true);
        }

        // ========== TRI ==========
        
        // Trier par prix (croissant ou décroissant)
        if ($request->has('sort_prix')) {
            $order = $request->sort_prix === 'desc' ? 'desc' : 'asc';
            $query->orderBy('prix', $order);
        }
        
        // Trier par popularité (les populaires en premier)
        if ($request->has('sort_populaire')) {
            $query->orderBy('populaire', 'desc');
        }

        // Tri par défaut : plus récents en premier
        $query->orderBy('created_at', 'desc');

        // ========== PAGINATION ==========
        
        // Paginer les résultats (15 par page par défaut)
        $services = $query->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => $services
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

//     public function index(Request $request): JsonResponse
//     {
//         // Construire la requête de base
//         $query = Service::query();

//         // ========== FILTRES DE RECHERCHE ==========
    
//         // 1. Recherche par nom ou description (texte libre)
//         if ($request->has('search')) {
//             $search = $request->search;
//             $query->where(function($q) use ($search) {
//                 $q->where('nom', 'LIKE', '%' . $search . '%')
//                   ->orWhere('description', 'LIKE', '%' . $search . '%');
//             });
//         }
    
//         // 2. Filtrer par catégorie
//         if ($request->has('categorie')) {
//         $query->where('categorie', $request->categorie);
//         }

//         // 3. Filtrer par prix maximum
//         if ($request->has('prix_max')) {
//             $query->where('prix', '<=', $request->prix_max);
//         }

//         // 4. Filtrer par prix minimum
//         if ($request->has('prix_min')) {
//         $query->where('prix', '>=', $request->prix_min);
//         }

//         // 5. Filtrer par fourchette de prix
//         if ($request->has('prix_entre')) {
//             // Format attendu : "5000,15000"
//                $prix = explode(',', $request->prix_entre);
//                if (count($prix) === 2) {
//                    $query->whereBetween('prix', [$prix[0], $prix[1]]);
//                }
//         }

//         // 6. Afficher seulement les services populaires
//          if ($request->has('populaire') && $request->populaire == 'true') {
//             $query->where('populaire', true);
//         }

//         // 7. Afficher seulement les services actifs (par défaut)
//         if (!$request->has('tous')) {
//              $query->where('actif', true);
//         }

//         // ========== TRI ==========
    
//         // 1. Trier par prix (croissant ou décroissant)
//         if ($request->has('sort_prix')) {
//             $order = $request->sort_prix === 'desc' ? 'desc' : 'asc';
//             $query->orderBy('prix', $order);
//         }
    
//         // 2. Trier par popularité (les populaires en premier)
//         elseif ($request->has('sort_populaire')) {
//             $query->orderBy('populaire', 'desc')
//                   ->orderBy('nom', 'asc');
//         }
    
//         // 3. Trier par nom (A-Z)
//         elseif ($request->has('sort_nom')) {
//             $order = $request->sort_nom === 'desc' ? 'desc' : 'asc';
//             $query->orderBy('nom', $order);
//         }
    
//         // 4. Tri par défaut : plus récents en premier
//         else {
//             $query->orderBy('created_at', 'desc');
//         }

//         // ========== PAGINATION ==========
    
//         $perPage = $request->per_page ?? 15;
//         $services = $query->paginate($perPage);

//         return response()->json([
//             'success' => true,
//             'data' => $services
//         ], 200);
//        }

    /**
     * ➕ CRÉER UN NOUVEAU SERVICE
     * 
     * Route : POST /api/services
     * Accessible par : Admin uniquement
     */
    public function store(StoreServiceRequest $request)
    {
        // Préparer les données à insérer
       try {
         $data = [
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix,
            'duree' => $request->duree,
            'categorie' => $request->categorie,
            'populaire' => $request->populaire ?? false,
            'actif' => $request->actif ?? true,
        ];

        // ========== GÉRER L'UPLOAD DE LA PHOTO ==========
        
        // if ($request->hasFile('photo')) {
        //     // Uploader la photo dans storage/app/public/services/
        //     $photoPath = $request->file('photo')->store('services', 'public');
        //     $data['photo'] = $photoPath;
        // }

        // Créer le service
        $service = Service::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Service créé avec succès.',
            'data' => [
                'service' => $service
            ]
        ], 201);
       } catch (\Throwable $th) {
        //throw $th;
        return $th->getMessage();
       } // Code 201 = Created
    }

    /**
     * 🔍 AFFICHER UN SERVICE SPÉCIFIQUE
     * 
     * Route : GET /api/services/{id}
     * Accessible par : Tout le monde (public)
     */
    public function show(string $id)
    {
        try {
            // Récupérer le service par son ID
        $service = Service::find($id);

        // Vérifier si le service existe
        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service non trouvé.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'service' => $service
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * ✏️ METTRE À JOUR UN SERVICE
     * 
     * Route : PUT/PATCH /api/services/{id}
     * Accessible par : Admin uniquement
     */
    public function update(UpdateServiceRequest $request, string $id)
    {
        try {
            // Récupérer le service
        $service = Service::find($id);

        // Vérifier si le service existe
        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service non trouvé.'
            ], 404);
        }

        // Tableau des données à mettre à jour
        $dataToUpdate = [];

        // ========== METTRE À JOUR LES CHAMPS TEXTE ==========
        
        if ($request->filled('nom')) {
            $dataToUpdate['nom'] = $request->nom;
        }

        if ($request->filled('description')) {
            $dataToUpdate['description'] = $request->description;
        }

        if ($request->filled('prix')) {
            $dataToUpdate['prix'] = $request->prix;
        }

        if ($request->filled('duree')) {
            $dataToUpdate['duree'] = $request->duree;
        }

        if ($request->filled('categorie')) {
            $dataToUpdate['categorie'] = $request->categorie;
        }

        if ($request->has('populaire')) {
            $dataToUpdate['populaire'] = $request->populaire;
        }

        if ($request->has('actif')) {
            $dataToUpdate['actif'] = $request->actif;
        }

        // ========== GÉRER L'UPLOAD DE LA NOUVELLE PHOTO ==========
        
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($service->photo && Storage::disk('public')->exists($service->photo)) {
                Storage::disk('public')->delete($service->photo);
            }

            // Uploader la nouvelle photo
            $photoPath = $request->file('photo')->store('services', 'public');
            $dataToUpdate['photo'] = $photoPath;
        }

        // Mettre à jour le service
        $service->update($dataToUpdate);

        // Recharger le service pour avoir les données à jour
        $service->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Service mis à jour avec succès.',
            'data' => [
                'service' => $service
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🗑️ SUPPRIMER UN SERVICE
     * 
     * Route : DELETE /api/services/{id}
     * Accessible par : Admin uniquement
     */
    public function destroy(string $id)
    {
        try {
            // Récupérer le service
        $service = Service::find($id);

        // Vérifier si le service existe
        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service non trouvé.'
            ], 404);
        }

        // Supprimer la photo si elle existe
        if ($service->photo && Storage::disk('public')->exists($service->photo)) {
            Storage::disk('public')->delete($service->photo);
        }

        // Supprimer le service de la base de données
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service supprimé avec succès.'
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
