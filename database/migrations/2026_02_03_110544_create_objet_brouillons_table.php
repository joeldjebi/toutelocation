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
        Schema::create('objet_brouillons', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->enum('type', ['objet', 'service'])->default('objet');
            $table->text('description')->nullable();
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('restrict');
            $table->foreignId('sous_categorie_id')->constrained('sous_categories')->onDelete('restrict');
            $table->foreignId('type_location_id')->constrained('types_location')->onDelete('restrict');
            $table->decimal('prix_location', 10, 2);
            $table->decimal('prix_caution', 10, 2)->nullable();
            $table->boolean('disponible')->default(true);
            $table->enum('etat', ['neuf', 'bon_etat', 'usage', 'endommage'])->default('bon_etat');
            $table->string('localisation')->nullable();
            $table->foreignId('ville_id')->nullable()->constrained('villes')->onDelete('set null');
            $table->foreignId('commune_id')->nullable()->constrained('communes')->onDelete('set null');
            $table->string('image')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objet_brouillons');
    }
};
