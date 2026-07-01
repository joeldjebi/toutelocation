<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nom',
        'prenoms',
        'email',
        'telephone',
        'ville_id',
        'commune_id',
        'password',
        'actif',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
        ];
    }

    /**
     * Compte propriétaire (loueur) lié à cet utilisateur, s'il a basculé en "propriétaire"
     */
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    /**
     * Relation avec les réservations
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Relation avec les litiges créés par l'utilisateur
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
        return $this->hasMany(Avis::class);
    }

    /**
     * Ville de l'utilisateur
     */
    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    /**
     * Commune de l'utilisateur
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }
}
