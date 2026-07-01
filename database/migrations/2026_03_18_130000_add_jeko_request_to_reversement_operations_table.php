<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reversement_operations', function (Blueprint $table) {
            $table->json('jeko_request')->nullable()->after('jeko_transfer_id');
        });
    }

    public function down(): void
    {
        Schema::table('reversement_operations', function (Blueprint $table) {
            $table->dropColumn('jeko_request');
        });
    }
};

