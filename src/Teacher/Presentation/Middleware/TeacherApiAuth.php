<?php

namespace Src\Teacher\Presentation\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TeacherApiAuth
{
    /**
     * Vérifie que le token envoyé correspond à un enseignant valide.
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken(); // Récupère le token depuis l'en-tête Authorization

        if (! $token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token manquant'
            ], 401);
        }

        try {
            // Appel au user-service pour vérifier le token
            $response = Http::withToken($token)
                ->get('http://localhost:8000/api/auth/verify-token');

            if (! $response->successful()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Token invalide'
                ], 401);
            }

            $teacherData = $response->json('data');

            if (! isset($teacherData['role']) || $teacherData['role'] !== 'teacher') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Utilisateur non autorisé'
                ], 403);
            }

            // Stocke l'ID et les infos pour le controller
            $request->merge([
                'teacher_id' => $teacherData['id'],
                'teacher' => $teacherData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Impossible de vérifier le token',
                'error' => $e->getMessage()
            ], 500);
        }

        return $next($request);
    }
}