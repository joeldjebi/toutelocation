<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->timestamp('reversement_loueur_at')->nullable()->after('cloturee_at')
                ->comment('Date du reversement (crédit balance_paiement_client) au loueur');
            $table->timestamp('caution_restituée_at')->nullable()->after('reversement_loueur_at')
                ->comment('Date de restitution de la caution au client (ou marquage manuel)');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['reversement_loueur_at', 'caution_restituée_at']);
        });
    }
};
