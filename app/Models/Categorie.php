<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'image',
    ];

    /**
     * Relation avec les objets de cette catégorie
     */
    public function objets()
    {
        return $this->hasMany(Objet::class);
    }

    /**
     * Relation avec les sous-catégories
     */
    public function sousCategories()
    {
        return $this->hasMany(SousCategorie::class);
    }
}
