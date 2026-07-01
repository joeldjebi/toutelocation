<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousCategorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'categorie_id',
    ];

    /**
     * Relation avec la catégorie parente
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Relation avec les objets de cette sous-catégorie
     */
    public function objets()
    {
        return $this->hasMany(Objet::class);
    }
}
