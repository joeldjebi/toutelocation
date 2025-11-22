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
        Schema::create('avis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('objet_id')->constrained('objets')->onDelete('cascade');
            $table->tinyInteger('note')->unsigned(); // 1 à 5 étoiles
            $table->text('commentaire')->nullable();
            $table->boolean('approuve')->default(false); // Pour modération
            $table->timestamps();

            // Un utilisateur ne peut donner qu'un seul avis par réservation
            $table->unique(['reservation_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
