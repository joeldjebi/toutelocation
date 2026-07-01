<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use App\Models\Objet;
use App\Models\Reservation;
use App\Models\Facture;
use App\Models\Litige;
use App\Models\Avis;
use App\Models\Categorie;
use App\Models\Transaction;
use App\Models\ReversementOperation;
use App\Services\JekoPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuperAdminController extends Controller
{
    /**
     * Affiche le dashboard principal du super admin
     */
    public function dashboard()
    {
        // Statistiques globales - Utilisateurs
        $statsUsers = [
            'total' => User::count(),
            'actifs' => User::whereNotNull('email_verified_at')->count(),
            'nouveaux_mois' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        // Statistiques globales - Admins (Loueurs)
        $statsAdmins = [
            'total' => Admin::count(),
            'actifs' => Admin::where('is_super_admin', false)->count(),
            'nouveaux_mois' => Admin::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->where('is_super_admin', false)
                ->count(),
            'total_balance' => Admin::where('is_super_admin', false)->sum('balance'),
        ];

        // Statistiques globales - Objets
        $statsObjets = [
            'total' => Objet::count(),
            'disponibles' => Objet::where('disponible', true)->count(),
            'indisponibles' => Objet::where('disponible', false)->count(),
            'nouveaux_mois' => Objet::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        // Statistiques globales - Réservations
        $statsReservations = [
            'total' => Reservation::count(),
            'en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'confirmees' => Reservation::where('statut', 'confirmee')->count(),
            'annulees' => Reservation::where('statut', 'annulee')->count(),
            'terminees' => Reservation::where('statut', 'terminee')->count(),
            'nouveaux_mois' => Reservation::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        // Statistiques globales - Factures
        $statsFactures = [
            'total' => Facture::count(),
            'payees' => Facture::where('statut', 'payee')->count(),
            'en_attente' => Facture::where('statut', 'en_attente')->count(),
            'montant_total' => Facture::where('statut', 'payee')->sum('montant_total'),
            'montant_mois' => Facture::where('statut', 'payee')
                ->whereMonth('date_paiement', now()->month)
                ->whereYear('date_paiement', now()->year)
                ->sum('montant_total'),
            'montant_mois_precedent' => Facture::where('statut', 'payee')
                ->whereMonth('date_paiement', now()->subMonth()->month)
                ->whereYear('date_paiement', now()->subMonth()->year)
                ->sum('montant_total'),
        ];

        // Statistiques globales - Litiges
        $statsLitiges = [
            'total' => Litige::count(),
            'ouverts' => Litige::where('statut', 'ouvert')->count(),
            'en_cours' => Litige::where('statut', 'en_cours')->count(),
            'resolus' => Litige::where('statut', 'resolu')->count(),
            'urgents' => Litige::where('priorite', 'urgente')
                ->whereIn('statut', ['ouvert', 'en_cours'])
                ->count(),
        ];

        // Statistiques globales - Avis
        $statsAvis = [
            'total' => Avis::count(),
            'approuves' => Avis::where('approuve', true)->count(),
            'en_attente' => Avis::where('approuve', false)->count(),
            'note_moyenne' => round(Avis::where('approuve', true)->avg('note') ?? 0, 1),
        ];

        // Évolution des réservations (7 derniers jours)
        $reservations7Jours = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $reservations7Jours[] = [
                'date' => $date->format('d/m'),
                'count' => Reservation::whereDate('created_at', $date->toDateString())->count(),
            ];
        }

        // Évolution des réservations (30 derniers jours)
        $reservations30Jours = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $reservations30Jours[] = [
                'date' => $date->format('d/m'),
                'count' => Reservation::whereDate('created_at', $date->toDateString())->count(),
            ];
        }

        // Évolution des revenus (7 derniers jours)
        $revenus7Jours = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenus7Jours[] = [
                'date' => $date->format('d/m'),
                'montant' => Facture::where('statut', 'payee')
                    ->whereDate('date_paiement', $date->toDateString())
                    ->sum('montant_total'),
            ];
        }

        // Répartition des objets par catégorie
        $objetsParCategorie = Categorie::withCount('objets')
            ->orderBy('objets_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($categorie) {
                return [
                    'nom' => $categorie->nom,
                    'count' => $categorie->objets_count,
                ];
            });

        // Top 5 loueurs (par nombre de réservations)
        $topLoueurs = Admin::where('is_super_admin', false)
            ->withCount('objets')
            ->limit(20)
            ->get()
            ->map(function ($admin) {
                $reservationsCount = Reservation::whereHas('objet', function ($q) use ($admin) {
                    $q->where('admin_id', $admin->id);
                })->where('statut', '!=', 'annulee')->count();

                return [
                    'id' => $admin->id,
                    'nom' => $admin->nom . ' ' . $admin->prenoms,
                    'structure' => $admin->nom_structure,
                    'reservations_count' => $reservationsCount,
                    'objets_count' => $admin->objets_count,
                    'balance' => $admin->balance,
                ];
            })
            ->sortByDesc('reservations_count')
            ->take(5)
            ->values();

        // Activités récentes - Dernières réservations
        $reservationsRecentes = Reservation::with(['objet.categorie', 'user', 'objet.admin'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Activités récentes - Derniers utilisateurs inscrits
        $usersRecents = User::latest('created_at')
            ->limit(10)
            ->get();

        // Activités récentes - Derniers objets ajoutés
        $objetsRecents = Objet::with(['categorie', 'admin'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Litiges urgents nécessitant une action
        $litigesUrgents = Litige::with(['user', 'reservation.objet.admin'])
            ->where('priorite', 'urgente')
            ->whereIn('statut', ['ouvert', 'en_cours'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Calcul de l'évolution des revenus
        $evolutionRevenus = 0;
        if ($statsFactures['montant_mois_precedent'] > 0) {
            $evolutionRevenus = (($statsFactures['montant_mois'] - $statsFactures['montant_mois_precedent']) / $statsFactures['montant_mois_precedent']) * 100;
        } elseif ($statsFactures['montant_mois'] > 0) {
            $evolutionRevenus = 100;
        }

        // Solde Jeko (wallet plateforme) - optionnel, ne bloque pas le dashboard
        $jekoBalance = (new JekoPaymentService())->getStoreBalance();

        // Reversements (virements) : stats et historique global
        $reversementsQuery = ReversementOperation::with(['reservation.objet.admin']);
        $statsReversements = [
            'total_count' => (clone $reversementsQuery)->count(),
            'total_montant' => (clone $reversementsQuery)->sum('montant'),
            'location_count' => (clone $reversementsQuery)->where('type', 'location')->count(),
            'location_montant' => (clone $reversementsQuery)->where('type', 'location')->sum('montant'),
            'caution_count' => (clone $reversementsQuery)->where('type', 'caution')->count(),
            'caution_montant' => (clone $reversementsQuery)->where('type', 'caution')->sum('montant'),
        ];
        $reversementsRecents = ReversementOperation::with(['reservation.objet.admin'])
            ->latest('created_at')
            ->limit(20)
            ->get();

        return view('super-admin.dashboard', compact(
            'statsUsers',
            'statsAdmins',
            'statsObjets',
            'statsReservations',
            'statsFactures',
            'statsLitiges',
            'statsAvis',
            'reservations7Jours',
            'reservations30Jours',
            'revenus7Jours',
            'objetsParCategorie',
            'topLoueurs',
            'reservationsRecentes',
            'usersRecents',
            'objetsRecents',
            'litigesUrgents',
            'evolutionRevenus',
            'jekoBalance',
            'statsReversements',
            'reversementsRecents'
        ));
    }

    /**
     * Page dédiée : historique et stats des reversements (tous loueurs).
     */
    public function reversementsIndex(Request $request)
    {
        $query = ReversementOperation::with(['reservation.objet.admin'])->latest('created_at');

        // Filtres
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('numero', 'like', "%{$search}%")
                    ->orWhere('jeko_transfer_id', 'like', "%{$search}%")
                    ->orWhere('operateur', 'like', "%{$search}%")
                    ->orWhereHas('reservation.objet', function ($q2) use ($search) {
                        $q2->where('nom', 'like', "%{$search}%");
                    })
                    ->orWhereHas('reservation.objet.admin', function ($q3) use ($search) {
                        $q3->where('nom_structure', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('operateur')) {
            $query->where('operateur', $request->operateur);
        }
        if ($request->filled('status')) {
            $status = strtolower((string) $request->status);
            $query->where(function ($q) use ($status) {
                $q->where('jeko_response->status', $status)
                    ->orWhere('jeko_response->transaction->status', $status);
            });
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $stats = [
            'total_count' => (clone $query)->count(),
            'total_montant' => ReversementOperation::sum('montant'),
            'location_count' => ReversementOperation::where('type', 'location')->count(),
            'location_montant' => ReversementOperation::where('type', 'location')->sum('montant'),
            'caution_count' => ReversementOperation::where('type', 'caution')->count(),
            'caution_montant' => ReversementOperation::where('type', 'caution')->sum('montant'),
        ];

        $reversements = $query->paginate(10)->withQueryString();

        $operateurs = ReversementOperation::query()
            ->select('operateur')
            ->whereNotNull('operateur')
            ->distinct()
            ->orderBy('operateur')
            ->pluck('operateur');

        return view('super-admin.reversements.index', compact('stats', 'reversements', 'operateurs'));
    }

    /**
     * Vérifier le statut d'un reversement auprès de Jeko (GET transfers/{id}) et mettre à jour jeko_response.
     */
    public function reversementCheckStatus(ReversementOperation $reversementOperation)
    {
        $paymentRequestId = $reversementOperation->jeko_transfer_id ?? $reversementOperation->jeko_response['id'] ?? null;

        if (!$paymentRequestId) {
            return redirect()->route('super-admin.reversements.index')
                ->with('error', 'Aucun ID de virement Jeko pour cette opération.');
        }

        $jeko = app(JekoPaymentService::class);
        // API Jeko: reversement => GET /transfers/{id}
        // Fallback sur payment_requests si un ancien identifiant a été enregistré.
        $response = $jeko->checkTransferStatus($paymentRequestId);
        if ($response === null || (($response['id'] ?? null) === 'transfer_not_found')) {
            $response = $jeko->checkPaymentStatus($paymentRequestId);
        }

        if ($response === null) {
            return redirect()->route('super-admin.reversements.index')
                ->with('error', 'Impossible de récupérer le statut auprès de Jeko (API ou demande non trouvée).');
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

            return redirect()->route('super-admin.reversements.index')
                ->with('success', $message);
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

        return redirect()->route('super-admin.reversements.index')
            ->with('error', $message);
    }
}
