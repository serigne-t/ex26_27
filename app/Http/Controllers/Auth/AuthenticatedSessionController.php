<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Exception;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        try {
            // Validació amb missatges personalitzats
            $validated = $request->validate([
                    'email'     => 'required|string|email',
                    'password' => 'required|string',
                ],[ 
                    'email.required' => 'El correu és obligatori',
                    'email.email'    => 'El correu no té un format vàlid',
                    'password.required' => 'La contrasenya és obligatòria',
                ]
            );

            // Intent d'inici de sessió
            if (!Auth::attempt($request->only('email', 'password'))) {// Busca el usuario con el email y compara la contraseña proporcionada con la almacenada en la base de datos. Si no coincide, devuelve false y entra en el bloque if.
                return response()->json([
                    'message' => 'Credencials d\'accés invàlides'
                ], 401);
            }

            // Usuari autenticat
            $user = Auth::guard('sanctum')->user();// Recupera el usuario que acaba de iniciar correctamente.

            // Crear token d'accés
            $token = $user->createToken('auth_token')->plainTextToken;

            // Resposta JSON
            return response()->json([
                'access_token' => $token,
                'token_type'   => 'Bearer',
                'user'         => $user,
                'status'       => 'Login OK successful',
            ], 200);
            } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 200);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $token = Auth::guard('sanctum')->user()->currentAccessToken();
            $token->delete();

            return response()->json(['message' => 'Logout OK successful']);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 200);
        }
    }
}
