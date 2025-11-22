<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Categorie;
use App\Models\Objet;
use Illuminate\Support\Facades\Hash;

class AdminDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si l'admin avec l'id 1 existe, sinon le créer
        $admin = Admin::find(1);
        
        if (!$admin) {
            $admin = Admin::create([
                'nom' => 'Dupont',
                'prenoms' => 'Jean',
                'email' => 'admin@example.com',
                'mobile' => '+33 6 12 34 56 78',
                'nom_structure' => 'Location Express',
                'adresse' => '123 Rue de la Location, 75001 Paris',
                'password' => Hash::make('password'),
            ]);
        }

        // Créer des catégories globales (si elles n'existent pas déjà)
        $categories = [
            [
                'nom' => 'Électronique',
                'description' => 'Appareils électroniques et multimédias',
            ],
            [
                'nom' => 'Mobilier',
                'description' => 'Meubles et accessoires de décoration',
            ],
            [
                'nom' => 'Outillage',
                'description' => 'Outils et équipements de bricolage',
            ],
            [
                'nom' => 'Véhicules',
                'description' => 'Véhicules et moyens de transport',
            ],
            [
                'nom' => 'Équipement sportif',
                'description' => 'Matériel et équipements de sport',
            ],
        ];

        $createdCategories = [];
        foreach ($categories as $categorieData) {
            $categorie = Categorie::firstOrCreate(
                ['nom' => $categorieData['nom']],
                $categorieData
            );
            $createdCategories[] = $categorie;
        }

        // Créer des objets
        $objets = [
            // Électronique
            [
                'nom' => 'Télévision LED 55 pouces',
                'description' => 'Télévision LED Samsung 55 pouces, 4K Ultra HD, Smart TV',
                'categorie_id' => $createdCategories[0]->id,
                'prix_location' => 25.00,
                'prix_caution' => 500.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Ordinateur portable MacBook Pro',
                'description' => 'MacBook Pro 13 pouces, 8 Go RAM, 256 Go SSD',
                'categorie_id' => $createdCategories[0]->id,
                'prix_location' => 45.00,
                'prix_caution' => 1200.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Enceinte Bluetooth JBL',
                'description' => 'Enceinte portable JBL Charge 5, étanche, autonomie 20h',
                'categorie_id' => $createdCategories[0]->id,
                'prix_location' => 8.00,
                'prix_caution' => 150.00,
                'disponible' => true,
                'etat' => 'neuf',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            // Mobilier
            [
                'nom' => 'Table à manger extensible',
                'description' => 'Table à manger en bois massif, 6-10 personnes, extensible',
                'categorie_id' => $createdCategories[1]->id,
                'prix_location' => 30.00,
                'prix_caution' => 800.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Canapé 3 places',
                'description' => 'Canapé convertible 3 places, tissu gris, très confortable',
                'categorie_id' => $createdCategories[1]->id,
                'prix_location' => 35.00,
                'prix_caution' => 600.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Chaise de bureau ergonomique',
                'description' => 'Chaise de bureau ergonomique avec accoudoirs réglables',
                'categorie_id' => $createdCategories[1]->id,
                'prix_location' => 12.00,
                'prix_caution' => 200.00,
                'disponible' => false,
                'etat' => 'usage',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            // Outillage
            [
                'nom' => 'Perceuse visseuse sans fil',
                'description' => 'Perceuse visseuse Bosch Professional 18V, batterie incluse',
                'categorie_id' => $createdCategories[2]->id,
                'prix_location' => 15.00,
                'prix_caution' => 250.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Scie circulaire',
                'description' => 'Scie circulaire électrique 1900W, lame 190mm',
                'categorie_id' => $createdCategories[2]->id,
                'prix_location' => 20.00,
                'prix_caution' => 300.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Échelle télescopique 3,5m',
                'description' => 'Échelle télescopique aluminium, hauteur max 3,5m',
                'categorie_id' => $createdCategories[2]->id,
                'prix_location' => 10.00,
                'prix_caution' => 150.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            // Véhicules
            [
                'nom' => 'Vélo électrique',
                'description' => 'Vélo électrique pliable, autonomie 50km, batterie amovible',
                'categorie_id' => $createdCategories[3]->id,
                'prix_location' => 40.00,
                'prix_caution' => 800.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Trottinette électrique',
                'description' => 'Trottinette électrique Xiaomi, autonomie 30km, vitesse max 25km/h',
                'categorie_id' => $createdCategories[3]->id,
                'prix_location' => 18.00,
                'prix_caution' => 400.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            // Équipement sportif
            [
                'nom' => 'Tapis de course',
                'description' => 'Tapis de course pliable, vitesse max 12km/h, inclinaison réglable',
                'categorie_id' => $createdCategories[4]->id,
                'prix_location' => 50.00,
                'prix_caution' => 1000.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Vélo de route',
                'description' => 'Vélo de route professionnel, cadre carbone, Shimano 105',
                'categorie_id' => $createdCategories[4]->id,
                'prix_location' => 35.00,
                'prix_caution' => 1200.00,
                'disponible' => true,
                'etat' => 'bon_etat',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Raquettes de tennis',
                'description' => 'Set de 2 raquettes de tennis professionnelles avec cordage',
                'categorie_id' => $createdCategories[4]->id,
                'prix_location' => 12.00,
                'prix_caution' => 200.00,
                'disponible' => true,
                'etat' => 'neuf',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
            [
                'nom' => 'Tente de camping 4 personnes',
                'description' => 'Tente de camping familiale 4 personnes, étanche, facile à monter',
                'categorie_id' => $createdCategories[4]->id,
                'prix_location' => 25.00,
                'prix_caution' => 300.00,
                'disponible' => false,
                'etat' => 'usage',
                'localisation' => 'Paris 15ème',
                'admin_id' => $admin->id,
            ],
        ];

        foreach ($objets as $objetData) {
            Objet::firstOrCreate(
                [
                    'nom' => $objetData['nom'],
                    'admin_id' => $admin->id
                ],
                $objetData
            );
        }

        $this->command->info('✅ Catégories et objets créés avec succès pour l\'admin ID ' . $admin->id);
        $this->command->info('📦 ' . count($createdCategories) . ' catégories créées');
        $this->command->info('📦 ' . count($objets) . ' objets créés');
    }
}
