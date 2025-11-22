<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Condition extends Model
{
    use HasFactory;

    protected $fillable = [
        'objet_id',
        'titre',
        'description',
        'ordre',
        'obligatoire',
    ];

    protected $casts = [
        'obligatoire' => 'boolean',
        'ordre' => 'integer',
    ];

    /**
     * Relation avec l'objet
     */
    public function objet()
    {
        return $this->belongsTo(Objet::class);
    }
}
