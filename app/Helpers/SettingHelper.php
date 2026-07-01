<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingHelper
{
    /**
     * Récupère le solde minimum pour publier un objet
     */
    public static function getMinBalanceForListing(): float
    {
        return Setting::get('min_balance_for_listing', config('services.balance.min_balance_for_listing', 5000));
    }

    /**
     * Récupère le pourcentage de déduction par réservation (modèle 1)
     */
    public static function getReservationDeductionPercent(): float
    {
        return Setting::get('reservation_deduction_percent', config('services.balance.reservation_deduction_percent', 5));
    }

    /**
     * Délai de paiement en jours (modèle 2)
     */
    public static function getDelaiPaiementJours(): int
    {
        return (int) Setting::get('delai_paiement_jours', 7);
    }

    /**
     * Type de commission modèle 2 : 'percent' ou 'montant'
     */
    public static function getCommissionModel2Type(): string
    {
        return Setting::get('commission_model2_type', 'percent');
    }

    /**
     * Valeur de la commission modèle 2 (pourcentage ou montant fixe)
     */
    public static function getCommissionModel2Valeur(): float
    {
        return (float) Setting::get('commission_model2_valeur', 5);
    }

    /**
     * Calcule la commission à prélever pour le modèle 2
     */
    public static function calculerCommissionModel2(float $montantLocation): float
    {
        $type = self::getCommissionModel2Type();
        $valeur = self::getCommissionModel2Valeur();
        if ($type === 'percent') {
            return round(($montantLocation * $valeur) / 100, 2);
        }
        return min($valeur, $montantLocation);
    }
}
