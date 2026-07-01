<?php

namespace Database\Seeders;

use App\Models\SuperAdmin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SuperAdminSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si la table existe, sinon la créer
        if (!DB::getSchemaBuilder()->hasTable('super_admins')) {
            $message = '⚠️  La table super_admins n\'existe pas. Création en cours...';
            if ($this->command) {
                $this->command->warn($message);
            } else {
                echo $message . "\n";
            }
            
            $driver = DB::connection()->getDriverName();
            
            if ($driver === 'sqlite') {
                DB::statement('CREATE TABLE IF NOT EXISTS super_admins (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    nom VARCHAR(255) NOT NULL,
                    prenoms VARCHAR(255) NOT NULL,
                    email VARCHAR(255) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    remember_token VARCHAR(100) NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL
                )');
            } else {
                DB::statement('CREATE TABLE IF NOT EXISTS super_admins (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    nom VARCHAR(255) NOT NULL,
                    prenoms VARCHAR(255) NOT NULL,
                    email VARCHAR(255) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    remember_token VARCHAR(100) NULL,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL
                )');
            }
            
            $message = '✅ Table super_admins créée !';
            if ($this->command) {
                $this->command->info($message);
            } else {
                echo $message . "\n";
            }
        }

        // Vérifier si le super admin existe déjà
        $existingSuperAdmin = SuperAdmin::where('email', 'jo.djebi@gmail.com')->first();

        if ($existingSuperAdmin) {
            $message = '⚠️  Un super admin avec cet email existe déjà. Mise à jour du mot de passe...';
            if ($this->command) {
                $this->command->warn($message);
            } else {
                echo $message . "\n";
            }
            
            $existingSuperAdmin->password = Hash::make('12345678');
            // Mettre à jour le rôle si la colonne existe
            if (Schema::hasColumn('super_admins', 'role')) {
                $existingSuperAdmin->role = 'super_admin';
            }
            // Marquer comme propriétaire si la colonne existe et qu'il n'y a pas encore de propriétaire
            if (Schema::hasColumn('super_admins', 'is_proprietaire')) {
                $hasProprietaire = SuperAdmin::where('is_proprietaire', true)->exists();
                if (!$hasProprietaire) {
                    $existingSuperAdmin->is_proprietaire = true;
                }
            }
            $existingSuperAdmin->save();
            
            $message = '✅ Mot de passe du super admin mis à jour !';
            if ($this->command) {
                $this->command->info($message);
            } else {
                echo $message . "\n";
            }
        } else {
            // Créer le super admin
                   $superAdminData = [
                       'nom' => 'Djebi',
                       'prenoms' => 'Jo',
                       'email' => 'jo.djebi@gmail.com',
                       'password' => Hash::make('12345678'),
                       'role' => 'super_admin',
                   ];
                   
                   // Marquer comme propriétaire si la colonne existe
                   if (Schema::hasColumn('super_admins', 'is_proprietaire')) {
                       $superAdminData['is_proprietaire'] = true;
                   }
                   
                   $superAdmin = SuperAdmin::create($superAdminData);

            $message = '✅ Super admin créé avec succès !';
            if ($this->command) {
                $this->command->info($message);
                $this->command->info('   Email: jo.djebi@gmail.com');
                $this->command->info('   Mot de passe: 12345678');
            } else {
                echo $message . "\n";
                echo "   Email: jo.djebi@gmail.com\n";
                echo "   Mot de passe: 12345678\n";
            }
        }

        $messages = [
            '',
            '🔐 Identifiants de connexion:',
            '   URL: /super-admin/login',
            '   Email: jo.djebi@gmail.com',
            '   Mot de passe: 12345678',
        ];

        foreach ($messages as $msg) {
            if ($this->command) {
                $this->command->info($msg);
            } else {
                echo $msg . "\n";
            }
        }
    }
}
