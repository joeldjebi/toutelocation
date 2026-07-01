<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminBalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Donner une balance de départ de 50 000 FCFA à tous les admins
        Admin::query()->update(['balance' => 50000.00]);

        $this->command->info('Balance de 50 000 FCFA ajoutée à tous les admins existants.');
    }
}
