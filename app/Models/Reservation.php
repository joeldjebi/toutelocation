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
        'admin_id',
        'nom',
        'prenoms',
        'email',
        'telephone',
        'date_debut',
        'date_fin',
        'message',
        'statut',
        'payment_method',
        'paye',
        'date_limite_paiement',
        'loueur_confirme_reception',
        'lien_paiement_jeko',
        'reference_paiement_jeko',
        'cloturee_at',
        'reversement_loueur_at',
        'caution_restituée_at',
        'photo_reception',
        'commentaire_reception',
        'photo_fin',
        'commentaire_fin',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_limite_paiement' => 'datetime',
        'cloturee_at' => 'datetime',
        'reversement_loueur_at' => 'datetime',
        'caution_restituée_at' => 'datetime',
        'paye' => 'boolean',
        'loueur_confirme_reception' => 'boolean',
    ];

    /**
     * Relation avec l'objet réservé
     */
    public function objet()
    {
        return $this->belongsTo(Objet::class);
    }

    /**
     * Relation avec l'utilisateur (client)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'admin quand il réserve en tant que client
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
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

    /**
     * Transactions de paiement (modèle 2)
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Opérations de reversement enregistrées (virement mobile money)
     */
    public function reversementOperations()
    {
        return $this->hasMany(ReversementOperation::class);
    }
}
