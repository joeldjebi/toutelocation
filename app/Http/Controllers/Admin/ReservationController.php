<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Litige;
use App\Models\PaymentOperator;
use App\Models\Reservation;
use App\Models\Transaction;
use App\Services\JekoPaymentService;
use App\Services\MailjetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    /**
     * Affiche la liste des réservations des objets de l'admin
     */
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        // Réservations : reçues (objets dont je suis propriétaire) OU envoyées (je suis le client)
        $query = Reservation::with(['objet.categorie', 'objet.admin', 'user', 'admin', 'avis'])
            ->where(function ($q) use ($adminId) {
                $q->whereHas('objet', function ($q2) use ($adminId) {
                    $q2->where('admin_id', $adminId);
                })->orWhere('admin_id', $adminId);
            });

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par objet
        if ($request->filled('objet_id')) {
            $query->where('objet_id', $request->objet_id);
        }

        // Filtre par recherche (nom, prénoms, email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', '%' . $search . '%')
                  ->orWhere('prenoms', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $reservations = $query->latest('created_at')->get();

        // Grouper les réservations par groupe_reservation_id
        $groupedReservations = $reservations->groupBy(function($reservation) {
            return $reservation->groupe_reservation_id ?? 'single_' . $reservation->id;
        });

        // Paginer les groupes (15 groupes par page)
        $currentPage = $request->get('page', 1);
        $perPage = 15;
        $items = $groupedReservations->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $total = $groupedReservations->count();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Récupérer les objets de l'admin pour le filtre
        $objets = \App\Models\Objet::where('admin_id', $adminId)
            ->orderBy('nom')
            ->get();

        $reservationIdsAvecLitige = Litige::where('admin_id', $adminId)
            ->whereIn('statut', ['ouvert', 'en_cours'])
            ->pluck('reservation_id');

        return view('admin.reservations.index', [
            'groupedReservations' => $items,
            'reservations' => $paginator,
            'objets' => $objets,
            'reservationIdsAvecLitige' => $reservationIdsAvecLitige,
        ]);
    }

    /**
     * Affiche les détails d'une réservation
     */
    public function show(Reservation $reservation)
    {
        $adminId = auth('admin')->id();

        // Vérifier que la réservation appartient à un objet de l'admin
        if ((int) $reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }

        $reservation->load(['objet.categorie', 'objet.admin', 'user', 'avis']);

        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Met à jour le statut d'une réservation
     */
    public function updateStatut(Request $request, Reservation $reservation)
    {
        Log::info('=== MÉTHODE updateStatut APPELÉE ===', [
            'reservation_id' => $reservation->id,
            'request_statut' => $request->input('statut'),
            'current_statut' => $reservation->statut,
            'admin_id' => auth('admin')->id(),
            'timestamp' => now()->toIso8601String(),
        ]);

        // Charger la relation objet
        $reservation->load('objet.admin');

        // Vérifier que la réservation appartient à un objet de l'admin
        if ((int) $reservation->objet->admin_id !== (int) auth('admin')->id()) {
            Log::warning('=== ACCÈS REFUSÉ - RÉSERVATION NE PERTIENT PAS À L\'ADMIN ===', [
                'reservation_id' => $reservation->id,
                'admin_id_connecte' => auth('admin')->id(),
                'admin_id_reservation' => $reservation->objet->admin_id,
            ]);
            abort(403);
        }

        $validated = $request->validate([
            'statut' => 'required|in:en_attente,confirmee,annulee',
        ]);

        $ancienStatut = $reservation->statut;
        $nouveauStatut = $validated['statut'];

        Log::info('=== VALIDATION RÉUSSIE ===', [
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => $nouveauStatut,
        ]);

        // Si la réservation passe à "confirmee" et qu'elle ne l'était pas déjà
        if ($nouveauStatut === 'confirmee' && $ancienStatut !== 'confirmee') {
            $reservation->load('objet.admin');
            $objet = $reservation->objet;
            $admin = $objet->admin;
            $prixLocation = floatval($objet->prix_location);
            $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
            $montantLocation = $prixLocation * $jours;
            $caution = floatval($objet->prix_caution ?? 0);
            $montantTotal = $montantLocation + $caution;

            // Modèle 2 : Paiement client (lien Jeko)
            if ($admin->modele_economique === 'paiement_client') {
                return $this->confirmerReservationModele2($reservation, $admin, $objet, $montantLocation, $caution, $montantTotal, $jours);
            }

            // Modèle 1 : Commission prépayée (débit balance)
            $deductionPercent = \App\Helpers\SettingHelper::getReservationDeductionPercent();
            $deductionAmount = round(($prixLocation * $deductionPercent) / 100, 2);

            Log::info('=== TENTATIVE DE DÉDUCTION - RÉSERVATION CONFIRMÉE ===', [
                'reservation_id' => $reservation->id,
                'admin_id' => $admin->id,
                'objet_id' => $reservation->objet_id,
                'objet_nom' => $reservation->objet->nom,
                'prix_location' => $prixLocation,
                'deduction_percent' => $deductionPercent,
                'deduction_amount' => $deductionAmount,
                'balance_avant' => $admin->balance,
                'timestamp' => now()->toIso8601String(),
            ]);

            try {
                // Recharger l'admin pour avoir la balance à jour
                $admin->refresh();
                $ancienneBalance = floatval($admin->balance);

                // Vérifier que l'admin a suffisamment de balance
                if ($ancienneBalance < $deductionAmount) {
                    // Balance insuffisante
                    Log::warning('=== BALANCE INSUFFISANTE - RÉSERVATION NON CONFIRMÉE ===', [
                        'reservation_id' => $reservation->id,
                        'admin_id' => $admin->id,
                        'balance_actuelle' => $ancienneBalance,
                        'prix_location' => $prixLocation,
                        'deduction_percent' => $deductionPercent,
                        'deduction_requise' => $deductionAmount,
                        'timestamp' => now()->toIso8601String(),
                    ]);

                    throw new \Exception("Balance insuffisante. Balance actuelle : " . number_format($ancienneBalance, 0, ',', ' ') . " FCFA. Montant requis : " . number_format($deductionAmount, 0, ',', ' ') . " FCFA (" . $deductionPercent . "% du prix de location de " . number_format($prixLocation, 0, ',', ' ') . " FCFA).");
                }

                // Utiliser une transaction pour garantir l'atomicité
                DB::beginTransaction();

                try {
                    // Déduire le montant de la balance en utilisant une requête SQL directe pour garantir la mise à jour
                    // On ne met pas la condition where('balance', '>=', $deductionAmount) car on l'a déjà vérifiée avant
                    $rowsAffected = DB::table('admins')
                        ->where('id', $admin->id)
                        ->decrement('balance', $deductionAmount);

                    if ($rowsAffected === 0) {
                        Log::error('=== ERREUR: AUCUNE LIGNE MODIFIÉE ===', [
                            'admin_id' => $admin->id,
                            'deduction_amount' => $deductionAmount,
                            'balance_actuelle' => $ancienneBalance,
                        ]);
                        throw new \Exception("Impossible de déduire la balance. Aucune ligne n'a été modifiée en base de données.");
                    }

                    Log::info('=== MISE À JOUR DIRECTE DE LA BALANCE ===', [
                        'admin_id' => $admin->id,
                        'rows_affected' => $rowsAffected,
                        'deduction_amount' => $deductionAmount,
                        'timestamp' => now()->toIso8601String(),
                    ]);

                    // Mettre à jour le statut de la réservation
                    $reservation->update(['statut' => $nouveauStatut]);

                    // Vérifier la balance juste avant le commit
                    $balanceAvantCommit = DB::table('admins')->where('id', $admin->id)->value('balance');

                    Log::info('=== AVANT COMMIT ===', [
                        'admin_id' => $admin->id,
                        'balance_avant_commit' => $balanceAvantCommit,
                        'expected_balance' => $ancienneBalance - $deductionAmount,
                        'deduction_amount' => $deductionAmount,
                    ]);

                    // Commit la transaction
                    DB::commit();

                    Log::info('=== APRÈS COMMIT ===', [
                        'admin_id' => $admin->id,
                        'transaction_committed' => true,
                    ]);

                    // Vérifier la balance directement depuis la base de données
                    $balanceFromDb = DB::table('admins')->where('id', $admin->id)->value('balance');

                    // Recharger l'admin pour avoir la nouvelle balance
                    $admin->refresh();
                    $nouvelleBalance = floatval($admin->balance);

                    Log::info('=== VÉRIFICATION BALANCE APRÈS DÉDUCTION ===', [
                        'admin_id' => $admin->id,
                        'balance_from_db_direct' => $balanceFromDb,
                        'balance_from_model' => $admin->balance,
                        'nouvelle_balance_floatval' => $nouvelleBalance,
                        'ancienne_balance' => $ancienneBalance,
                        'deduction_amount' => $deductionAmount,
                        'expected_balance' => $ancienneBalance - $deductionAmount,
                        'timestamp' => now()->toIso8601String(),
                    ]);

                    Log::info('=== BALANCE DÉDUITE - RÉSERVATION CONFIRMÉE ===', [
                        'reservation_id' => $reservation->id,
                        'admin_id' => $admin->id,
                        'objet_id' => $reservation->objet_id,
                        'objet_nom' => $reservation->objet->nom,
                        'prix_location' => $prixLocation,
                        'deduction_percent' => $deductionPercent,
                        'deduction_amount' => $deductionAmount,
                        'ancienne_balance' => $ancienneBalance,
                        'nouvelle_balance' => $nouvelleBalance,
                        'balance_apres_refresh' => $admin->balance,
                        'timestamp' => now()->toIso8601String(),
                    ]);

                    // Envoi des emails au client et au propriétaire
                    $this->sendReservationConfirmationEmails($reservation);

                    return back()->with('success', 'Réservation confirmée. ' . number_format($deductionAmount, 0, ',', ' ') . ' FCFA (' . $deductionPercent . '% du prix de location) ont été déduits de votre balance.');

                } catch (\Exception $e) {
                    // Rollback en cas d'erreur
                    DB::rollBack();
                    throw $e;
                }
            } catch (\Exception $e) {
                Log::error('=== ERREUR LORS DE LA DÉDUCTION ===', [
                    'reservation_id' => $reservation->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'timestamp' => now()->toIso8601String(),
                ]);

                return back()->with('error', $e->getMessage() . ' Veuillez recharger votre balance pour confirmer cette réservation.');
            }
        } else {
            // Mise à jour normale du statut
            $reservation->update($validated);
            return back()->with('success', 'Statut de la réservation mis à jour avec succès.');
        }
    }

    /**
     * Le loueur confirme avoir reçu l'objet intact (modèle 2 : déclenche la restitution de la caution au client)
     */
    public function confirmerReception(Reservation $reservation)
    {
        $reservation->load('objet.admin');
        if ((int) $reservation->objet->admin_id !== (int) auth('admin')->id()) {
            abort(403);
        }
        if ($reservation->loueur_confirme_reception) {
            return back()->with('info', 'Réception déjà confirmée.');
        }
        $reservation->update(['loueur_confirme_reception' => true]);
        return back()->with('success', 'Réception confirmée. La caution sera restituée au client.');
    }

    /**
     * Le propriétaire clôture la réservation si le client n'a pas clôturé (24h après date_fin)
     */
    public function cloturerParProprietaire(Reservation $reservation)
    {
        $reservation->load('objet.admin');
        if ((int) $reservation->objet->admin_id !== (int) auth('admin')->id()) {
            abort(403);
        }
        if ($reservation->cloturee_at) {
            return back()->with('info', 'Réservation déjà clôturée.');
        }
        $dateFinPlus24h = $reservation->date_fin->copy()->addHours(24);
        if (now()->lt($dateFinPlus24h)) {
            return back()->with('error', 'Vous ne pouvez clôturer qu\'à partir de 24h après la date de fin (' . $dateFinPlus24h->format('d/m/Y H:i') . ').');
        }

        $reservation->update(['cloturee_at' => now()]);

        $admin = $reservation->objet->admin;
        if ($admin->modele_economique === 'paiement_client' && $reservation->paye && !$reservation->reversement_loueur_at) {
            $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
            $montantLocation = (float) $reservation->objet->prix_location * $jours;
            $commission = \App\Helpers\SettingHelper::calculerCommissionModel2($montantLocation);
            $montantLoueur = $montantLocation - $commission;
            $admin->increment('balance_paiement_client', $montantLoueur);
            $reservation->update(['reversement_loueur_at' => now()]);
        }

        return back()->with('success', 'Réservation clôturée.');
    }

    /**
     * Vérifier le statut du paiement client (mode paiement_client) auprès de Jeko.
     * But : mettre à jour `transactions` + `reservations.paye` pour débloquer les contacts.
     */
    public function verifierPaiementClient(Reservation $reservation)
    {
        $reservation->load(['objet.admin']);
        if ((int) $reservation->objet->admin_id !== (int) auth('admin')->id()) {
            abort(403);
        }

        if (($reservation->objet->admin->modele_economique ?? null) !== 'paiement_client') {
            return back()->with('info', 'Cette réservation n\'est pas en mode Paiement client.');
        }

        // Trouver la transaction de paiement du client liée à la réservation
        $transaction = Transaction::where('reservation_id', $reservation->id)
            ->where('type', 'paiement_reservation')
            ->latest('created_at')
            ->first();

        if (!$transaction) {
            return back()->with('error', 'Aucune transaction de paiement client trouvée pour cette réservation.');
        }

        if (!$transaction->jeko_payment_id) {
            return back()->with('error', 'Cette transaction n\'a pas d\'ID Jeko (impossible de vérifier).');
        }

        $jekoService = new JekoPaymentService();
        $paymentStatus = $jekoService->checkPaymentStatus($transaction->jeko_payment_id);

        if (!$paymentStatus) {
            return back()->with('error', 'Impossible de récupérer le statut auprès de Jeko.');
        }

        $statusFromJeko = strtolower((string) ($paymentStatus['status'] ?? $paymentStatus['transaction']['status'] ?? ''));
        $statusMap = [
            'completed' => 'completed',
            'success' => 'completed',
            'paid' => 'completed',
            'failed' => 'failed',
            'error' => 'failed',
            'cancelled' => 'failed',
            'canceled' => 'failed',
            'pending' => 'pending',
            'processing' => 'pending',
        ];
        $mappedStatus = $statusMap[$statusFromJeko] ?? $transaction->status;

        $transaction->update([
            'status' => $mappedStatus,
            'jeko_response' => array_merge($transaction->jeko_response ?? [], $paymentStatus),
            'completed_at' => $mappedStatus === 'completed' ? ($transaction->completed_at ?? now()) : $transaction->completed_at,
        ]);

        $message = 'Statut paiement client mis à jour : ' . ucfirst($mappedStatus) . '.';

        if ($mappedStatus === 'completed') {
            $reservation->update(['paye' => true]);

            // Créditer la balance paiement client + reversement au loueur si nécessaire
            if (!$reservation->reversement_loueur_at) {
                $reservation->load('objet.admin');
                $admin = $reservation->objet->admin;
                $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
                $montantLocation = (float) $reservation->objet->prix_location * $jours;
                $commission = \App\Helpers\SettingHelper::calculerCommissionModel2($montantLocation);
                $montantLoueur = $montantLocation - $commission;

                $admin->increment('balance_paiement_client', $montantLoueur);
                $reservation->update(['reversement_loueur_at' => now()]);
            }
            $message = 'Paiement client confirmé (Jeko). Contacts débloqués.';
        }

        return back()->with('success', $message);
    }

    /**
     * Confirmation réservation modèle 2 : créer lien Jeko, envoyer email, pas de débit balance.
     */
    protected function confirmerReservationModele2(
        Reservation $reservation,
        $admin,
        $objet,
        float $montantLocation,
        float $caution,
        float $montantTotal,
        int $jours
    ) {
        $paymentMethod = strtolower((string) ($reservation->payment_method ?? 'wave'));
        if (empty($paymentMethod)) {
            $paymentMethod = 'wave';
        }

        // Sécurité: si le super admin a désactivé ce moyen de paiement entre-temps,
        // on bascule sur wave (au lieu de générer un lien invalide).
        $isPaymentMethodActive = PaymentOperator::query()
            ->where('actif', true)
            ->whereRaw('LOWER(code) = ?', [$paymentMethod])
            ->exists();

        if (!$isPaymentMethodActive) {
            $paymentMethod = 'wave';
        }

        $reference = 'RES-' . $reservation->id . '-' . Str::random(8);
        $delaiJours = \App\Helpers\SettingHelper::getDelaiPaiementJours();
        $dateLimite = now()->addDays($delaiJours);

        $transaction = Transaction::create([
            'admin_id' => $admin->id,
            'reservation_id' => $reservation->id,
            'type' => 'paiement_reservation',
            'reference' => $reference,
            'amount' => $montantTotal,
            'montant_caution' => $caution > 0 ? $caution : null,
            'currency' => 'XOF',
            'payment_method' => $paymentMethod,
            'status' => 'pending',
        ]);

        $jekoService = new JekoPaymentService();
        $successUrl = route('public.reservation.payment.success') . '?reference=' . $reference;
        $errorUrl = route('public.reservation.payment.error') . '?reference=' . $reference;

        $paymentRequest = $jekoService->createPaymentRequest(
            (float) $montantTotal,
            $reference,
            $paymentMethod,
            $successUrl,
            $errorUrl
        );

        if (!$paymentRequest || empty($paymentRequest['redirectUrl'])) {
            $transaction->update(['status' => 'failed']);
            return back()->with('error', 'Impossible de générer le lien de paiement. Réessayez plus tard.');
        }

        $reservation->update([
            'statut' => 'confirmee',
            'date_limite_paiement' => $dateLimite,
            'lien_paiement_jeko' => $paymentRequest['redirectUrl'],
            'reference_paiement_jeko' => $paymentRequest['id'] ?? $reference,
        ]);
        $transaction->update([
            'jeko_payment_id' => $paymentRequest['id'] ?? null,
            'jeko_response' => $paymentRequest,
        ]);

        $this->sendReservationConfirmationWithPaymentLinkEmails($reservation, $jours, $montantTotal, $dateLimite);

        return back()->with('success', 'Réservation confirmée. Un email avec le lien de paiement a été envoyé au client. Délai : ' . $delaiJours . ' jours.');
    }

    /**
     * Envoie un email au client (avec lien paiement) et au propriétaire – modèle 2.
     */
    protected function sendReservationConfirmationWithPaymentLinkEmails(
        Reservation $reservation,
        int $jours,
        float $montantTotal,
        $dateLimite
    ): void {
        $reservation->load(['objet.admin', 'user']);
        $objet = $reservation->objet;
        $proprietaire = $objet->admin;
        $periode = $reservation->date_debut->format('d/m/Y') . ' – ' . $reservation->date_fin->format('d/m/Y');
        $clientNom = trim($reservation->nom . ' ' . $reservation->prenoms) ?: 'Client';
        $proprietaireNom = trim($proprietaire->nom . ' ' . $proprietaire->prenoms) ?: 'Propriétaire';
        $montantFormate = number_format($montantTotal, 0, ',', ' ') . ' FCFA';
        $dateLimiteStr = $dateLimite->format('d/m/Y à H:i');

        $lienPaiement = $reservation->lien_paiement_jeko;
        $clientEmail = $reservation->email ?: ($reservation->user?->email ?? null);

        if (empty($lienPaiement)) {
            Log::error('Email modèle 2: lien de paiement vide', ['reservation_id' => $reservation->id]);
            return;
        }

        if (empty($clientEmail)) {
            Log::error('Email modèle 2: email client vide', ['reservation_id' => $reservation->id]);
            return;
        }

        $mailjet = new MailjetService();
        $subjectClient = 'Paiement requis – Réservation confirmée – ' . $objet->nom;
        $htmlClient = '<p>Bonjour <strong>' . e($clientNom) . '</strong>,</p>'
            . '<p>Votre réservation a été <strong>confirmée</strong>.</p>'
            . '<ul><li><strong>Objet :</strong> ' . e($objet->nom) . '</li>'
            . '<li><strong>Période :</strong> ' . e($periode) . ' (' . $jours . ' jour(s))</li>'
            . '<li><strong>Montant à régler :</strong> ' . e($montantFormate) . '</li>'
            . '<li><strong>Date limite de paiement :</strong> ' . e($dateLimiteStr) . '</li></ul>'
            . '<p><a href="' . e($lienPaiement) . '" style="display:inline-block;padding:12px 24px;background:#d71514;color:white;text-decoration:none;border-radius:8px;font-weight:600;">Payer maintenant</a></p>'
            . '<p style="margin-top:1em;color:#6b7280;font-size:0.9em;">Si le bouton ne fonctionne pas, cliquez ou copiez ce lien dans votre navigateur :<br><a href="' . e($lienPaiement) . '" style="word-break:break-all;color:#d71514;">' . e($lienPaiement) . '</a></p>'
            . '<p>Cordialement,<br>L\'équipe Toute Location</p>';
        $textClient = "Bonjour {$clientNom},\n\nVotre réservation a été confirmée.\nObjet : {$objet->nom}\nPériode : {$periode}\nMontant : {$montantFormate}\nDate limite : {$dateLimiteStr}\n\nPayer : {$lienPaiement}\n\nCordialement,\nL'équipe Toute Location";

        try {
            $result = $mailjet->sendEmail($clientEmail, $clientNom, $subjectClient, $textClient, $htmlClient);
            if (empty($result['success'])) {
                Log::warning('Email confirmation modèle 2 client non envoyé (Mailjet)', [
                    'reservation_id' => $reservation->id,
                    'client_email' => $clientEmail,
                    'message' => $result['message'] ?? 'Erreur inconnue',
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Email confirmation modèle 2 client échoué', ['reservation_id' => $reservation->id, 'error' => $e->getMessage()]);
        }

        $subjectProprio = 'Réservation confirmée – ' . $objet->nom . ' – ' . $clientNom;
        $htmlProprio = '<p>Bonjour <strong>' . e($proprietaireNom) . '</strong>,</p>'
            . '<p>Une réservation a été confirmée pour votre objet. Le client a reçu un lien de paiement.</p>'
            . '<ul><li><strong>Objet :</strong> ' . e($objet->nom) . '</li>'
            . '<li><strong>Client :</strong> ' . e($clientNom) . '</li>'
            . '<li><strong>Email :</strong> ' . e($reservation->email) . '</li>'
            . '<li><strong>Téléphone :</strong> ' . e($reservation->telephone ?? '—') . '</li>'
            . '<li><strong>Montant :</strong> ' . e($montantFormate) . '</li></ul>'
            . '<p>Cordialement,<br>L\'équipe Toute Location</p>';
        $textProprio = "Bonjour {$proprietaireNom},\n\nRéservation confirmée. Lien de paiement envoyé au client.\n\nObjet : {$objet->nom}\nClient : {$clientNom}\nMontant : {$montantFormate}\n\nCordialement,\nL'équipe Toute Location";

        try {
            $mailjet->sendEmail($proprietaire->email, $proprietaireNom, $subjectProprio, $textProprio, $htmlProprio);
        } catch (\Throwable $e) {
            Log::warning('Email confirmation modèle 2 propriétaire échoué', ['reservation_id' => $reservation->id, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Envoie un email au client et au propriétaire lors de la confirmation d'une réservation (modèle 1).
     */
    protected function sendReservationConfirmationEmails(Reservation $reservation): void
    {
        $reservation->load('objet.admin');
        $objet = $reservation->objet;
        $proprietaire = $objet->admin;
        $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
        $montantTotal = number_format($objet->prix_location * $jours, 0, ',', ' ') . ' FCFA';
        $periode = $reservation->date_debut->format('d/m/Y') . ' – ' . $reservation->date_fin->format('d/m/Y');

        $clientNom = trim($reservation->nom . ' ' . $reservation->prenoms) ?: 'Client';
        $proprietaireNom = trim($proprietaire->nom . ' ' . $proprietaire->prenoms) ?: 'Propriétaire';

        $mailjet = new MailjetService();

        // Email au client
        $subjectClient = 'Réservation confirmée – ' . $objet->nom;
        $textClient = "Bonjour {$clientNom},\n\nVotre réservation a été confirmée.\n\nObjet : {$objet->nom}\nPériode : {$periode} ({$jours} jour(s))\nMontant total : {$montantTotal}\n\nVous pouvez contacter le propriétaire pour convenir de la remise de l'objet.\n\nCordialement,\nL'équipe Toute Location";
        $htmlClient = '<p>Bonjour <strong>' . e($clientNom) . '</strong>,</p>'
            . '<p>Votre réservation a été <strong>confirmée</strong>.</p>'
            . '<ul><li><strong>Objet :</strong> ' . e($objet->nom) . '</li>'
            . '<li><strong>Période :</strong> ' . e($periode) . ' (' . $jours . ' jour(s))</li>'
            . '<li><strong>Montant total :</strong> ' . e($montantTotal) . '</li></ul>'
            . '<p>Vous pouvez contacter le propriétaire pour convenir de la remise de l\'objet.</p>'
            . '<p>Cordialement,<br>L\'équipe Toute Location</p>';

        try {
            $mailjet->sendEmail(
                $reservation->email,
                $clientNom,
                $subjectClient,
                $textClient,
                $htmlClient
            );
        } catch (\Throwable $e) {
            Log::warning('Envoi email confirmation réservation au client échoué', [
                'reservation_id' => $reservation->id,
                'email' => $reservation->email,
                'error' => $e->getMessage(),
            ]);
        }

        // Email au propriétaire
        $subjectProprio = 'Réservation confirmée – ' . $objet->nom . ' – ' . $clientNom;
        $textProprio = "Bonjour {$proprietaireNom},\n\nUne réservation a été confirmée pour votre objet.\n\nObjet : {$objet->nom}\nClient : {$clientNom}\nEmail : {$reservation->email}\nTéléphone : {$reservation->telephone}\nPériode : {$periode} ({$jours} jour(s))\nMontant total : {$montantTotal}\n\nCordialement,\nL'équipe Toute Location";
        $htmlProprio = '<p>Bonjour <strong>' . e($proprietaireNom) . '</strong>,</p>'
            . '<p>Une réservation a été <strong>confirmée</strong> pour votre objet.</p>'
            . '<ul><li><strong>Objet :</strong> ' . e($objet->nom) . '</li>'
            . '<li><strong>Client :</strong> ' . e($clientNom) . '</li>'
            . '<li><strong>Email :</strong> ' . e($reservation->email) . '</li>'
            . '<li><strong>Téléphone :</strong> ' . e($reservation->telephone ?? '—') . '</li>'
            . '<li><strong>Période :</strong> ' . e($periode) . ' (' . $jours . ' jour(s))</li>'
            . '<li><strong>Montant total :</strong> ' . e($montantTotal) . '</li></ul>'
            . '<p>Cordialement,<br>L\'équipe Toute Location</p>';

        try {
            $mailjet->sendEmail(
                $proprietaire->email,
                $proprietaireNom,
                $subjectProprio,
                $textProprio,
                $htmlProprio
            );
        } catch (\Throwable $e) {
            Log::warning('Envoi email confirmation réservation au propriétaire échoué', [
                'reservation_id' => $reservation->id,
                'email' => $proprietaire->email,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
