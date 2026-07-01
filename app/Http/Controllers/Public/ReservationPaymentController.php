<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\JekoPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Gère les callbacks Jeko après paiement client (modèle 2).
 * Routes publiques (sans auth) car redirection depuis Jeko.
 */
class ReservationPaymentController extends Controller
{
    public function paymentSuccess(Request $request)
    {
        $paymentId = $request->query('payment_id') ?? $request->query('id');
        $reference = $request->query('reference');

        Log::info('=== CLIENT PAYMENT SUCCESS (réservation) ===', [
            'payment_id' => $paymentId,
            'reference' => $reference,
        ]);

        $transaction = null;
        if ($paymentId) {
            $transaction = Transaction::where('jeko_payment_id', $paymentId)
                ->where('type', 'paiement_reservation')
                ->with('reservation')
                ->first();
        }
        if (!$transaction && $reference) {
            $transaction = Transaction::where('reference', $reference)
                ->where('type', 'paiement_reservation')
                ->with('reservation')
                ->first();
        }

        if (!$transaction || !$transaction->reservation) {
            return redirect()->route('public.objets.index')
                ->with('error', 'Transaction introuvable.');
        }

        $jekoService = new JekoPaymentService();
        $paymentStatus = $jekoService->checkPaymentStatus($transaction->jeko_payment_id ?? $paymentId);

        $jekoStatus = strtolower((string) ($paymentStatus['status'] ?? ''));
        $isCompleted = in_array($jekoStatus, ['completed', 'success', 'paid'], true);

        if ($paymentStatus && $isCompleted) {
            $transaction->update([
                'status' => 'completed',
                'jeko_response' => array_merge($transaction->jeko_response ?? [], $paymentStatus),
                'completed_at' => now(),
            ]);
            $transaction->reservation->update(['paye' => true]);
        }

        return redirect()->route('public.objets.index')
            ->with('success', 'Paiement effectué. Votre réservation est confirmée. Connectez-vous pour voir vos réservations.');
    }

    public function paymentError(Request $request)
    {
        return redirect()->route('public.objets.index')
            ->with('error', 'Le paiement n\'a pas abouti. Réessayez via le lien reçu par email.');
    }
}
