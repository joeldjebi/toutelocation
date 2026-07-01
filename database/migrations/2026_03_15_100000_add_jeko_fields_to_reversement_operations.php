<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reversement_operations', function (Blueprint $table) {
            $table->string('jeko_transfer_id')->nullable()->after('montant');
            $table->json('jeko_response')->nullable()->after('jeko_transfer_id');
        });
    }

    public function down(): void
    {
        Schema::table('reversement_operations', function (Blueprint $table) {
            $table->dropColumn(['jeko_transfer_id', 'jeko_response']);
        });
    }
};
