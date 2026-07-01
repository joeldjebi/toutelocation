<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Initialiser les paramètres avec les valeurs par défaut depuis la config
        Setting::set(
            'min_balance_for_listing',
            config('services.balance.min_balance_for_listing', 5000),
            'float',
            'Balance minimum requise pour publier un objet (en FCFA)'
        );

        Setting::set(
            'reservation_deduction_percent',
            config('services.balance.reservation_deduction_percent', 5),
            'float',
            'Pourcentage du prix de location déduit de la balance lors de la confirmation d\'une réservation (modèle 1)'
        );

        Setting::set('delai_paiement_jours', 7, 'integer', 'Délai de paiement en jours pour le client (modèle 2)');
        Setting::set('commission_model2_type', 'percent', 'string', 'Type commission modèle 2: percent ou montant');
        Setting::set('commission_model2_valeur', 5, 'float', 'Valeur commission modèle 2 (% ou montant FCFA)');

        echo "✅ Paramètres initialisés avec succès !\n";
    }
}
