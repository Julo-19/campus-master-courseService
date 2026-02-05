<?php

namespace Src\Teacher\Presentation\Controllers\Auth;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TeacherAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Appel au user-service
        $response = Http::post('http://127.0.0.1:8000/api/auth/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if (! $response->successful()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Identifiants invalides'
            ], 401);
        }

        $token = $response->json('token');  
        $user  = $response->json('user');      

        return response()->json([
            'status' => 'success',
            'message' => 'Connexion réussie',
            'data' => [
                'token' => $token,
                'teacher' => $user,
            ]
        ]);
    }
}