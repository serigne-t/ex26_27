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
    }
}
