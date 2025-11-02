<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RolePermissionSeeder::class, // Crée d'abord les rôles et permissions
            Adminseeder::class,           // Puis crée les utilisateurs et assigne les rôles
        ]);
    }
}
