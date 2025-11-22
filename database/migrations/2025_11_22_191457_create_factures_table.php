<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade');
            $table->string('numero_facture')->unique();
            $table->date('date_facture');
            $table->decimal('montant_location', 10, 2);
            $table->decimal('montant_caution', 10, 2)->default(0);
            $table->decimal('tva', 5, 2)->default(0); // Taux de TVA en pourcentage
            $table->decimal('montant_tva', 10, 2)->default(0);
            $table->decimal('montant_total', 10, 2);
            $table->enum('statut', ['en_attente', 'payee', 'annulee', 'rembourse'])->default('en_attente');
            $table->date('date_paiement')->nullable();
            $table->text('notes')->nullable();
            $table->string('mode_paiement')->nullable(); // especes, virement, cheque, carte
            $table->timestamps();

            $table->index('numero_facture');
            $table->index('date_facture');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
