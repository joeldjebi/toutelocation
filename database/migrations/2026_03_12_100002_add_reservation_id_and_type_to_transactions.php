<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('reservation_id')->nullable()->after('admin_id')
                ->constrained('reservations')->onDelete('set null');
            $table->string('type')->default('recharge')->after('reservation_id')
                ->comment('recharge = rechargement loueur, paiement_reservation = paiement client');
            $table->decimal('montant_caution', 15, 2)->nullable()->after('amount')
                ->comment('Part caution dans le total (modèle 2)');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['reservation_id']);
            $table->dropColumn(['reservation_id', 'type', 'montant_caution']);
        });
    }
};
