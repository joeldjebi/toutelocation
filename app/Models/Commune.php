<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'ville_id',
    ];

    /**
     * Relation avec la ville de cette commune
     */
    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    /**
     * Relation avec les objets de cette commune
     */
    public function objets()
    {
        return $this->hasMany(Objet::class);
    }
}
