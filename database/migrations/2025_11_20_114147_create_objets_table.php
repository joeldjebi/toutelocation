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
        Schema::create('objets', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('categorie');
            $table->decimal('prix_location', 10, 2);
            $table->decimal('prix_caution', 10, 2)->nullable();
            $table->boolean('disponible')->default(true);
            $table->enum('etat', ['neuf', 'bon_etat', 'usage', 'endommage'])->default('bon_etat');
            $table->string('localisation')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objets');
    }
};
