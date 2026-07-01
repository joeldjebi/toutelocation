<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use App\Models\PaymentOperator;
use App\Models\Reservation;
use App\Models\Facture;
use App\Models\Transaction;
use App\Services\JekoPaymentService;
use App\Services\MailjetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProprietaireController extends Controller
{
    protected function adminId()
    {
        return auth()->user()->admin->id;
    }

    /**
     * Dashboard propriétaire (dans l'espace client)
     */
    public function dashboard()
    {
        $adminId = $this->adminId();

        $statsObjets = [
            'total' => Objet::where('admin_id', $adminId)->count(),
            'disponibles' => Objet::where('admin_id', $adminId)->where('disponible', true)->count(),
        ];

        $statsReservations = [
            'total' => Reservation::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))->count(),
            'en_attente' => Reservation::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))->where('statut', 'en_attente')->count(),
            'confirmees' => Reservation::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))->where('statut', 'confirmee')->count(),
        ];

        $reservationsRecentes = Reservation::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))
            ->with(['objet.categorie', 'user', 'admin'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('public.proprietaire.dashboard', compact(
            'statsObjets',
            'statsReservations',
            'reservationsRecentes'
        ));
    }

    /**
     * Liste des demandes de location (reçues + envoyées par ce client en tant que propriétaire)
     */
    public function reservationsIndex(Request $request)
    {
        $adminId = $this->adminId();

        $query = Reservation::with(['objet.categorie', 'objet.admin', 'user', 'admin', 'avis'])
            ->where(function ($q) use ($adminId) {
                $q->whereHas('objet', fn($q2) => $q2->where('admin_id', $adminId))
                  ->orWhere('admin_id', $adminId);
            });

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('objet_id')) {
            $query->where('objet_id', $request->objet_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('nom', 'like', '%' . $search . '%')
                ->orWhere('prenoms', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%'));
        }

        $reservations = $query->latest('created_at')->get();
        $groupedReservations = $reservations->groupBy(fn($r) => $r->groupe_reservation_id ?? 'single_' . $r->id);

        $currentPage = $request->get('page', 1);
        $perPage = 15;
        $items = $groupedReservations->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $groupedReservations->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $objets = Objet::where('admin_id', $adminId)->orderBy('nom')->get();

        return view('public.proprietaire.reservations.index', [
            'groupedReservations' => $items,
            'reservations' => $paginator,
            'objets' => $objets,
        ]);
    }

    /**
     * Détail d'une demande de location (nouvelle page)
     */
    public function reservationShow(Reservation $reservation)
    {
        $adminId = $this->adminId();
        $reservation->load(['objet.categorie', 'objet.admin', 'avis']);

        if ((int) $reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }

        return view('public.proprietaire.reservations.show', compact('reservation'));
    }

    /**
     * Mise à jour du statut d'une réservation
     */
    public function reservationsUpdateStatut(Request $request, Reservation $reservation)
    {
        $adminId = $this->adminId();
        $reservation->load('objet');

        if ((int) $reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }

        $validated = $request->validate(['statut' => 'required|in:en_attente,confirmee,annulee']);

        $ancienStatut = $reservation->statut;
        $nouveauStatut = $validated['statut'];

        if ($nouveauStatut === 'confirmee' && $ancienStatut !== 'confirmee') {
            $reservation->load('objet.admin');
            $objet = $reservation->objet;
            $admin = $objet->admin;
            $prixLocation = (float) $objet->prix_location;
            $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
            $montantLocation = $prixLocation * $jours;
            $caution = (float) ($objet->prix_caution ?? 0);
            $montantTotal = $montantLocation + $caution;

            if ($admin->modele_economique === 'paiement_client') {
                $reference = 'RES-' . $reservation->id . '-' . Str::random(8);
                $delaiJours = \App\Helpers\SettingHelper::getDelaiPaiementJours();
                $dateLimite = now()->addDays($delaiJours);

                // Moyen de paiement choisi par le client au moment de la demande (modele 2).
                $paymentMethod = strtolower((string) ($reservation->payment_method ?? 'wave'));
                if (empty($paymentMethod)) {
                    $paymentMethod = 'wave';
                }
                $activePaymentMethods = PaymentOperator::query()
                    ->where('actif', true)
                    ->pluck('code')
                    ->map(fn ($c) => strtolower((string) $c))
                    ->all();
                if (!in_array($paymentMethod, $activePaymentMethods, true)) {
                    $paymentMethod = 'wave';
                }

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
                $paymentRequest = $jekoService->createPaymentRequest((float) $montantTotal, $reference, $paymentMethod, $successUrl, $errorUrl);

                if (!$paymentRequest || empty($paymentRequest['redirectUrl'])) {
                    $transaction->update(['status' => 'failed']);
                    return redirect()->back()->with('error', 'Impossible de générer le lien de paiement.');
                }

                $reservation->update([
                    'statut' => 'confirmee',
                    'date_limite_paiement' => $dateLimite,
                    'lien_paiement_jeko' => $paymentRequest['redirectUrl'],
                    'reference_paiement_jeko' => $paymentRequest['id'] ?? $reference,
                ]);
                $transaction->update(['jeko_payment_id' => $paymentRequest['id'] ?? null, 'jeko_response' => $paymentRequest]);

                $this->sendPaymentLinkEmails($reservation, $jours, $montantTotal, $dateLimite);
                return redirect()->back()->with('success', 'Réservation confirmée. Lien de paiement envoyé au client (délai : ' . $delaiJours . ' j.).');
            }

            $deductionPercent = \App\Helpers\SettingHelper::getReservationDeductionPercent();
            $deductionAmount = round(($prixLocation * $deductionPercent) / 100, 2);
            $admin->refresh();
            $ancienneBalance = (float) $admin->balance;
            if ($ancienneBalance >= $deductionAmount) {
                $admin->decrement('balance', $deductionAmount);
            }
        }

        $reservation->update(['statut' => $nouveauStatut]);

        if ($nouveauStatut === 'confirmee' && $admin->modele_economique !== 'paiement_client') {
            $this->sendReservationConfirmeeClientEmail($reservation);
        }
        if ($nouveauStatut === 'annulee') {
            $this->sendReservationAnnuleeClientEmail($reservation);
        }

        return redirect()->back()->with('success', 'Statut mis à jour.');
    }

    /**
     * Le loueur confirme avoir reçu l'objet intact (modèle 2 : déclenche la restitution de la caution au client)
     */
    public function confirmerReception(Reservation $reservation)
    {
        $adminId = $this->adminId();
        $reservation->load('objet.admin');
        if ((int) $reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }
        if ($reservation->loueur_confirme_reception) {
            return redirect()->back()->with('info', 'Réception déjà confirmée.');
        }
        $reservation->update(['loueur_confirme_reception' => true]);
        return redirect()->back()->with('success', 'Réception confirmée. La caution sera restituée au client.');
    }

    /**
     * Le propriétaire clôture la réservation si le client n'a pas clôturé (24h après date_fin)
     */
    public function cloturerParProprietaire(Reservation $reservation)
    {
        $adminId = $this->adminId();
        $reservation->load('objet.admin');
        if ((int) $reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }
        if ($reservation->cloturee_at) {
            return redirect()->back()->with('info', 'Réservation déjà clôturée.');
        }
        $dateFinPlus24h = $reservation->date_fin->copy()->addHours(24);
        if (now()->lt($dateFinPlus24h)) {
            return redirect()->back()->with('error', 'Vous ne pouvez clôturer qu\'à partir de 24h après la date de fin (' . $dateFinPlus24h->format('d/m/Y H:i') . ').');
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

        return redirect()->back()->with('success', 'Réservation clôturée.');
    }

    protected function sendPaymentLinkEmails(Reservation $reservation, int $jours, float $montantTotal, $dateLimite): void
    {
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
            Log::warning('Email paiement client: lien vide', ['reservation_id' => $reservation->id]);
            return;
        }
        if (empty($clientEmail)) {
            Log::warning('Email paiement client: email vide', ['reservation_id' => $reservation->id]);
            return;
        }

        $mailjet = new MailjetService();
        try {
            $result = $mailjet->sendEmail(
                $clientEmail,
                $clientNom,
                'Paiement requis – Réservation confirmée – ' . $objet->nom,
                "Bonjour {$clientNom},\n\nRéservation confirmée.\nObjet : {$objet->nom}\nMontant : {$montantFormate}\nDate limite : {$dateLimiteStr}\n\nPayer : {$lienPaiement}",
                '<p>Bonjour <strong>' . e($clientNom) . '</strong>,</p><p>Réservation confirmée. Montant : ' . e($montantFormate) . '. Date limite : ' . e($dateLimiteStr) . '.</p><p><a href="' . e($lienPaiement) . '" style="padding:12px 24px;background:#d71514;color:white;text-decoration:none;border-radius:8px;">Payer maintenant</a></p><p style="margin-top:1em;color:#6b7280;font-size:0.9em;">Si le bouton ne fonctionne pas, cliquez ou copiez ce lien :<br><a href="' . e($lienPaiement) . '" style="word-break:break-all;color:#d71514;">' . e($lienPaiement) . '</a></p><p>Cordialement,<br>L\'équipe Toute Location</p>'
            );
            if (empty($result['success'])) {
                Log::warning('Email paiement client non envoyé', ['reservation_id' => $reservation->id, 'message' => $result['message'] ?? '']);
            }
        } catch (\Throwable $e) {
            Log::warning('Email paiement client échoué', ['reservation_id' => $reservation->id, 'error' => $e->getMessage()]);
        }
        try {
            $mailjet->sendEmail(
                $proprietaire->email,
                $proprietaireNom,
                'Réservation confirmée – ' . $objet->nom . ' – ' . $clientNom,
                "Réservation confirmée. Lien de paiement envoyé au client. Montant : {$montantFormate}",
                '<p>Réservation confirmée. Lien de paiement envoyé au client.</p><p>Client : ' . e($clientNom) . ' | Montant : ' . e($montantFormate) . '</p><p>Cordialement,<br>L\'équipe Toute Location</p>'
            );
        } catch (\Throwable $e) {
            Log::warning('Email propriétaire modèle 2 échoué', ['reservation_id' => $reservation->id]);
        }
    }

    /**
     * Email au client : réservation confirmée (modèle 1 – commission prépayée, pas de lien Jeko).
     */
    protected function sendReservationConfirmeeClientEmail(Reservation $reservation): void
    {
        $reservation->load('objet');
        $objet = $reservation->objet;
        $clientNom = trim($reservation->nom . ' ' . $reservation->prenoms) ?: 'Client';
        $clientEmail = $reservation->email ?: ($reservation->user?->email ?? null);
        if (empty($clientEmail)) {
            Log::warning('Email confirmation client (modèle 1): email vide', ['reservation_id' => $reservation->id]);
            return;
        }
        $periode = $reservation->date_debut->format('d/m/Y') . ' – ' . $reservation->date_fin->format('d/m/Y');
        $montantTotal = $reservation->objet->prix_location * ($reservation->date_debut->diffInDays($reservation->date_fin) + 1) + (float) ($reservation->objet->prix_caution ?? 0);
        $montantFormate = number_format($montantTotal, 0, ',', ' ') . ' FCFA';

        $mailjet = new MailjetService();
        try {
            $mailjet->sendEmail(
                $clientEmail,
                $clientNom,
                'Réservation confirmée – ' . $objet->nom,
                "Bonjour {$clientNom},\n\nVotre demande de réservation a été confirmée par le propriétaire.\n\nObjet : {$objet->nom}\nPériode : {$periode}\nMontant : {$montantFormate}\n\nPrenez contact avec le propriétaire pour finaliser le paiement et la remise de l'objet.\n\nCordialement,\nL'équipe Toute Location",
                '<p>Bonjour <strong>' . e($clientNom) . '</strong>,</p><p>Votre demande de réservation a été <strong>confirmée</strong> par le propriétaire.</p><p><strong>Objet :</strong> ' . e($objet->nom) . '<br><strong>Période :</strong> ' . e($periode) . '<br><strong>Montant :</strong> ' . e($montantFormate) . '</p><p>Prenez contact avec le propriétaire pour finaliser le paiement et la remise de l\'objet.</p><p>Cordialement,<br>L\'équipe Toute Location</p>'
            );
        } catch (\Throwable $e) {
            Log::warning('Email confirmation client (modèle 1) échoué', ['reservation_id' => $reservation->id, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Email au client : demande de réservation annulée par le propriétaire.
     */
    protected function sendReservationAnnuleeClientEmail(Reservation $reservation): void
    {
        $reservation->load('objet');
        $objet = $reservation->objet;
        $clientNom = trim($reservation->nom . ' ' . $reservation->prenoms) ?: 'Client';
        $clientEmail = $reservation->email ?: ($reservation->user?->email ?? null);
        if (empty($clientEmail)) {
            Log::warning('Email annulation client: email vide', ['reservation_id' => $reservation->id]);
            return;
        }
        $periode = $reservation->date_debut->format('d/m/Y') . ' – ' . $reservation->date_fin->format('d/m/Y');

        $mailjet = new MailjetService();
        try {
            $mailjet->sendEmail(
                $clientEmail,
                $clientNom,
                'Demande de réservation annulée – ' . $objet->nom,
                "Bonjour {$clientNom},\n\nLe propriétaire a annulé votre demande de réservation.\n\nObjet : {$objet->nom}\nPériode : {$periode}\n\nVous pouvez effectuer une nouvelle réservation sur notre plateforme.\n\nCordialement,\nL'équipe Toute Location",
                '<p>Bonjour <strong>' . e($clientNom) . '</strong>,</p><p>Le propriétaire a <strong>annulé</strong> votre demande de réservation.</p><p><strong>Objet :</strong> ' . e($objet->nom) . '<br><strong>Période :</strong> ' . e($periode) . '</p><p>Vous pouvez effectuer une nouvelle réservation sur notre plateforme.</p><p>Cordialement,<br>L\'équipe Toute Location</p>'
            );
        } catch (\Throwable $e) {
            Log::warning('Email annulation client échoué', ['reservation_id' => $reservation->id, 'error' => $e->getMessage()]);
        }
    }
}
