<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TypeLocation;

class TypeLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'nom' => 'Objets',
                'description' => 'Location d\'objets physiques (matériel, équipement, etc.)',
            ],
            [
                'nom' => 'Services',
                'description' => 'Location de services (prestations, expertise, etc.)',
            ],
        ];

        foreach ($types as $type) {
            TypeLocation::firstOrCreate(
                ['nom' => $type['nom']],
                $type
            );
        }

        $this->command->info('✅ Types de location créés avec succès');
    }
}
