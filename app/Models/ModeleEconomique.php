<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeleEconomique extends Model
{
    protected $table = 'modele_economiques';

    protected $fillable = [
        'code',
        'nom',
        'description',
        'actif',
        'ui_class',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];
}

