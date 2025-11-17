<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Seeder;

class WorkshopSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin (si absent)
        $admin = User::firstOrCreate(
            ['email' => 'admin@fresqueurs-ci.org'],
            [
                'name' => 'Admin GFI',
                'password' => bcrypt('password'), // À changer en prod
                'role' => 'admin',
            ]
        );

        // Créer un atelier UFHB
        Workshop::factory()->ufhb()->create();
    }
}