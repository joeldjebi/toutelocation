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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->string('reference')->unique(); // Référence unique de la transaction
            $table->string('jeko_payment_id')->nullable(); // ID de la demande de paiement Jeko
            $table->decimal('amount', 15, 2); // Montant en FCFA
            $table->string('currency', 3)->default('XOF');
            $table->string('payment_method')->nullable(); // wave, orange, mtn, moov
            $table->string('status')->default('pending'); // pending, completed, failed, cancelled
            $table->string('numero_mobile')->nullable();
            $table->text('error_reason')->nullable();
            $table->json('jeko_response')->nullable(); // Réponse complète de Jeko
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('admin_id');
            $table->index('reference');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
