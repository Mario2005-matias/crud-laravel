<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->count(100)->create();

        User::factory()->create([
            'firstName' => 'Mario',
            'lastName'  => 'Matias',
            'imagem'    => 'https://example.com/admin-image.jpg',
            'email'     => 'mario@gmail.com',
            'password'  => bcrypt('securepassword'),
            'email_verified_at' => now(),
        ]);
    }
}
