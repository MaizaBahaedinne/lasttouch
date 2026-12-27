<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Cree le premier administrateur, avec un mot de passe aleatoire affiche une seule fois.
     */
    public function run(): void
    {
        if (User::where('role', UserRole::Admin)->exists()) {
            return;
        }

        $this->call(ProjectSeeder::class);

        $password = Str::password(16, symbols: false);

        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@lasttouch.ae',
            'password' => $password,
            'role' => UserRole::Admin,
            'locale' => 'fr',
        ]);

        $this->command?->info("Admin: {$admin->email} / {$password}");
    }
}
