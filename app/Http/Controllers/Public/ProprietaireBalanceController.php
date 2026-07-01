<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\JekoPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class ProprietaireBalanceController extends Controller
{
    protected JekoPaymentService $jekoService;

    public function __construct(JekoPaymentService $jekoService)
    {
        $this->jekoService = $jekoService;
    }

    protected function admin()
    {
        return auth()->user()->admin;
    }

    public function recharge()
    {
        $admin = $this->admin();
        $minAmount = config('services.balance.min_amount', 1000);
        $maxAmount = config('services.balance.max_amount', 500000);

        return view('public.proprietaire.balance.recharge', [
            'minAmount' => $minAmount,
            'maxAmount' => $maxAmount,
            'admin' => $admin,
            'balance' => $admin->balance,
        ]);
    }

    public function processRecharge(Request $request)
    {
        $minAmount = config('services.balance.min_amount', 1000);
        $maxAmount = config('services.balance.max_amount', 500000);

        $validator = Validator::make($request->all(), [
            'montant' => "required|numeric|min:{$minAmount}|max:{$maxAmount}",
            'operateur' => 'required|in:wave,orange,mtn,moov,djamo',
            'numero_mobile' => 'required|string|regex:/^[0-9]{8,10}$/',
        ], [
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => 'Le montant minimum est de ' . number_format($minAmount, 0, ',', ' ') . ' FCFA.',
            'montant.max' => 'Le montant maximum est de ' . number_format($maxAmount, 0, ',', ' ') . ' FCFA.',
            'operateur.required' => 'Veuillez sélectionner un opérateur.',
            'operateur.in' => 'Opérateur non valide.',
            'numero_mobile.required' => 'Le numéro de mobile est obligatoire.',
            'numero_mobile.regex' => 'Le numéro de mobile doit contenir entre 8 et 10 chiffres.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $admin = $this->admin();
        $montant = $request->montant;
        $operateur = $request->operateur;
        $numeroMobile = $request->numero_mobile;
        $reference = Str::uuid()->toString();
        $paymentMethod = $this->jekoService->mapPaymentMethod($operateur);

        $transaction = Transaction::create([
            'admin_id' => $admin->id,
            'reference' => $reference,
            'amount' => $montant,
            'currency' => 'XOF',
            'payment_method' => $paymentMethod,
            'status' => 'pending',
            'numero_mobile' => $numeroMobile,
        ]);

        $paymentRequest = $this->jekoService->createPaymentRequest($montant, $reference, $paymentMethod);

        if (!$paymentRequest || !isset($paymentRequest['redirectUrl'])) {
            $transaction->update(['status' => 'failed', 'error_reason' => 'Impossible de créer la demande de paiement']);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Erreur lors de la création de la demande de paiement.'], 500);
            }
            return back()->with('error', 'Erreur lors de la création de la demande de paiement.')->withInput();
        }

        $transaction->update([
            'jeko_payment_id' => $paymentRequest['id'] ?? null,
            'jeko_response' => $paymentRequest,
        ]);

        $redirectUrl = $paymentRequest['redirectUrl'];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect_url' => $redirectUrl,
                'transaction_id' => $transaction->id,
            ]);
        }

        return view('public.proprietaire.balance.redirect', [
            'redirect_url' => $redirectUrl,
            'transaction_id' => $transaction->id,
            'jeko_payment_id' => $transaction->jeko_payment_id,
        ]);
    }

    public function checkPaymentStatus(Request $request, $transactionId)
    {
        $adminId = $this->admin()->id;
        $transaction = Transaction::where('admin_id', $adminId)->findOrFail($transactionId);

        if ($transaction->jeko_payment_id) {
            $paymentStatus = $this->jekoService->checkPaymentStatus($transaction->jeko_payment_id);
            if ($paymentStatus && isset($paymentStatus['status'])) {
                $statusMap = [
                    'completed' => 'completed',
                    'success' => 'completed',
                    'failed' => 'failed',
                    'error' => 'failed',
                    'cancelled' => 'failed',
                    'pending' => 'pending',
                ];
                $mappedStatus = $statusMap[$paymentStatus['status']] ?? $transaction->status;
                $transaction->update([
                    'status' => $mappedStatus,
                    'jeko_response' => array_merge($transaction->jeko_response ?? [], $paymentStatus),
                ]);

                if ($mappedStatus === 'completed' && !$transaction->completed_at) {
                    DB::transaction(function () use ($transaction) {
                        $transaction->refresh();
                        if (!$transaction->completed_at) {
                            $transaction->admin->increment('balance', $transaction->amount);
                            $transaction->update(['completed_at' => now()]);
                        }
                    });
                }
            }
        }

        return response()->json([
            'status' => $transaction->fresh()->status,
            'transaction' => [
                'id' => $transaction->id,
                'amount' => $transaction->amount,
                'status' => $transaction->status,
                'reference' => $transaction->reference,
            ],
        ]);
    }

    public function history(Request $request)
    {
        $adminId = $this->admin()->id;
        $query = Transaction::where('admin_id', $adminId)->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->paginate(15)->withQueryString();
        $stats = [
            'total' => Transaction::where('admin_id', $adminId)->count(),
            'completed' => Transaction::where('admin_id', $adminId)->where('status', 'completed')->count(),
            'pending' => Transaction::where('admin_id', $adminId)->where('status', 'pending')->count(),
            'failed' => Transaction::where('admin_id', $adminId)->where('status', 'failed')->count(),
            'total_amount' => Transaction::where('admin_id', $adminId)->where('status', 'completed')->sum('amount'),
        ];

        $admin = $this->admin();
        return view('public.proprietaire.balance.history', [
            'admin' => $admin,
            'transactions' => $transactions,
            'stats' => $stats,
            'filters' => [
                'status' => $request->status,
                'payment_method' => $request->payment_method,
                'date_from' => $request->date_from,
                'date_to' => $request->date_to,
            ],
        ]);
    }
}
