<?php

namespace Database\Seeders;

use App\Models\PaymentOperator;
use Illuminate\Database\Seeder;

class PaymentOperatorSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['code' => 'wave', 'libelle' => 'Wave', 'actif' => true],
            ['code' => 'orange', 'libelle' => 'Orange', 'actif' => true],
            ['code' => 'mtn', 'libelle' => 'MTN', 'actif' => true],
            ['code' => 'moov', 'libelle' => 'Moov', 'actif' => true],
            ['code' => 'djamo', 'libelle' => 'Djamo', 'actif' => true],
        ];

        foreach ($defaults as $row) {
            PaymentOperator::updateOrCreate(
                ['code' => $row['code']],
                ['libelle' => $row['libelle'], 'actif' => $row['actif']]
            );
        }
    }
}

