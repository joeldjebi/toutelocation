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
        Schema::table('objet_brouillons', function (Blueprint $table) {
            $table->dropForeign(['sous_categorie_id']);
        });
        Schema::table('objet_brouillons', function (Blueprint $table) {
            $table->foreignId('sous_categorie_id')->nullable()->change();
            $table->foreign('sous_categorie_id')->references('id')->on('sous_categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objet_brouillons', function (Blueprint $table) {
            $table->dropForeign(['sous_categorie_id']);
        });
        Schema::table('objet_brouillons', function (Blueprint $table) {
            $table->foreignId('sous_categorie_id')->nullable(false)->change();
            $table->foreign('sous_categorie_id')->references('id')->on('sous_categories')->onDelete('restrict');
        });
    }
};
