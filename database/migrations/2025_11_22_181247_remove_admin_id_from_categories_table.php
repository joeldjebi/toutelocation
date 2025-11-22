<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fusionner les catégories en double avant de supprimer admin_id
        $duplicateCategories = DB::table('categories')
            ->select('nom', DB::raw('MIN(id) as first_id'), DB::raw('COUNT(*) as count'))
            ->groupBy('nom')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateCategories as $duplicate) {
            $firstId = $duplicate->first_id;
            
            // Récupérer tous les IDs des catégories en double (sauf la première)
            $duplicateIds = DB::table('categories')
                ->where('nom', $duplicate->nom)
                ->where('id', '!=', $firstId)
                ->pluck('id');

            foreach ($duplicateIds as $duplicateId) {
                // Déplacer les objets vers la première catégorie
                DB::table('objets')
                    ->where('categorie_id', $duplicateId)
                    ->update(['categorie_id' => $firstId]);
                
                // Supprimer la catégorie en double
                DB::table('categories')->where('id', $duplicateId)->delete();
            }
        }

        // Supprimer la contrainte de clé étrangère et la colonne admin_id
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('admin_id')->nullable()->after('description');
        });
        
        // Assigner les catégories au premier admin disponible
        $firstAdmin = DB::table('admins')->first();
        if ($firstAdmin) {
            DB::table('categories')
                ->whereNull('admin_id')
                ->update(['admin_id' => $firstAdmin->id]);
        }
        
        Schema::table('categories', function (Blueprint $table) {
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
            $table->foreignId('admin_id')->nullable(false)->change();
        });
    }
};
