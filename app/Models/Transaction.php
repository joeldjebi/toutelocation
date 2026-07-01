<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'admin_id',
        'reservation_id',
        'type',
        'reference',
        'jeko_payment_id',
        'amount',
        'montant_caution',
        'currency',
        'payment_method',
        'status',
        'numero_mobile',
        'error_reason',
        'jeko_response',
        'completed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'jeko_response' => 'array',
        'completed_at' => 'datetime',
        'montant_caution' => 'decimal:2',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Relation avec l'admin
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Vérifier si la transaction est complétée
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Vérifier si la transaction a échoué
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Vérifier si la transaction est en attente
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
