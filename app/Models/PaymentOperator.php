<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentOperator extends Model
{
    protected $fillable = [
        'code',
        'libelle',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }
}

