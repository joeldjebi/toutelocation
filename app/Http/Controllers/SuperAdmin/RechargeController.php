<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\ReversementOperation;
use App\Services\JekoPaymentService;
use App\Helpers\SettingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class RechargeController extends Controller
{
    /**
     * Liste des rechargements de balance (modèle 1).
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['admin', 'reservation'])
            ->whereHas('admin', function($q) {
                $q->where('is_super_admin', false);
            })
            ->where(function ($q) {
                $q->whereNull('type')->orWhere('type', 'recharge');
            });

        return $this->indexTransactions($request, $query, 'recharges', 'Rechargements de balance (modèle 1)');
    }

    /**
     * Liste des paiements clients (modèle 2 - réservations).
     */
    public function paiementsClients(Request $request)
    {
        $query = Transaction::with(['admin', 'reservation.objet'])
            ->whereHas('admin', function($q) {
                $q->where('is_super_admin', false);
            })
            ->where('type', 'paiement_reservation');

        return $this->indexTransactions($request, $query, 'paiements_clients', 'Paiements clients (modèle 2)');
    }

    /**
     * Logique commune liste des transactions (recharges ou paiements clients).
     */
    protected function indexTransactions(Request $request, $query, string $listType, string $pageTitle)
    {
        // Vérifier automatiquement les statuts en attente auprès de Jeko (max 30 pour limiter le temps de chargement)
        $pendingToSync = (clone $query)
            ->where('status', 'pending')
            ->whereNotNull('jeko_payment_id')
            ->limit(30)
            ->get();
        foreach ($pendingToSync as $transaction) {
            try {
                $this->syncOneTransactionStatus($transaction);
            } catch (\Throwable $e) {
                Log::warning('Super Admin: échec sync statut transaction #' . $transaction->id, ['message' => $e->getMessage()]);
            }
        }

        // Recherche par loueur
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('numero_mobile', 'like', "%{$search}%")
                  ->orWhereHas('admin', function($q) use ($search) {
                      $q->where('nom_structure', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nom', 'like', "%{$search}%")
                        ->orWhere('prenoms', 'like', "%{$search}%");
                  });
            });
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par méthode de paiement
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filtre par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filtre par loueur
        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->admin_id);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $transactions = $query->paginate(10)->withQueryString();

        $baseQuery = Transaction::whereHas('admin', function($q) {
            $q->where('is_super_admin', false);
        });
        if ($listType === 'paiements_clients') {
            $baseQuery->where('type', 'paiement_reservation');
        } else {
            $baseQuery->where(function ($q) {
                $q->whereNull('type')->orWhere('type', 'recharge');
            });
        }
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'failed' => (clone $baseQuery)->where('status', 'failed')->count(),
            'total_amount' => (clone $baseQuery)->where('status', 'completed')->sum('amount'),
        ];

        $loueurs = \App\Models\Admin::where('is_super_admin', false)
            ->orderBy('nom_structure')
            ->get(['id', 'nom_structure', 'email']);

        return view('super-admin.recharges.index', compact('transactions', 'stats', 'loueurs', 'listType', 'pageTitle'));
    }

    /**
     * Synchronise le statut d'une transaction avec Jeko (mise à jour en base + balance/reversement si complétée).
     */
    protected function syncOneTransactionStatus(Transaction $transaction): void
    {
        if (!$transaction->jeko_payment_id) {
            return;
        }

        $jekoService = new JekoPaymentService();
        $paymentStatus = $jekoService->checkPaymentStatus($transaction->jeko_payment_id);
        if (!$paymentStatus) {
            return;
        }

        $statusFromJeko = $paymentStatus['status'] ?? null;
        $statusMap = [
            'completed' => 'completed',
            'success' => 'completed',
            'paid' => 'completed',
            'failed' => 'failed',
            'error' => 'failed',
            'cancelled' => 'failed',
            'canceled' => 'failed',
            'pending' => 'pending',
        ];
        $newStatus = $statusMap[strtolower((string) $statusFromJeko)] ?? $transaction->status;

        $transaction->update([
            'status' => $newStatus,
            'jeko_response' => array_merge($transaction->jeko_response ?? [], $paymentStatus),
            'completed_at' => $newStatus === 'completed' ? ($transaction->completed_at ?? now()) : null,
        ]);

        if ($newStatus !== 'completed') {
            return;
        }

        if ($transaction->type === 'paiement_reservation' && $transaction->reservation) {
            $reservation = $transaction->reservation;
            $reservation->update(['paye' => true]);
            if (!$reservation->reversement_loueur_at) {
                $reservation->load('objet.admin');
                $admin = $reservation->objet->admin;
                $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
                $montantLocation = (float) $reservation->objet->prix_location * $jours;
                $commission = SettingHelper::calculerCommissionModel2($montantLocation);
                $montantLoueur = $montantLocation - $commission;
                $admin->increment('balance_paiement_client', $montantLoueur);
                $reservation->update(['reversement_loueur_at' => now()]);
            }
            return;
        }

        // Recharge (modèle 1) : créditer la balance une seule fois
        if (!$transaction->completed_at) {
            DB::transaction(function () use ($transaction) {
                $transaction->refresh();
                if (!$transaction->completed_at) {
                    $transaction->admin->increment('balance', $transaction->amount);
                    $transaction->update(['completed_at' => now()]);
                }
            });
        }
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['admin', 'reservation.objet', 'reservation.reversementOperations']);
        $reservation = $transaction->reservation;
        $montantLocation = null;
        $montantCaution = null;
        $commission = null;
        $montantLoueur = null;
        if ($transaction->type === 'paiement_reservation' && $reservation && $reservation->objet) {
            $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
            $montantLocation = (float) $reservation->objet->prix_location * $jours;
            $montantCaution = (float) ($transaction->montant_caution ?? $reservation->objet->prix_caution ?? 0);
            $commission = SettingHelper::calculerCommissionModel2($montantLocation);
            $montantLoueur = $montantLocation - $commission;
        }
        return view('super-admin.recharges.show', compact('transaction', 'montantLocation', 'montantCaution', 'commission', 'montantLoueur'));
    }

    /**
     * Vérifier le statut d'un paiement auprès de Jeko (recharge ou modèle 2).
     */
    public function checkStatus(Transaction $transaction)
    {
        if (!$transaction->jeko_payment_id) {
            return back()->with('error', 'Cette transaction n\'a pas d\'ID Jeko (vérification impossible).');
        }

        $oldStatus = $transaction->status;
        $this->syncOneTransactionStatus($transaction);
        $transaction->refresh();

        $message = 'Statut mis à jour : ' . $transaction->status . '.';
        if ($transaction->type === 'paiement_reservation' && $transaction->status === 'completed' && $transaction->reservation && $transaction->reservation->reversement_loueur_at) {
            $message .= ' Reversement au loueur (montant location moins commission) effectué automatiquement.';
        }
        return back()->with('success', $message);
    }

    /**
     * Reversement manuel au loueur (crédit balance_paiement_client) – modèle 2.
     */
    public function reversementLoueur(Transaction $transaction)
    {
        if ($transaction->type !== 'paiement_reservation' || !$transaction->reservation) {
            return back()->with('error', 'Transaction ou réservation invalide.');
        }
        $reservation = $transaction->reservation;
        if (!$reservation->paye || $transaction->status !== 'completed') {
            return back()->with('error', 'Le paiement doit être complété pour effectuer le reversement.');
        }
        if ($reservation->reversement_loueur_at) {
            return back()->with('info', 'Reversement au loueur déjà effectué le ' . $reservation->reversement_loueur_at->format('d/m/Y à H:i') . '.');
        }

        $reservation->load('objet.admin');
        $admin = $reservation->objet->admin;
        $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
        $montantLocation = (float) $reservation->objet->prix_location * $jours;
        $commission = SettingHelper::calculerCommissionModel2($montantLocation);
        $montantLoueur = $montantLocation - $commission;

        $admin->increment('balance_paiement_client', $montantLoueur);
        $reservation->update(['reversement_loueur_at' => now()]);

        Log::info('Super Admin: reversement loueur manuel', ['transaction_id' => $transaction->id, 'montant' => $montantLoueur]);
        return back()->with('success', 'Reversement au loueur effectué : ' . number_format($montantLoueur, 0, ',', ' ') . ' FCFA.');
    }

    /**
     * Marquer la caution comme restituée au client – modèle 2 (uniquement si le loueur a confirmé la réception).
     */
    public function reversementCaution(Transaction $transaction)
    {
        if ($transaction->type !== 'paiement_reservation' || !$transaction->reservation) {
            return back()->with('error', 'Transaction ou réservation invalide.');
        }
        $reservation = $transaction->reservation;
        if (!$reservation->loueur_confirme_reception) {
            return back()->with('error', 'Le reversement de la caution ne peut être effectué qu\'après confirmation de réception de l\'objet par le loueur.');
        }
        if ($reservation->caution_restituée_at) {
            return back()->with('info', 'Caution déjà marquée comme restituée le ' . $reservation->caution_restituée_at->format('d/m/Y à H:i') . '.');
        }

        $reservation->update(['caution_restituée_at' => now()]);
        Log::info('Super Admin: caution restituée (marquage)', ['transaction_id' => $transaction->id]);
        return back()->with('success', 'Caution marquée comme restituée au client. Effectuez le reversement côté Jeko si nécessaire.');
    }

    /**
     * Enregistrer un reversement (virement mobile money) : type location ou caution, numéro, opérateur, montant.
     */
    public function enregistrerReversement(Request $request, Transaction $transaction)
    {
        if ($transaction->type !== 'paiement_reservation' || !$transaction->reservation) {
            return back()->with('error', 'Transaction ou réservation invalide.');
        }
        $reservation = $transaction->reservation;

        $validated = $request->validate([
            'type' => ['required', Rule::in('location', 'caution')],
            'numero' => ['required', 'string', 'max:30'],
            'operateur' => ['required', 'string', 'max:30'],
            'montant' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validated['type'] === 'caution') {
            if (!$reservation->loueur_confirme_reception) {
                return back()->with('error', 'Le reversement de la caution ne peut être enregistré qu\'après confirmation de réception par le loueur.');
            }
            if ($reservation->caution_restituée_at) {
                return back()->with('info', 'Caution déjà marquée comme restituée.');
            }
        }

        $montant = (float) $validated['montant'];
        $reservation->load('objet.admin');
        $admin = $reservation->objet->admin;

        $payloadLog = [
            'transaction_id' => $transaction->id,
            'reservation_id' => $reservation->id,
            'type' => $validated['type'],
            'numero' => $validated['numero'],
            'operateur' => $validated['operateur'],
            'montant' => $montant,
            'montant_xof' => number_format($montant, 0, ',', ' ') . ' FCFA',
        ];
        Log::info("Super Admin – Enregistrer reversement (payload formulaire)\n" . json_encode($payloadLog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if ($validated['type'] === 'location') {
            $soldeBalance2 = (float) ($admin->balance_paiement_client ?? 0);
            if ($soldeBalance2 < $montant) {
                // Crédit automatique si le reversement (crédit) n'a pas encore été fait : paiement complété et pas encore crédité
                if (!$reservation->reversement_loueur_at && $reservation->paye && $transaction->status === 'completed') {
                    $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
                    $montantLocation = (float) $reservation->objet->prix_location * $jours;
                    $commission = SettingHelper::calculerCommissionModel2($montantLocation);
                    $montantLoueur = $montantLocation - $commission;
                    $admin->increment('balance_paiement_client', $montantLoueur);
                    $reservation->update(['reversement_loueur_at' => now()]);
                    $admin->refresh();
                    $soldeBalance2 = (float) ($admin->balance_paiement_client ?? 0);
                    Log::info('Super Admin: crédit auto balance avant virement Jeko', ['transaction_id' => $transaction->id, 'montant' => $montantLoueur]);
                }
                if ($soldeBalance2 < $montant) {
                    return back()->with('error', 'Solde balance paiement client insuffisant : ' . number_format($soldeBalance2, 0, ',', ' ') . ' FCFA. Impossible de débiter ' . number_format($montant, 0, ',', ' ') . ' FCFA. Cliquez d\'abord sur « Faire le reversement au loueur » si le paiement client est complété.');
                }
            }
        }

        $jekoService = new JekoPaymentService();
        $contact = $jekoService->normalizePhoneForContact($validated['numero']);
        $description = $validated['type'] === 'location'
            ? 'Reversement location réservation #' . $reservation->id
            : 'Caution restituée client réservation #' . $reservation->id;

        // Étapes 1 & 2 (contacts + solde store) en parallèle pour tracer l'historique,
        // puis étape 3 (transfert) exécutée normalement.
        $precheck = [];
        try {
            $clientName = trim(($reservation->nom ?? '') . ' ' . ($reservation->prenoms ?? '')) ?: 'Client';
            $precheck = $jekoService->precheckContactAndBalance(
                $clientName,
                $jekoService->mapPaymentMethod($validated['operateur']),
                $contact
            );
        } catch (\Throwable $e) {
            Log::warning('Super Admin: precheck contacts/balance échoué', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
            ]);
        }

        $contactId = $precheck['contact']['id'] ?? null;

        $payloadJekoLog = [
            'transaction_id' => $transaction->id,
            'reservation_id' => $reservation->id,
            'montant_xof' => $montant,
            'contact' => preg_replace('/\d{4}$/', '****', $contact),
            'description' => $description,
            'operateur' => $validated['operateur'],
        ];
        Log::info("Super Admin – Payload envoyé à Jeko (reversement)\n" . json_encode($payloadJekoLog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        if (!$contactId) {
            return back()->with('error', 'Aucun contactId Jeko disponible (étape contacts).');
        }
        // Dans le curl fourni: reference = numéro sans le "+" (ex: 2250758754662)
        $referenceTransfer = ltrim((string) $contact, '+');
        $transferResult = $jekoService->transferFunds($montant, $contactId, $referenceTransfer);

        if (!$transferResult['success']) {
            return back()->with('error', $transferResult['message']);
        }

        $jekoData = $transferResult['data'];
        $transferHttpStatus = $transferResult['http_status'] ?? null;
        $transferSentPayload = $transferResult['sent']['payload'] ?? null;
        $transferSentUrl = $transferResult['sent']['url'] ?? null;
        $transferSentMethod = $transferResult['sent']['method'] ?? 'POST';
        // Réponse Jeko : id sert pour GET transfers/{id} pour vérifier le statut du virement
        $jekoId = $jekoData['id'] ?? $jekoData['paymentRequestId'] ?? null;

        $steps = [
            [
                'name' => 'contacts',
                'request' => $precheck['sent']['contacts'] ?? null,
                'response' => $precheck['contact'] ?? null,
                'http_status' => $precheck['contact_status'] ?? null,
            ],
            [
                'name' => 'balance',
                'request' => $precheck['sent']['balance'] ?? null,
                'response' => $precheck['balance'] ?? null,
                'http_status' => $precheck['balance_status'] ?? null,
            ],
            [
                'name' => 'transfer',
                'request' => [
                    'url' => $transferSentUrl,
                    'method' => $transferSentMethod,
                    'payload' => $transferSentPayload,
                ],
                'response' => $jekoData,
                'http_status' => $transferHttpStatus,
            ],
        ];

        Log::info('Super Admin - reversement simulation_full steps (avant insertion DB)', [
            'transaction_id' => $transaction->id,
            'reservation_id' => $reservation->id,
            'type' => $validated['type'],
            'operateur' => $validated['operateur'],
            'numero_formulaire' => $validated['numero'],
            'steps' => $steps,
        ]);

        if ($validated['type'] === 'location') {
            $admin->decrement('balance_paiement_client', $montant);
        }

        $reversementOp = ReversementOperation::create([
            'reservation_id' => $reservation->id,
            'type' => $validated['type'],
            'numero' => $contact,
            'operateur' => $validated['operateur'],
            'montant' => $montant,
            'jeko_transfer_id' => $jekoId,
            'jeko_request' => [
                'mode' => 'simulation_full',
                'steps' => $steps,
            ],
            // On conserve la réponse step3 au niveau top pour ne pas casser les vues existantes
            // (elles lisent $op->jeko_response['status']).
            'jeko_response' => array_merge(
                is_array($jekoData) ? $jekoData : [],
                ['steps' => $steps]
            ),
        ]);

        Log::info('Super Admin - reversement simulation_full inséré en DB', [
            'reversement_operation_id' => $reversementOp->id ?? null,
            'transaction_id' => $transaction->id,
            'reservation_id' => $reservation->id,
        ]);

        if ($validated['type'] === 'caution') {
            $reservation->update(['caution_restituée_at' => now()]);
        }

        Log::info('Super Admin: reversement et virement Jeko enregistrés', [
            'transaction_id' => $transaction->id,
            'type' => $validated['type'],
            'numero' => $validated['numero'],
            'jeko_id' => $jekoId,
        ]);
        $libelle = $validated['type'] === 'location' ? 'Reversement au loueur' : 'Caution restituée au client';
        return back()->with('success', $libelle . ' effectué via Jeko : ' . number_format((float) $validated['montant'], 0, ',', ' ') . ' FCFA vers ' . $contact . ' (' . $validated['operateur'] . ').');
    }

    /**
     * Vérifier le statut d'un reversement auprès de Jeko (GET transfers/{id}) et mettre à jour jeko_response.
     * Redirige vers la page de détail de la transaction.
     */
    public function reversementCheckStatus(Transaction $transaction, ReversementOperation $reversementOperation)
    {
        if (!$transaction->reservation || (int) $reversementOperation->reservation_id !== (int) $transaction->reservation->id) {
            return redirect()->route('super-admin.recharges.show', $transaction)->with('error', 'Reversement inconnu pour cette transaction.');
        }

        $paymentRequestId = $reversementOperation->jeko_transfer_id ?? $reversementOperation->jeko_response['id'] ?? null;
        if (!$paymentRequestId) {
            return redirect()->route('super-admin.recharges.show', $transaction)->with('error', 'Aucun ID de virement Jeko pour cette opération.');
        }

        $jeko = app(JekoPaymentService::class);
        // API Jeko: reversement => GET /transfers/{id}
        // Fallback sur payment_requests si un ancien identifiant a été enregistré.
        $response = $jeko->checkTransferStatus($paymentRequestId);
        if ($response === null || (($response['id'] ?? null) === 'transfer_not_found')) {
            $response = $jeko->checkPaymentStatus($paymentRequestId);
        }

        if ($response === null) {
            return redirect()->route('super-admin.recharges.show', $transaction)->with('error', 'Impossible de récupérer le statut auprès de Jeko (API ou demande non trouvée).');
        }

        // Important: ne pas écraser le JSON de steps déjà stocké.
        // On fusionne la nouvelle réponse (step3) avec l'historique existant.
        $existingResponse = $reversementOperation->jeko_response;
        $existingSteps = is_array($existingResponse) ? ($existingResponse['steps'] ?? null) : null;

        if (is_array($existingSteps)) {
            foreach ($existingSteps as &$st) {
                if (is_array($st) && ($st['name'] ?? null) === 'transfer') {
                    $st['response'] = $response;
                }
            }
            unset($st);
        }

        $reversementOperation->update([
            'jeko_response' => array_merge(
                is_array($response) ? $response : [],
                ['steps' => $existingSteps]
            ),
        ]);

        $hasSuccessStatus = isset($response['status']) || (!empty($response['transaction']['status'] ?? null));
        if ($hasSuccessStatus) {
            $status = $response['status'] ?? $response['transaction']['status'] ?? 'inconnu';
            $message = 'Statut Jeko mis à jour : ' . $status . '.';
            if (!empty($response['errorReason'])) {
                $message .= ' Raison : ' . $response['errorReason'];
            }

            return redirect()->route('super-admin.recharges.show', $transaction)->with('success', $message);
        }

        // Cas d'erreur Jeko: 401/404/500 renvoient typiquement {id, message, extras}
        $id = $response['id'] ?? 'inconnu';
        $message = 'Statut Jeko indisponible : ' . $id;
        if (!empty($response['message'])) {
            $message .= ' - ' . $response['message'];
        }
        if (!empty($response['extras'])) {
            $message .= ' (' . $response['extras'] . ')';
        }

        return redirect()->route('super-admin.recharges.show', $transaction)->with('error', $message);
    }

    /**
     * Page de succès après redirection Jeko (virement / reversement).
     */
    public function transferSuccess(Request $request)
    {
        $transactionId = $request->query('transaction');
        $transaction = $transactionId ? Transaction::find($transactionId) : null;
        return view('super-admin.recharges.transfer-success', compact('transaction'));
    }

    /**
     * Page d'erreur après redirection Jeko (virement / reversement).
     */
    public function transferError(Request $request)
    {
        $transactionId = $request->query('transaction');
        $transaction = $transactionId ? Transaction::find($transactionId) : null;
        $message = $request->query('message', $request->query('error_reason', 'Le virement a échoué ou a été annulé.'));
        return view('super-admin.recharges.transfer-error', compact('transaction', 'message'));
    }
}