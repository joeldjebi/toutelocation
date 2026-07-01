<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Créer le super admin
        $this->call(SuperAdminSeeder::class);
        
        // Initialiser les paramètres
        $this->call(SettingsSeeder::class);

        // Modèles économiques (labels + explications)
        $this->call(ModeleEconomiqueSeeder::class);

        // Moyens de paiement (operateurs) pour modèle 2
        $this->call(PaymentOperatorSeeder::class);
    }
}
