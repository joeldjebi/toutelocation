<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use App\Models\Reservation;
use App\Models\Facture;
use App\Models\Litige;
use App\Models\Avis;
use App\Models\ReversementOperation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil de l'administration.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function dashboard()
    {
        $adminId = Auth::guard('admin')->id();

        // Statistiques des objets
        $statsObjets = [
            'total' => Objet::where('admin_id', $adminId)->count(),
            'disponibles' => Objet::where('admin_id', $adminId)->where('disponible', true)->count(),
            'indisponibles' => Objet::where('admin_id', $adminId)->where('disponible', false)->count(),
        ];

        // Statistiques des réservations
        $statsReservations = [
            'total' => Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->count(),
            'en_attente' => Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('statut', 'en_attente')->count(),
            'confirmees' => Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('statut', 'confirmee')->count(),
            'annulees' => Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('statut', 'annulee')->count(),
        ];

        // Statistiques des factures
        $statsFactures = [
            'total' => Facture::whereHas('reservation.objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->count(),
            'payees' => Facture::whereHas('reservation.objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('statut', 'payee')->count(),
            'en_attente' => Facture::whereHas('reservation.objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('statut', 'en_attente')->count(),
            'montant_total' => Facture::whereHas('reservation.objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('statut', 'payee')->sum('montant_total'),
        ];

        // Statistiques des litiges
        $statsLitiges = [
            'total' => Litige::where('admin_id', $adminId)->count(),
            'ouverts' => Litige::where('admin_id', $adminId)->where('statut', 'ouvert')->count(),
            'en_cours' => Litige::where('admin_id', $adminId)->where('statut', 'en_cours')->count(),
            'resolus' => Litige::where('admin_id', $adminId)->where('statut', 'resolu')->count(),
            'urgents' => Litige::where('admin_id', $adminId)->where('priorite', 'urgente')->whereIn('statut', ['ouvert', 'en_cours'])->count(),
        ];

        // Statistiques des avis
        $statsAvis = [
            'total' => Avis::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->count(),
            'approuves' => Avis::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('approuve', true)->count(),
            'en_attente' => Avis::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('approuve', false)->count(),
            'note_moyenne' => round(Avis::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })->where('approuve', true)->avg('note') ?? 0, 1),
        ];

        // Réservations récentes (10 dernières)
        $reservationsRecentes = Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->with(['objet.categorie', 'user'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Réservations à venir (prochaines 7 jours)
        $reservationsAvenir = Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->where('statut', 'confirmee')
            ->where('date_debut', '>=', now())
            ->where('date_debut', '<=', now()->addDays(7))
            ->with(['objet.categorie', 'user'])
            ->orderBy('date_debut')
            ->limit(5)
            ->get();

        // Revenus du mois en cours
        $revenusMois = Facture::whereHas('reservation.objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->where('statut', 'payee')
            ->whereMonth('date_paiement', now()->month)
            ->whereYear('date_paiement', now()->year)
            ->sum('montant_total');

        // Revenus du mois précédent
        $revenusMoisPrecedent = Facture::whereHas('reservation.objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->where('statut', 'payee')
            ->whereMonth('date_paiement', now()->subMonth()->month)
            ->whereYear('date_paiement', now()->subMonth()->year)
            ->sum('montant_total');

        // Reversements (virements) : stats et historique pour ce loueur
        $reversementsQuery = ReversementOperation::whereHas('reservation.objet', function($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->with('reservation.objet');
        $statsReversements = [
            'total_count' => (clone $reversementsQuery)->count(),
            'total_montant' => (clone $reversementsQuery)->sum('montant'),
            'location_count' => (clone $reversementsQuery)->where('type', 'location')->count(),
            'location_montant' => (clone $reversementsQuery)->where('type', 'location')->sum('montant'),
            'caution_count' => (clone $reversementsQuery)->where('type', 'caution')->count(),
            'caution_montant' => (clone $reversementsQuery)->where('type', 'caution')->sum('montant'),
        ];
        $reversementsRecents = ReversementOperation::whereHas('reservation.objet', function($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })->with('reservation.objet')->latest('created_at')->limit(15)->get();

        return view('admin.dashboard', compact(
            'statsObjets',
            'statsReservations',
            'statsFactures',
            'statsLitiges',
            'statsAvis',
            'reservationsRecentes',
            'reservationsAvenir',
            'revenusMois',
            'revenusMoisPrecedent',
            'statsReversements',
            'reversementsRecents'
        ));
    }
}