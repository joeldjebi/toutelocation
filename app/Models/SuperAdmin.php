<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SuperAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'super_admins';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenoms',
        'email',
        'password',
        'role',
        'is_proprietaire',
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
            // Le cast 'hashed' est utilisé pour hasher automatiquement lors de l'assignation
            // Il ne doit pas affecter la lecture du mot de passe depuis la base de données
            'password' => 'hashed',
            'is_proprietaire' => 'boolean',
        ];
    }

    /**
     * Accessor pour le rôle - retourne une valeur par défaut si null
     *
     * @param  mixed  $value
     * @return string
     */
    public function getRoleAttribute($value)
    {
        return $value ?? 'moderateur';
    }
}
