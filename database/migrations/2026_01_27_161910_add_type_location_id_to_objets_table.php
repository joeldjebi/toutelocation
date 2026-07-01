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
            $table->foreignId('type_location_id')->nullable()->after('categorie_id')->constrained('types_location')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objets', function (Blueprint $table) {
            $table->dropForeign(['type_location_id']);
            $table->dropColumn('type_location_id');
        });
    }
};
