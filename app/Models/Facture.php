<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'numero_facture',
        'date_facture',
        'montant_location',
        'montant_caution',
        'tva',
        'montant_tva',
        'montant_total',
        'statut',
        'date_paiement',
        'notes',
        'mode_paiement',
    ];

    protected $casts = [
        'date_facture' => 'date',
        'date_paiement' => 'date',
        'montant_location' => 'decimal:2',
        'montant_caution' => 'decimal:2',
        'tva' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_total' => 'decimal:2',
    ];

    /**
     * Relation avec la réservation
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Génère un numéro de facture unique
     */
    public static function generateNumeroFacture(): string
    {
        $prefix = 'FAC-' . date('Y') . '-';
        $lastFacture = self::where('numero_facture', 'like', $prefix . '%')
            ->orderBy('numero_facture', 'desc')
            ->first();

        if ($lastFacture) {
            $lastNumber = (int) substr($lastFacture->numero_facture, -6);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 6, '0', STR_PAD_LEFT);
    }
}
