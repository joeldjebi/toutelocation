<?php

namespace Database\Seeders;

use App\Models\ModeleEconomique;
use Illuminate\Database\Seeder;

class ModeleEconomiqueSeeder extends Seeder
{
    public function run(): void
    {
        ModeleEconomique::updateOrCreate(
            ['code' => 'commission_prepayee'],
            [
                'nom' => 'Commission prépayée',
                'description' => "Vous rechargez votre balance. Une commission est déduite à chaque réservation confirmée.\n\nRecommandé si vous souhaitez gérer vos commissions à l’avance.",
                'ui_class' => 'alert-info',
                'actif' => true,
            ]
        );

        ModeleEconomique::updateOrCreate(
            ['code' => 'paiement_client'],
            [
                'nom' => 'Paiement client',
                'description' => "Pas besoin de recharge pour publier. Le client paie via Jeko avant la location, puis vous êtes crédité sur votre balance paiement client après clôture (moins commission).",
                'ui_class' => 'alert-success',
                'actif' => true,
            ]
        );
    }
}

