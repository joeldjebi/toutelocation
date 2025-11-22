<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'groupe_reservation_id',
        'objet_id',
        'user_id',
        'nom',
        'prenoms',
        'email',
        'telephone',
        'date_debut',
        'date_fin',
        'message',
        'statut',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    /**
     * Relation avec l'objet réservé
     */
    public function objet()
    {
        return $this->belongsTo(Objet::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les litiges
     */
    public function litiges()
    {
        return $this->hasMany(Litige::class);
    }

    /**
     * Relation avec les avis
     */
    public function avis()
    {
        return $this->hasOne(Avis::class);
    }

    /**
     * Relation avec les factures
     */
    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    /**
     * Relation avec la dernière facture
     */
    public function facture()
    {
        return $this->hasOne(Facture::class)->latestOfMany();
    }
}
