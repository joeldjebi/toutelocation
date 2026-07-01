<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\JekoPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BalanceController extends Controller
{
    protected JekoPaymentService $jekoService;

    public function __construct(JekoPaymentService $jekoService)
    {
        $this->jekoService = $jekoService;
    }

    /**
     * Afficher le formulaire de rechargement de balance
     */
    public function recharge()
    {
        $minAmount = config('services.balance.min_amount', 1000);
        $maxAmount = config('services.balance.max_amount', 500000);

        return view('admin.balance.recharge', [
            'minAmount' => $minAmount,
            'maxAmount' => $maxAmount,
        ]);
    }

    /**
     * Traiter le rechargement de balance et créer la demande de paiement
     */
    public function processRecharge(Request $request)
    {
        // Vérifier si c'est une requête AJAX
        if (!$request->ajax() && !$request->wantsJson()) {
            // Si ce n'est pas une requête AJAX, rediriger avec un message d'erreur
            Log::warning('=== REQUÊTE NON-AJAX DÉTECTÉE ===', [
                'is_ajax' => $request->ajax(),
                'wants_json' => $request->wantsJson(),
                'headers' => $request->headers->all(),
            ]);
        }

        $minAmount = config('services.balance.min_amount', 1000);
        $maxAmount = config('services.balance.max_amount', 500000);

        $validator = Validator::make($request->all(), [
            'montant' => "required|numeric|min:{$minAmount}|max:{$maxAmount}",
            'operateur' => 'required|in:wave,orange,mtn,moov,djamo',
            'numero_mobile' => 'required|string|regex:/^[0-9]{8,10}$/',
        ], [
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => "Le montant minimum est de " . number_format($minAmount, 0, ',', ' ') . " FCFA.",
            'montant.max' => "Le montant maximum est de " . number_format($maxAmount, 0, ',', ' ') . " FCFA.",
            'operateur.required' => 'Veuillez sélectionner un opérateur.',
            'operateur.in' => 'Opérateur non valide.',
            'numero_mobile.required' => 'Le numéro de mobile est obligatoire.',
            'numero_mobile.regex' => 'Le numéro de mobile doit contenir entre 8 et 10 chiffres.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $admin = Auth::guard('admin')->user();
        $montant = $request->montant;
        $operateur = $request->operateur;
        $numeroMobile = $request->numero_mobile;

        // Logger le payload reçu
        Log::info('=== PAYLOAD RECU - RECHARGEMENT BALANCE ===', [
            'admin_id' => $admin->id,
            'admin_email' => $admin->email,
            'montant' => $montant,
            'operateur' => $operateur,
            'numero_mobile' => $numeroMobile,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toIso8601String(),
        ]);

        // Générer une référence unique
        $reference = Str::uuid()->toString();

        // Créer la transaction en base
        $transaction = Transaction::create([
            'admin_id' => $admin->id,
            'reference' => $reference,
            'amount' => $montant,
            'currency' => 'XOF',
            'payment_method' => $this->jekoService->mapPaymentMethod($operateur),
            'status' => 'pending',
            'numero_mobile' => $numeroMobile,
        ]);

        // Créer la demande de paiement via Jeko
        $paymentMethod = $this->jekoService->mapPaymentMethod($operateur);

        Log::info('=== APPEL API JEKO - CRÉATION DEMANDE PAIEMENT ===', [
            'transaction_id' => $transaction->id,
            'reference' => $reference,
            'montant' => $montant,
            'payment_method' => $paymentMethod,
            'timestamp' => now()->toIso8601String(),
        ]);

        $paymentRequest = $this->jekoService->createPaymentRequest(
            $montant,
            $reference,
            $paymentMethod
        );

        // Logger la réponse de l'API Jeko
        Log::info('=== RÉPONSE API JEKO ===', [
            'transaction_id' => $transaction->id,
            'reference' => $reference,
            'payment_request' => $paymentRequest,
            'has_redirect_url' => isset($paymentRequest['redirectUrl']),
            'timestamp' => now()->toIso8601String(),
        ]);

        if (!$paymentRequest || !isset($paymentRequest['redirectUrl'])) {
            $errorReason = 'Impossible de créer la demande de paiement';

            Log::error('=== ERREUR CRÉATION DEMANDE PAIEMENT ===', [
                'transaction_id' => $transaction->id,
                'reference' => $reference,
                'payment_request_response' => $paymentRequest,
                'error_reason' => $errorReason,
                'timestamp' => now()->toIso8601String(),
            ]);

            $transaction->update([
                'status' => 'failed',
                'error_reason' => $errorReason,
            ]);

            return back()->with('error', 'Erreur lors de la création de la demande de paiement. Veuillez réessayer.')->withInput();
        }

        // Mettre à jour la transaction avec les informations Jeko
        $transaction->update([
            'jeko_payment_id' => $paymentRequest['id'] ?? null,
            'jeko_response' => $paymentRequest,
        ]);

        // Logger la réponse finale
        $redirectUrl = $paymentRequest['redirectUrl'];

        Log::info('=== RÉPONSE ENVOYÉE AU CLIENT ===', [
            'transaction_id' => $transaction->id,
            'reference' => $reference,
            'redirect_url' => $redirectUrl,
            'timestamp' => now()->toIso8601String(),
        ]);

        // Si c'est une requête AJAX, renvoyer du JSON pour le traitement JavaScript
        if ($request->ajax() || $request->wantsJson()) {
            $responseData = [
                'success' => true,
                'redirect_url' => $redirectUrl,
                'transaction_id' => $transaction->id,
            ];

            return response()->json($responseData);
        }

        // Sinon, afficher une page de redirection avec un lien cliquable et une redirection automatique
        return view('admin.balance.redirect', [
            'redirect_url' => $redirectUrl,
            'transaction_id' => $transaction->id,
            'jeko_payment_id' => $transaction->jeko_payment_id,
        ]);
    }

    /**
     * Vérifier le statut d'un paiement
     */
    public function checkPaymentStatus(Request $request, $transactionId)
    {
        $transaction = Transaction::findOrFail($transactionId);

        // Vérifier que la transaction appartient à l'admin connecté
        if ($transaction->admin_id !== Auth::guard('admin')->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Si on a un ID Jeko, vérifier le statut via l'API
        if ($transaction->jeko_payment_id) {
            $paymentStatus = $this->jekoService->checkPaymentStatus($transaction->jeko_payment_id);

            if ($paymentStatus && isset($paymentStatus['status'])) {
                $newStatus = $paymentStatus['status'];

                // Mapper les statuts Jeko vers nos statuts
                $statusMap = [
                    'completed' => 'completed',
                    'success' => 'completed',
                    'failed' => 'failed',
                    'error' => 'failed',
                    'cancelled' => 'failed',
                    'pending' => 'pending',
                ];

                $mappedStatus = $statusMap[$newStatus] ?? $transaction->status;

                // Mettre à jour la transaction
                $transaction->update([
                    'status' => $mappedStatus,
                    'jeko_response' => array_merge($transaction->jeko_response ?? [], $paymentStatus),
                ]);

                // Si le paiement est complété, créditer la balance (une seule fois)
                if ($mappedStatus === 'completed' && !$transaction->completed_at) {
                    $admin = $transaction->admin;

                    // Utiliser une transaction de base de données pour éviter les doubles créditements
                    DB::transaction(function () use ($transaction, $admin) {
                        // Recharger la transaction pour vérifier qu'elle n'a pas été complétée entre-temps
                        $transaction->refresh();

                        if (!$transaction->completed_at) {
                            $admin->increment('balance', $transaction->amount);

                            $transaction->update([
                                'completed_at' => now(),
                            ]);

                            Log::info('=== BALANCE CRÉDITÉE (checkPaymentStatus) ===', [
                                'admin_id' => $admin->id,
                                'transaction_id' => $transaction->id,
                                'amount' => $transaction->amount,
                                'old_balance' => $admin->balance - $transaction->amount,
                                'new_balance' => $admin->fresh()->balance,
                                'timestamp' => now()->toIso8601String(),
                            ]);
                        }
                    });
                }

                return response()->json([
                    'status' => $mappedStatus,
                    'jeko_status' => $newStatus,
                    'transaction' => [
                        'id' => $transaction->id,
                        'amount' => $transaction->amount,
                        'status' => $mappedStatus,
                        'reference' => $transaction->reference,
                    ],
                ]);
            }
        }

        // Retourner le statut actuel de la transaction
        return response()->json([
            'status' => $transaction->status,
            'transaction' => [
                'id' => $transaction->id,
                'amount' => $transaction->amount,
                'status' => $transaction->status,
                'reference' => $transaction->reference,
            ],
        ]);
    }

    /**
     * Callback de succès après paiement
     */
    public function paymentSuccess(Request $request)
    {
        $paymentId = $request->query('payment_id') ?? $request->query('id');
        $reference = $request->query('reference');

        Log::info('=== CALLBACK PAYMENT SUCCESS ===', [
            'payment_id' => $paymentId,
            'reference' => $reference,
            'all_params' => $request->all(),
            'timestamp' => now()->toIso8601String(),
        ]);

        $rechargeRoute = 'admin.balance.recharge';
        $rechargeUrl = null; // will be set if proprietaire

        if (!$paymentId && !$reference) {
            Log::warning('=== CALLBACK PAYMENT SUCCESS - PARAMÈTRES MANQUANTS ===', [
                'request_params' => $request->all(),
            ]);
            return redirect()->route($rechargeRoute)
                ->with('error', 'Paramètres de paiement invalides.');
        }

        // Trouver la transaction
        $transaction = null;
        if ($reference) {
            $transaction = Transaction::where('reference', $reference)->first();
            Log::info('=== TRANSACTION TROUVÉE PAR RÉFÉRENCE ===', [
                'reference' => $reference,
                'transaction_id' => $transaction ? $transaction->id : null,
            ]);
        } elseif ($paymentId) {
            $transaction = Transaction::where('jeko_payment_id', $paymentId)->first();
            Log::info('=== TRANSACTION TROUVÉE PAR PAYMENT ID ===', [
                'payment_id' => $paymentId,
                'transaction_id' => $transaction ? $transaction->id : null,
            ]);
        }

        if (!$transaction) {
            Log::error('=== CALLBACK PAYMENT SUCCESS - TRANSACTION INTROUVABLE ===', [
                'payment_id' => $paymentId,
                'reference' => $reference,
            ]);
            return redirect()->route($rechargeRoute)
                ->with('error', 'Transaction introuvable.');
        }

        // Rediriger vers l'espace propriétaire si l'admin est lié à un user (connexion client)
        $transaction->load('admin');
        if ($transaction->admin && $transaction->admin->user_id) {
            $rechargeRoute = 'public.user.proprietaire.balance.recharge';
        }

        // Vérifier le statut du paiement via l'API Jeko
        $mappedStatus = $transaction->status; // Par défaut, garder le statut actuel

        if ($transaction->jeko_payment_id) {
            $paymentStatus = $this->jekoService->checkPaymentStatus($transaction->jeko_payment_id);

            if ($paymentStatus && isset($paymentStatus['status'])) {
                $newStatus = $paymentStatus['status'];

                // Mapper les statuts Jeko vers nos statuts
                $statusMap = [
                    'completed' => 'completed',
                    'success' => 'completed',
                    'failed' => 'failed',
                    'error' => 'failed',
                    'cancelled' => 'failed',
                    'pending' => 'pending',
                ];

                $mappedStatus = $statusMap[$newStatus] ?? $transaction->status;

                $transaction->update([
                    'status' => $mappedStatus,
                    'jeko_response' => array_merge($transaction->jeko_response ?? [], $paymentStatus),
                ]);

                Log::info('=== STATUT PAIEMENT MIS À JOUR (paymentSuccess) ===', [
                    'transaction_id' => $transaction->id,
                    'jeko_payment_id' => $transaction->jeko_payment_id,
                    'jeko_status' => $newStatus,
                    'mapped_status' => $mappedStatus,
                    'timestamp' => now()->toIso8601String(),
                ]);
            }
        } elseif ($paymentId) {
            // Si on a un paymentId mais pas de jeko_payment_id dans la transaction, vérifier directement
            $paymentStatus = $this->jekoService->checkPaymentStatus($paymentId);

            if ($paymentStatus && isset($paymentStatus['status'])) {
                $newStatus = $paymentStatus['status'];

                $statusMap = [
                    'completed' => 'completed',
                    'success' => 'completed',
                    'failed' => 'failed',
                    'error' => 'failed',
                    'cancelled' => 'failed',
                    'pending' => 'pending',
                ];

                $mappedStatus = $statusMap[$newStatus] ?? $transaction->status;

                $transaction->update([
                    'status' => $mappedStatus,
                    'jeko_payment_id' => $paymentId,
                    'jeko_response' => array_merge($transaction->jeko_response ?? [], $paymentStatus),
                ]);

                Log::info('=== STATUT PAIEMENT MIS À JOUR (paymentSuccess avec paymentId direct) ===', [
                    'transaction_id' => $transaction->id,
                    'payment_id' => $paymentId,
                    'jeko_status' => $newStatus,
                    'mapped_status' => $mappedStatus,
                    'timestamp' => now()->toIso8601String(),
                ]);
            }
        }

        // Rafraîchir la transaction pour avoir le statut à jour
        $transaction->refresh();

        // Si le paiement est complété, créditer la balance (une seule fois)
        if ($mappedStatus === 'completed' && !$transaction->completed_at) {
            $admin = $transaction->admin;

            // Utiliser une transaction de base de données pour éviter les doubles créditements
            DB::transaction(function () use ($transaction, $admin) {
                // Recharger la transaction pour vérifier qu'elle n'a pas été complétée entre-temps
                $transaction->refresh();

                if (!$transaction->completed_at) {
                    $admin->increment('balance', $transaction->amount);

                    $transaction->update([
                        'completed_at' => now(),
                    ]);

                    Log::info('=== BALANCE CRÉDITÉE (paymentSuccess) ===', [
                        'admin_id' => $admin->id,
                        'transaction_id' => $transaction->id,
                        'amount' => $transaction->amount,
                        'old_balance' => $admin->balance - $transaction->amount,
                        'new_balance' => $admin->fresh()->balance,
                        'timestamp' => now()->toIso8601String(),
                    ]);
                }
            });

            $admin->refresh();
            return redirect()->route($rechargeRoute)
                ->with('success', "Rechargement de " . number_format($transaction->amount, 0, ',', ' ') . " FCFA effectué avec succès ! Nouvelle balance : " . number_format($admin->balance, 0, ',', ' ') . " FCFA");
        }

        // Si le paiement est déjà complété (balance déjà créditée, probablement par checkPaymentStatus)
        if ($mappedStatus === 'completed' && $transaction->completed_at) {
            $admin = $transaction->admin->fresh();
            Log::info('=== CALLBACK PAYMENT SUCCESS - DÉJÀ COMPLÉTÉ ===', [
                'transaction_id' => $transaction->id,
                'mapped_status' => $mappedStatus,
                'transaction_status' => $transaction->status,
                'completed_at' => $transaction->completed_at,
                'admin_balance' => $admin->balance,
            ]);
            return redirect()->route($rechargeRoute)
                ->with('success', "Rechargement de " . number_format($transaction->amount, 0, ',', ' ') . " FCFA effectué avec succès ! Nouvelle balance : " . number_format($admin->balance, 0, ',', ' ') . " FCFA");
        }

        // Si le paiement est toujours en attente
        if ($mappedStatus === 'pending' || $transaction->status === 'pending') {
            Log::info('=== CALLBACK PAYMENT SUCCESS - STATUT EN ATTENTE ===', [
                'transaction_id' => $transaction->id,
                'mapped_status' => $mappedStatus,
                'transaction_status' => $transaction->status,
            ]);
            return redirect()->route($rechargeRoute)
                ->with('info', 'Votre paiement est en cours de traitement. Vous serez notifié une fois le paiement confirmé.');
        }

        // Si le paiement a échoué
        if ($mappedStatus === 'failed' || $transaction->status === 'failed') {
            Log::warning('=== CALLBACK PAYMENT SUCCESS - STATUT ÉCHOUÉ ===', [
                'transaction_id' => $transaction->id,
                'mapped_status' => $mappedStatus,
                'transaction_status' => $transaction->status,
                'error_reason' => $transaction->error_reason,
            ]);
            return redirect()->route($rechargeRoute)
                ->with('error', 'Le paiement a échoué. Veuillez réessayer.');
        }

        // Cas par défaut : statut inconnu ou non traité
        Log::warning('=== CALLBACK PAYMENT SUCCESS - STATUT NON TRAITÉ ===', [
            'transaction_id' => $transaction->id,
            'mapped_status' => $mappedStatus,
            'transaction_status' => $transaction->status,
            'jeko_payment_id' => $transaction->jeko_payment_id,
            'completed_at' => $transaction->completed_at,
        ]);

        return redirect()->route($rechargeRoute)
            ->with('error', 'Le paiement n\'a pas pu être confirmé. Statut: ' . $transaction->status);
    }

    /**
     * Callback d'erreur après paiement
     */
    public function paymentError(Request $request)
    {
        $paymentId = $request->query('payment_id') ?? $request->query('id');
        $reference = $request->query('reference');
        $errorReason = $request->query('error_reason', 'Paiement annulé ou échoué');

        // Trouver la transaction
        $transaction = null;
        if ($reference) {
            $transaction = Transaction::where('reference', $reference)->first();
        } elseif ($paymentId) {
            $transaction = Transaction::where('jeko_payment_id', $paymentId)->first();
        }

        $rechargeRoute = 'admin.balance.recharge';
        if ($transaction) {
            $transaction->update([
                'status' => 'failed',
                'error_reason' => $errorReason,
            ]);
            $transaction->load('admin');
            if ($transaction->admin && $transaction->admin->user_id) {
                $rechargeRoute = 'public.user.proprietaire.balance.recharge';
            }
        }

        return redirect()->route($rechargeRoute)
            ->with('error', 'Le paiement a échoué : ' . $errorReason);
    }

    /**
     * Afficher l'historique des transactions
     */
    public function history(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $query = Transaction::where('admin_id', $admin->id)
            ->orderBy('created_at', 'desc');

        // Filtres
        $status = $request->query('status');
        $paymentMethod = $request->query('payment_method');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        if ($status) {
            $query->where('status', $status);
        }

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $transactions = $query->paginate(15);

        // Statistiques
        $stats = [
            'total' => Transaction::where('admin_id', $admin->id)->count(),
            'completed' => Transaction::where('admin_id', $admin->id)->where('status', 'completed')->count(),
            'pending' => Transaction::where('admin_id', $admin->id)->where('status', 'pending')->count(),
            'failed' => Transaction::where('admin_id', $admin->id)->where('status', 'failed')->count(),
            'total_amount' => Transaction::where('admin_id', $admin->id)
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        return view('admin.balance.history', [
            'transactions' => $transactions,
            'stats' => $stats,
            'filters' => [
                'status' => $status,
                'payment_method' => $paymentMethod,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }
}
