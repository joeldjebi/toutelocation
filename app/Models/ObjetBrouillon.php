<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObjetBrouillon extends Model
{
    use HasFactory;

    protected $table = 'objet_brouillons';

    protected $fillable = [
        'nom',
        'type',
        'description',
        'categorie_id',
        'sous_categorie_id',
        'type_location_id',
        'prix_location',
        'prix_caution',
        'disponible',
        'etat',
        'localisation',
        'ville_id',
        'commune_id',
        'image',
        'admin_id',
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'prix_location' => 'decimal:2',
        'prix_caution' => 'decimal:2',
    ];

    /**
     * Relation avec l'admin qui a créé le brouillon
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Relation avec la catégorie
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Relation avec la sous-catégorie
     */
    public function sousCategorie()
    {
        return $this->belongsTo(SousCategorie::class);
    }

    /**
     * Relation avec le type de location
     */
    public function typeLocation()
    {
        return $this->belongsTo(TypeLocation::class);
    }

    /**
     * Relation avec la ville
     */
    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    /**
     * Relation avec la commune
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }
}
