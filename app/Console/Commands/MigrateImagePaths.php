<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Objet;
use App\Models\Litige;

class MigrateImagePaths extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:migrate-paths';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migre les chemins d\'images de storage vers public/images';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Migration des chemins d\'images...');

        // Migrer les images des objets
        $objets = Objet::whereNotNull('image')->get();
        $objetsUpdated = 0;

        foreach ($objets as $objet) {
            $oldPath = $objet->image;
            
            // Si le chemin commence par "objets/" (ancien format storage)
            if (strpos($oldPath, 'objets/') === 0) {
                $newPath = 'images/' . $oldPath;
                $objet->image = $newPath;
                $objet->save();
                $objetsUpdated++;
                $this->line("  ✓ Objet #{$objet->id}: {$oldPath} → {$newPath}");
            }
            // Si le chemin commence par "images/objets/", il est déjà correct
            elseif (strpos($oldPath, 'images/objets/') === 0) {
                // Déjà migré, rien à faire
            }
            // Si le chemin commence par "storage/" ou autre, le garder tel quel pour compatibilité
        }

        // Migrer les images des litiges
        $litiges = Litige::whereNotNull('photos')->get();
        $litigesUpdated = 0;

        foreach ($litiges as $litige) {
            // Le champ photos peut être un JSON string ou déjà un array
            $photos = is_string($litige->photos) ? json_decode($litige->photos, true) : $litige->photos;
            $photos = $photos ?? [];
            
            if (empty($photos)) {
                continue;
            }
            
            $updated = false;
            $newPhotos = [];

            foreach ($photos as $photo) {
                // Si le chemin commence par "litiges/" (ancien format storage)
                if (strpos($photo, 'litiges/') === 0) {
                    $newPath = 'images/' . $photo;
                    $newPhotos[] = $newPath;
                    $updated = true;
                }
                // Si le chemin commence par "images/litiges/", il est déjà correct
                elseif (strpos($photo, 'images/litiges/') === 0) {
                    $newPhotos[] = $photo;
                }
                // Sinon, garder tel quel
                else {
                    $newPhotos[] = $photo;
                }
            }

            if ($updated) {
                $litige->photos = is_array($litige->photos) ? $newPhotos : json_encode($newPhotos);
                $litige->save();
                $litigesUpdated++;
                $this->line("  ✓ Litige #{$litige->id}: photos migrées");
            }
        }

        $this->info("✅ Migration terminée !");
        $this->info("   - Objets mis à jour: {$objetsUpdated}");
        $this->info("   - Litiges mis à jour: {$litigesUpdated}");

        return 0;
    }
}
