<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Objet extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'categorie_id',
        'prix_location',
        'prix_caution',
        'disponible',
        'etat',
        'localisation',
        'image',
        'admin_id',
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'prix_location' => 'decimal:2',
        'prix_caution' => 'decimal:2',
    ];

    /**
     * Relation avec l'admin qui a créé l'objet
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Relation avec la catégorie de l'objet
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Relation avec les conditions de location
     */
    public function conditions()
    {
        return $this->hasMany(Condition::class)->orderBy('ordre');
    }

    /**
     * Relation avec les réservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Relation avec les avis
     */
    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    /**
     * Relation avec les avis approuvés uniquement
     */
    public function avisApprouves()
    {
        return $this->hasMany(Avis::class)->where('approuve', true);
    }

    /**
     * Calculer la note moyenne
     */
    public function getNoteMoyenneAttribute()
    {
        $avisApprouves = $this->avisApprouves;
        if ($avisApprouves->count() === 0) {
            return 0;
        }
        return round($avisApprouves->avg('note'), 1);
    }
}
