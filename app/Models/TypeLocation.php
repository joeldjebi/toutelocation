<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeLocation extends Model
{
    use HasFactory;

    protected $table = 'types_location';

    protected $fillable = [
        'nom',
        'description',
    ];

    /**
     * Relation avec les objets de ce type
     */
    public function objets()
    {
        return $this->hasMany(Objet::class);
    }
}
