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
        Schema::table('objets', function (Blueprint $table) {
            // Supprimer l'ancienne colonne categorie (string)
            $table->dropColumn('categorie');
        });

        Schema::table('objets', function (Blueprint $table) {
            // Ajouter la nouvelle colonne categorie_id (foreign key)
            $table->foreignId('categorie_id')->nullable()->after('description')->constrained('categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objets', function (Blueprint $table) {
            $table->dropForeign(['categorie_id']);
            $table->dropColumn('categorie_id');
        });

        Schema::table('objets', function (Blueprint $table) {
            $table->string('categorie')->after('description');
        });
    }
};
