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
        Schema::table('admins', function (Blueprint $table) {
            $table->foreignId('ville_id')->nullable()->after('adresse')->constrained('villes')->onDelete('set null');
            $table->foreignId('commune_id')->nullable()->after('ville_id')->constrained('communes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropForeign(['commune_id']);
            $table->dropForeign(['ville_id']);
            $table->dropColumn(['ville_id', 'commune_id']);
        });
    }
};
