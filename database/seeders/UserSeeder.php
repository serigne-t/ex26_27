<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Usuari d'inici - crea un usuari amb rol d'administrador
        $user = new User();
        $user->first_name = "admin";
        $user->last_name = "admin";
        $user->email = "admin@Footballib.com";
        $user->password = Hash::make('12345678');
        $user->role_id = Role::where('name', 'admin')->value('id'); //busca el rol amb nom 'admin' i obté el seu id
        $user->dni = fake()->unique()->regexify('[0-9]{8}[A-Z]');
        $user->phone = fake()->unique()->regexify('971123456');
        $user->save();

        //Crea usuaris a partir del fitxer JSON
        $jsonData = file_get_contents(env('APP_TEMP') . 'ex2627.json');
        $users = json_decode($jsonData, true);

        foreach ($users['usuaris']['usuari'] as $userData) {
            $roleId = Role::where('name', 'visitant')->value('id'); // Assigna el rol de visitant a tots els usuaris del JSON

            $user = new User();
            $user->first_name = $userData['first_name'];
            $user->last_name = $userData['last_name'];
            $user->dni = $userData['dni'];
            $user->email = $userData['email'];
            $user->phone = $userData['phone'];
            $user->password = Hash::make($userData['password']);
            $user->role_id = $roleId;
            $user->save();
            
        }
    }
}


/*
"usuaris": {
        "usuari": [
            {
                "first_name": "Juan",
                "last_name": "Garcia",
                "dni": "11111111A",
                "email": "juan.garcia@gmail.com",
                "phone": "600111111",
                "password": "password",
                "incidents": [
                    {
                        "title": "El ordenador no arranca",
                        "description": "Al pulsar el boton de encendido, el ordenador no inicia el sistema operativo.",
                        "priority": "high",
                        "category": "Hardware"
                    },
                    {
                        "title": "Problemas con Microsoft Word",
                        "description": "La aplicacion se cierra inesperadamente al abrir documentos.",
                        "priority": "medium",
                        "category": "Software"
                    },
                    {
                        "title": "No tengo conexion a Internet",
                        "description": "El ordenador no consigue conectarse a la red del centro.",
                        "priority": "high",
                        "category": "Network"
                    },
                    {
                        "title": "El raton no responde",
                        "description": "El raton deja de funcionar despues de unos minutos de uso.",
                        "priority": "low",
                        "category": "Hardware"
                    }
                ]
            },
*/