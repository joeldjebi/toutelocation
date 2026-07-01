<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReversementOperation extends Model
{
    protected $fillable = [
        'reservation_id',
        'type',
        'numero',
        'operateur',
        'montant',
        'jeko_transfer_id',
        'jeko_request',
        'jeko_response',
    ];

    protected $casts = [
        'montant' => 'decimal:0',
        'jeko_request' => 'array',
        'jeko_response' => 'array',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public static function operateurs(): array
    {
        return ['MTN', 'Moov', 'Orange', 'Wave', 'Autre'];
    }
}
