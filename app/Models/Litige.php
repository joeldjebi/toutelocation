<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Litige extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'user_id',
        'admin_id',
        'sujet',
        'description',
        'photos',
        'statut',
        'priorite',
        'date_ouverture',
        'date_resolution',
        'resolu_par_admin_id',
        'resolu_par_user_id',
    ];

    protected $casts = [
        'date_ouverture' => 'datetime',
        'date_resolution' => 'datetime',
        'photos' => 'array',
    ];

    /**
     * Relation avec la réservation
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Relation avec l'utilisateur (créateur du litige)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'admin (propriétaire de l'objet)
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Relation avec les messages du litige
     */
    public function messages()
    {
        return $this->hasMany(LitigeMessage::class)->orderBy('created_at');
    }

    /**
     * Relation avec l'admin qui a résolu le litige
     */
    public function resoluParAdmin()
    {
        return $this->belongsTo(Admin::class, 'resolu_par_admin_id');
    }

    /**
     * Relation avec l'utilisateur qui a résolu le litige
     */
    public function resoluParUser()
    {
        return $this->belongsTo(User::class, 'resolu_par_user_id');
    }

    /**
     * Scope pour les litiges ouverts
     */
    public function scopeOuverts($query)
    {
        return $query->where('statut', 'ouvert');
    }

    /**
     * Scope pour les litiges en cours
     */
    public function scopeEnCours($query)
    {
        return $query->where('statut', 'en_cours');
    }

    /**
     * Scope pour les litiges résolus
     */
    public function scopeResolus($query)
    {
        return $query->where('statut', 'resolu');
    }

    /**
     * Vérifier si le litige est résolu
     */
    public function estResolu()
    {
        return in_array($this->statut, ['resolu', 'ferme']);
    }
}
