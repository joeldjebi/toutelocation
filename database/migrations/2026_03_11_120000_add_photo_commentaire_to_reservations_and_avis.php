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
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('photo_reception')->nullable()->after('statut');
            $table->text('commentaire_reception')->nullable()->after('photo_reception');
            $table->string('photo_fin')->nullable()->after('commentaire_reception');
            $table->text('commentaire_fin')->nullable()->after('photo_fin');
        });

        Schema::table('avis', function (Blueprint $table) {
            $table->string('image')->nullable()->after('commentaire');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['photo_reception', 'commentaire_reception', 'photo_fin', 'commentaire_fin']);
        });
        Schema::table('avis', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
