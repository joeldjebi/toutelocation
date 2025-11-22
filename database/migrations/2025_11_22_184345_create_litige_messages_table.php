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
        Schema::create('litige_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('litige_id')->constrained('litiges')->onDelete('cascade');
            $table->enum('auteur_type', ['user', 'admin']);
            $table->unsignedBigInteger('auteur_id');
            $table->text('message');
            $table->boolean('lu')->default(false);
            $table->timestamps();
            
            $table->index(['auteur_type', 'auteur_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('litige_messages');
    }
};
