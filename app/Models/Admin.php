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
        'nom',
        'prenoms',
        'email',
        'mobile',
        'nom_structure',
        'adresse',
        'password',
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
        ];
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
}
