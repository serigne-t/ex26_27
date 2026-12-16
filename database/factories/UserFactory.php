<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory// este factory crea usuaris amb dades aleatories per a proves i desenvolupament, crea 100 usuaris amb rol visitant
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'dni' => fake()->unique()->regexify('[0-9]{8}[A-Z]'),
            'email' => Str::slug($firstName, '') . '.' . Str::slug($lastName, '') . '.' . fake()->numberBetween(1, 1000) . '@abc.com',// slug permite que no haya espacios ni caracteres especiales en el email
            'phone' => fake()->unique()->regexify('[0-9]{9}'),
            'password' => static::$password ??=Hash::make('12345678'), 
            'remember_token' => Str::random(100),
            'role_id' => Role::where('name', 'visitant')->value('id'),
        ];
    }
}
