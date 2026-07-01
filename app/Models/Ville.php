<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'pays_id',
    ];

    /**
     * Relation avec le pays de cette ville
     */
    public function pays()
    {
        return $this->belongsTo(Pays::class);
    }

    /**
     * Relation avec les communes de cette ville
     */
    public function communes()
    {
        return $this->hasMany(Commune::class);
    }

    /**
     * Relation avec les objets de cette ville
     */
    public function objets()
    {
        return $this->hasMany(Objet::class);
    }
}
