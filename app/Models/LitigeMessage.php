<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LitigeMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'litige_id',
        'auteur_type',
        'auteur_id',
        'message',
        'lu',
    ];

    protected $casts = [
        'lu' => 'boolean',
    ];

    /**
     * Relation avec le litige
     */
    public function litige()
    {
        return $this->belongsTo(Litige::class);
    }

    /**
     * Relation polymorphique avec l'auteur (user ou admin)
     */
    public function auteur()
    {
        return $this->morphTo('auteur', 'auteur_type', 'auteur_id');
    }

    /**
     * Marquer le message comme lu
     */
    public function marquerCommeLu()
    {
        $this->update(['lu' => true]);
    }
}
