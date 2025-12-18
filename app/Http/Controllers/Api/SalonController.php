<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSalonRequest;
use App\Http\Requests\UpdateSalonRequest;
use App\Models\Salon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SalonController extends Controller
{
    /**
     * 📋 LISTER TOUS LES SALONS
     * 
     * Route : GET /api/salons
     * Accessible par : Tout le monde
     */
    public function index(Request $request): JsonResponse
    {
        $query = Salon::withCount('coiffeurs');

        // Filtrer par statut (actif par défaut)
        if (!$request->has('tous')) {
            $query->where('actif', true);
        }

        // Recherche par nom
        if ($request->has('search')) {
            $query->where('nom', 'LIKE', '%' . $request->search . '%');
        }

        $salons = $query->orderBy('nom', 'asc')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $salons
        ], 200);
    }

    /**
     * 🔍 AFFICHER UN SALON
     * 
     * Route : GET /api/salons/{id}
     * Accessible par : Tout le monde
     */
    public function show(string $id): JsonResponse
    {
        $salon = Salon::with(['coiffeurs.user'])->find($id);

        if (!$salon) {
            return response()->json([
                'success' => false,
                'message' => 'Salon non trouvé.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'salon' => $salon
            ]
        ], 200);
    }

    /**
     * ➕ CRÉER UN SALON (Admin)
     * 
     * Route : POST /api/salons
     * Accessible par : Admin uniquement
     */
    public function store(StoreSalonRequest $request)
    {
        // Préparer les données
      try {
          $data = [
            'nom' => $request->nom,
            'adresse' => $request->adresse,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'description' => $request->description,
            'horaire_ouverture' => $request->horaire_ouverture,
            'horaire_fermeture' => $request->horaire_fermeture,
            'actif' => $request->actif ?? true,
        ];

        // Gérer l'upload de photo
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('salons', 'public');
            $data['photo'] = $photoPath;
        }

        // Créer le salon
        $salon = Salon::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Salon créé avec succès.',
            'data' => [
                'salon' => $salon
            ]
        ], 201);
      } catch (\Throwable $th) {
        //throw $th;
        return $th->getMessage();
      }
    }

    /**
     * ✏️ METTRE À JOUR UN SALON (Admin)
     * 
     * Route : PUT/PATCH /api/salons/{id}
     * Accessible par : Admin uniquement
     */
    public function update(UpdateSalonRequest $request, string $id)
    {
        try {
            $salon = Salon::find($id);

        if (!$salon) {
            return response()->json([
                'success' => false,
                'message' => 'Salon non trouvé.'
            ], 404);
        }

        // Préparer les données à mettre à jour
        $dataToUpdate = [];

        if ($request->filled('nom')) $dataToUpdate['nom'] = $request->nom;
        if ($request->filled('adresse')) $dataToUpdate['adresse'] = $request->adresse;
        if ($request->filled('telephone')) $dataToUpdate['telephone'] = $request->telephone;
        if ($request->filled('email')) $dataToUpdate['email'] = $request->email;
        if ($request->filled('description')) $dataToUpdate['description'] = $request->description;
        if ($request->filled('horaire_ouverture')) $dataToUpdate['horaire_ouverture'] = $request->horaire_ouverture;
        if ($request->filled('horaire_fermeture')) $dataToUpdate['horaire_fermeture'] = $request->horaire_fermeture;
        if ($request->has('actif')) $dataToUpdate['actif'] = $request->actif;

        // Gérer l'upload de nouvelle photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo
            if ($salon->photo && Storage::disk('public')->exists($salon->photo)) {
                Storage::disk('public')->delete($salon->photo);
            }

            $photoPath = $request->file('photo')->store('salons', 'public');
            $dataToUpdate['photo'] = $photoPath;
        }

        // Mettre à jour
        $salon->update($dataToUpdate);
        $salon->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Salon mis à jour avec succès.',
            'data' => [
                'salon' => $salon
            ]
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    /**
     * 🗑️ SUPPRIMER UN SALON (Admin)
     * 
     * Route : DELETE /api/salons/{id}
     * Accessible par : Admin uniquement
     */
    public function destroy(string $id)
    {
        try {
            $salon = Salon::find($id);

        if (!$salon) {
            return response()->json([
                'success' => false,
                'message' => 'Salon non trouvé.'
            ], 404);
        }

        // Supprimer la photo
        if ($salon->photo && Storage::disk('public')->exists($salon->photo)) {
            Storage::disk('public')->delete($salon->photo);
        }

        // Supprimer le salon
        $salon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Salon supprimé avec succès.'
        ], 200);

        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
