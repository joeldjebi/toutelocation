<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    /**
     * Obtenir l'URL complète d'une image stockée
     *
     * @param string|null $imagePath Le chemin de l'image dans storage/app/public
     * @param string $default L'image par défaut si aucune image n'est fournie
     * @return string L'URL complète de l'image
     */
    public static function url(?string $imagePath, string $default = ''): string
    {
        if (empty($imagePath)) {
            return $default ?: asset('images/placeholder.jpg');
        }

        // Vérifier si le fichier existe
        if (Storage::disk('public')->exists($imagePath)) {
            return Storage::disk('public')->url($imagePath);
        }

        // Fallback vers asset() si Storage::url() ne fonctionne pas
        return asset('storage/' . $imagePath);
    }

    /**
     * Vérifier si une image existe
     *
     * @param string|null $imagePath Le chemin de l'image
     * @return bool
     */
    public static function exists(?string $imagePath): bool
    {
        if (empty($imagePath)) {
            return false;
        }

        return Storage::disk('public')->exists($imagePath);
    }
}