<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'user_id',
        'objet_id',
        'note',
        'commentaire',
        'image',
        'approuve',
    ];

    protected $casts = [
        'note' => 'integer',
        'approuve' => 'boolean',
    ];

    /**
     * Relation avec la réservation
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'objet
     */
    public function objet()
    {
        return $this->belongsTo(Objet::class);
    }

    /**
     * Scope pour les avis approuvés
     */
    public function scopeApprouves($query)
    {
        return $query->where('approuve', true);
    }

    /**
     * Scope pour les avis récents
     */
    public function scopeRecents($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
