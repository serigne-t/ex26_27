<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Exception;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate( // Esto es para validar los datos de entrada, es decir comprueba que los datos enviados cumplen con las reglas de validación definidas. Si no cumplen, lanza una excepción de validación. Por ejemplo, si el firstname no está presente o es demasiado largo, se lanzará una excepción.
                [   'first_name'            => 'required|string|max:255',
                    'last_name'        => 'required|string|max:255',
                    'email'           => 'required|string|email|max:255|unique:users',
                    'password'        => 'required|string|min:8',
                    'dni'             => 'required|string|max:255|unique:users',
                    'phone'           => 'nullable|string|max:255',
                ], [
                    'first_name.required'       => 'El nom és obligatori.',
                    'last_name.required'        => 'El cognom és obligatori.',
                    'email.required'           => 'L\'email és obligatori.',
                    'email.email'              => 'L\'email no té un format correcte.',
                    'email.unique'             => 'Aquest email ja està registrat.',
                    'dni.required'             => 'El DNI és obligatori.',
                    'dni.unique'               => 'Aquest DNI ja està registrat.',
                    'password.required'        => 'La contrasenya és obligatòria.',
                    'password.min'             => 'La contrasenya ha de tenir almenys 8 caràcters.',
                    'password.confirmed'         => 'La contrasenya no coincideix amb la confirmació.',
                ]
            );

            // Creació de l'usuari
            $user = User::create([
                'first_name'               => $validated['first_name'],
                'last_name'                => $validated['last_name'],
                'email'                    => $validated['email'],
                'dni'                      => $validated['dni'],
                'phone'                    => $validated['phone'] ?? null,
                'password'                 => Hash::make($validated['password']),
                'role_id'                  => Role::where('name', 'visitant')->value('id'),
            ]);
            event(new Registered($user));

            $token = $user->createToken('auth_token')->plainTextToken;  // Crea el token en 'personal_acces_tokens'

            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ]);
        } catch (Exception $e) {

            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 200);
        }
    }
}
