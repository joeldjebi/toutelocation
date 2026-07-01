<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->enum('modele_economique', ['commission_prepayee', 'paiement_client'])
                ->default('commission_prepayee')
                ->after('commune_id')
                ->comment('commission_prepayee = modèle 1 (débit balance), paiement_client = modèle 2 (paiement client Jeko)');
            $table->decimal('balance_paiement_client', 15, 2)->default(0)->after('balance')
                ->comment('Balance créditée quand client clôture (modèle 2)');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['modele_economique', 'balance_paiement_client']);
        });
    }
};
