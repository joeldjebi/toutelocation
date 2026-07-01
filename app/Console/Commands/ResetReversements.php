<?php

namespace App\Console\Commands;

use App\Helpers\SettingHelper;
use App\Models\Reservation;
use App\Models\ReversementOperation;
use App\Models\Transaction;
use Illuminate\Console\Command;

class ResetReversements extends Command
{
    protected $signature = 'reversements:reset
                            {--reservation=* : ID(s) de réservation}
                            {--transaction=* : ID(s) de transaction (paiement réservation)}
                            {--all : Toutes les réservations avec reversement ou opérations}';

    protected $description = 'Réinitialise les reversements (dates + opérations) pour pouvoir les refaire.';

    public function handle(): int
    {
        $reservationIds = $this->option('reservation');
        $transactionIds = $this->option('transaction');
        $all = $this->option('all');

        $query = Reservation::query();

        if ($all) {
            $query->where(function ($q) {
                $q->whereNotNull('reversement_loueur_at')
                    ->orWhereNotNull('caution_restituée_at')
                    ->orWhereHas('reversementOperations');
            });
        } elseif (!empty($reservationIds)) {
            $query->whereIn('id', $reservationIds);
        } elseif (!empty($transactionIds)) {
            $resIds = Transaction::whereIn('id', $transactionIds)
                ->where('type', 'paiement_reservation')
                ->pluck('reservation_id')
                ->filter()
                ->unique()
                ->values()
                ->all();
            if (empty($resIds)) {
                $this->error('Aucune réservation trouvée pour les transactions indiquées.');
                return 1;
            }
            $query->whereIn('id', $resIds);
        } else {
            $this->error('Indiquez --reservation=ID, --transaction=ID ou --all.');
            return 1;
        }

        $reservations = $query->get();
        if ($reservations->isEmpty()) {
            $this->warn('Aucune réservation à réinitialiser.');
            return 0;
        }

        $this->info('Réinitialisation de ' . $reservations->count() . ' réservation(s).');

        foreach ($reservations as $reservation) {
            $this->resetOne($reservation);
        }

        $this->info('Terminé.');
        return 0;
    }

    private function resetOne(Reservation $reservation): void
    {
        $reservation->load('objet.admin');
        $admin = $reservation->objet?->admin;

        if ($reservation->reversement_loueur_at && $admin) {
            $hasLocationOp = ReversementOperation::where('reservation_id', $reservation->id)
                ->where('type', 'location')
                ->exists();
            if (!$hasLocationOp) {
                $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
                $montantLocation = (float) ($reservation->objet->prix_location ?? 0) * $jours;
                $commission = SettingHelper::calculerCommissionModel2($montantLocation);
                $montantLoueur = $montantLocation - $commission;
                $admin->decrement('balance_paiement_client', (int) round($montantLoueur));
                $this->line("  Réservation #{$reservation->id}: balance loueur débitée de " . (int) round($montantLoueur) . " FCFA (crédit annulé).");
            }
        }

        $deleted = ReversementOperation::where('reservation_id', $reservation->id)->delete();
        $reservation->update([
            'reversement_loueur_at' => null,
            'caution_restituée_at' => null,
        ]);

        if ($deleted > 0) {
            $this->line("  Réservation #{$reservation->id}: {$deleted} opération(s) supprimée(s), dates réinitialisées.");
        } else {
            $this->line("  Réservation #{$reservation->id}: dates réinitialisées.");
        }
    }
}
