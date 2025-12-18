<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Vérifier que l'utilisateur a le rôle requis
     *
     * @param  string  $role  Le rôle requis (admin, coiffeur, client)
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié.'
            ], 401);
        }

        // Vérifier si l'utilisateur a le bon rôle
        if ($request->user()->role !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Rôle requis : ' . $role
            ], 403); // Code 403 = Forbidden
        }

        // Tout est OK, continuer
        return $next($request);
    }
}