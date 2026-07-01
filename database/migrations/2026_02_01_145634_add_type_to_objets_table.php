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
            $table->enum('type', ['objet', 'service'])->default('objet')->after('nom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objets', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
