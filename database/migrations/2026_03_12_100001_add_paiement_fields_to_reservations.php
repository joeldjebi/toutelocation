<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->boolean('paye')->default(false)->after('statut')
                ->comment('Client a payé (modèle 2)');
            $table->timestamp('date_limite_paiement')->nullable()->after('paye');
            $table->boolean('loueur_confirme_reception')->default(false)->after('commentaire_fin')
                ->comment('Loueur confirme objet reçu intact (caution libérée)');
            $table->string('lien_paiement_jeko')->nullable()->after('loueur_confirme_reception');
            $table->string('reference_paiement_jeko')->nullable()->after('lien_paiement_jeko');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn([
                'paye',
                'date_limite_paiement',
                'loueur_confirme_reception',
                'lien_paiement_jeko',
                'reference_paiement_jeko',
            ]);
        });
    }
};
