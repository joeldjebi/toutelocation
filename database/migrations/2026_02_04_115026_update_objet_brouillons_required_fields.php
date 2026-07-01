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
        // Vérifier si la table existe
        if (Schema::hasTable('objet_brouillons')) {
            // Supprimer les anciennes clés étrangères si elles existent
            Schema::table('objet_brouillons', function (Blueprint $table) {
                // Supprimer les anciennes contraintes
                if (Schema::hasColumn('objet_brouillons', 'categorie_id')) {
                    $table->dropForeign(['categorie_id']);
                }
                if (Schema::hasColumn('objet_brouillons', 'sous_categorie_id')) {
                    $table->dropForeign(['sous_categorie_id']);
                }
                if (Schema::hasColumn('objet_brouillons', 'type_location_id')) {
                    $table->dropForeign(['type_location_id']);
                }
            });

            // Mettre à jour les valeurs NULL pour les rendre obligatoires
            \DB::table('objet_brouillons')
                ->whereNull('categorie_id')
                ->orWhereNull('sous_categorie_id')
                ->orWhereNull('type_location_id')
                ->delete();

            // Modifier les colonnes pour les rendre obligatoires
            Schema::table('objet_brouillons', function (Blueprint $table) {
                $table->foreignId('categorie_id')->nullable(false)->change();
                $table->foreignId('sous_categorie_id')->nullable(false)->change();
                $table->foreignId('type_location_id')->nullable(false)->change();
            });

            // Recréer les clés étrangères avec restrict
            Schema::table('objet_brouillons', function (Blueprint $table) {
                $table->foreign('categorie_id')->references('id')->on('categories')->onDelete('restrict');
                $table->foreign('sous_categorie_id')->references('id')->on('sous_categories')->onDelete('restrict');
                $table->foreign('type_location_id')->references('id')->on('types_location')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('objet_brouillons')) {
            Schema::table('objet_brouillons', function (Blueprint $table) {
                // Supprimer les contraintes
                $table->dropForeign(['categorie_id']);
                $table->dropForeign(['sous_categorie_id']);
                $table->dropForeign(['type_location_id']);
            });

            // Remettre les colonnes en nullable
            Schema::table('objet_brouillons', function (Blueprint $table) {
                $table->foreignId('categorie_id')->nullable()->change();
                $table->foreignId('sous_categorie_id')->nullable()->change();
                $table->foreignId('type_location_id')->nullable()->change();
            });

            // Recréer les clés étrangères avec set null
            Schema::table('objet_brouillons', function (Blueprint $table) {
                $table->foreign('categorie_id')->references('id')->on('categories')->onDelete('set null');
                $table->foreign('sous_categorie_id')->references('id')->on('sous_categories')->onDelete('set null');
                $table->foreign('type_location_id')->references('id')->on('types_location')->onDelete('set null');
            });
        }
    }
};
