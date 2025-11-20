<?php

namespace Database\Factories;

use App\Models\User;                    // Corrigido: App com A maiúsculo
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'firstName' => fake()->firstName(),
            'lastName'  => fake()->lastName(),
            'imagem'    => fake()->imageUrl(640, 480, 'people', true),
            'email'     => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'  => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}
