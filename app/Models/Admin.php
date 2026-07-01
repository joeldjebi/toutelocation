<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nom',
        'prenoms',
        'email',
        'mobile',
        'nom_structure',
        'adresse',
        'ville_id',
        'commune_id',
        'password',
        'balance',
        'balance_paiement_client',
        'modele_economique',
        'is_super_admin',
        'actif',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'balance' => 'decimal:2',
            'balance_paiement_client' => 'decimal:2',
            'is_super_admin' => 'boolean',
            'actif' => 'boolean',
        ];
    }

    /**
     * Relation avec l'utilisateur client lié (si le compte propriétaire a été créé depuis un compte client)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les objets créés par l'admin
     */
    public function objets()
    {
        return $this->hasMany(Objet::class);
    }

    /**
     * Relation avec les catégories créées par l'admin
     */
    public function categories()
    {
        return $this->hasMany(Categorie::class);
    }

    /**
     * Relation avec les litiges concernant les objets de l'admin
     */
    public function litiges()
    {
        return $this->hasMany(Litige::class);
    }

    /**
     * Relation avec les transactions de rechargement
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Relation avec les réservations via les objets
     */
    public function reservations()
    {
        return $this->hasManyThrough(Reservation::class, Objet::class);
    }

    /**
     * Ville de l'admin (loueur)
     */
    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    /**
     * Commune de l'admin (loueur)
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    /**
     * Scope : admins dont les objets peuvent être affichés sur le site.
     * Modèle 2 (paiement_client) : affichage sans condition de balance.
     * Modèle 1 (commission_prepayee) : affichage uniquement si balance >= minBalance.
     */
    public function scopeCanListObjects($query, float $minBalance)
    {
        return $query->where(function ($q) use ($minBalance) {
            $q->where('modele_economique', 'paiement_client')
                ->orWhere('balance', '>=', $minBalance);
        });
    }
}
