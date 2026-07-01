<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FactureController extends Controller
{
    /**
     * Affiche la liste des factures
     */
    public function index(Request $request)
    {
        $adminId = Auth::guard('admin')->id();

        $query = Facture::whereHas('reservation.objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->with(['reservation.objet.categorie', 'reservation.user']);

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par date
        if ($request->filled('date_debut')) {
            $query->where('date_facture', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->where('date_facture', '<=', $request->date_fin);
        }

        // Filtre par recherche (numéro, client)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_facture', 'like', '%' . $search . '%')
                    ->orWhereHas('reservation', function($q2) use ($search) {
                        $q2->where('nom', 'like', '%' . $search . '%')
                            ->orWhere('prenoms', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('reservation.user', function($q3) use ($search) {
                        $q3->where('nom', 'like', '%' . $search . '%')
                            ->orWhere('prenoms', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        $factures = $query->latest('date_facture')->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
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

        return view('admin.factures.index', compact('factures', 'stats'));
    }

    /**
     * Affiche le formulaire de création d'une facture
     */
    public function create(Request $request)
    {
        $adminId = Auth::guard('admin')->id();
        $reservationId = $request->input('reservation_id');

        if (!$reservationId) {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Veuillez sélectionner une réservation.');
        }

        // Vérifier que la réservation appartient à un objet de l'admin
        $reservation = Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->with(['objet.categorie', 'user'])
            ->findOrFail($reservationId);

        // Vérifier qu'il n'y a pas déjà une facture pour cette réservation
        $factureExistant = Facture::where('reservation_id', $reservationId)->exists();
        if ($factureExistant) {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Une facture existe déjà pour cette réservation.');
        }

        // Calculer les montants
        $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
        $montantLocation = $reservation->objet->prix_location * $jours;
        $montantCaution = $reservation->objet->prix_caution ?? 0;
        $tva = 0; // Par défaut, pas de TVA
        $montantTva = 0;
        $montantTotal = $montantLocation + $montantCaution;

        return view('admin.factures.create', compact('reservation', 'jours', 'montantLocation', 'montantCaution', 'tva', 'montantTva', 'montantTotal'));
    }

    /**
     * Crée une nouvelle facture
     */
    public function store(Request $request)
    {
        $adminId = Auth::guard('admin')->id();

        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'date_facture' => 'required|date',
            'montant_location' => 'required|numeric|min:0',
            'montant_caution' => 'nullable|numeric|min:0',
            'tva' => 'nullable|numeric|min:0|max:100',
            'montant_tva' => 'nullable|numeric|min:0',
            'montant_total' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Vérifier que la réservation appartient à un objet de l'admin
        $reservation = Reservation::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->findOrFail($validated['reservation_id']);

        // Vérifier qu'il n'y a pas déjà une facture
        $factureExistant = Facture::where('reservation_id', $validated['reservation_id'])->exists();
        if ($factureExistant) {
            return back()->withErrors(['reservation_id' => 'Une facture existe déjà pour cette réservation.'])->withInput();
        }

        // Calculer le montant TVA si nécessaire
        $tva = $validated['tva'] ?? 0;
        $montantHorsTva = $validated['montant_location'] + ($validated['montant_caution'] ?? 0);
        $montantTva = $tva > 0 ? ($montantHorsTva * $tva / 100) : ($validated['montant_tva'] ?? 0);
        $montantTotal = $montantHorsTva + $montantTva;

        $facture = Facture::create([
            'reservation_id' => $validated['reservation_id'],
            'numero_facture' => Facture::generateNumeroFacture(),
            'date_facture' => $validated['date_facture'],
            'montant_location' => $validated['montant_location'],
            'montant_caution' => $validated['montant_caution'] ?? 0,
            'tva' => $tva,
            'montant_tva' => $montantTva,
            'montant_total' => $montantTotal,
            'statut' => 'en_attente',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.factures.show', $facture)
            ->with('success', 'La facture a été créée avec succès.');
    }

    /**
     * Affiche les détails d'une facture
     */
    public function show(Facture $facture)
    {
        $adminId = Auth::guard('admin')->id();

        // Vérifier que la facture appartient à un objet de l'admin
        if ((int) $facture->reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }

        $facture->load(['reservation.objet.categorie', 'reservation.user', 'reservation.admin']);

        return view('admin.factures.show', compact('facture'));
    }

    /**
     * Télécharger / imprimer la facture (vue avec logo pour impression ou enregistrement PDF)
     */
    public function download(Facture $facture)
    {
        $adminId = Auth::guard('admin')->id();

        if ((int) $facture->reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }

        $facture->load(['reservation.objet.categorie', 'reservation.objet.admin', 'reservation.user', 'reservation.admin']);

        return view('admin.factures.print', compact('facture'));
    }

    /**
     * Met à jour le statut d'une facture
     */
    public function updateStatut(Request $request, Facture $facture)
    {
        $adminId = Auth::guard('admin')->id();

        // Vérifier que la facture appartient à un objet de l'admin
        if ((int) $facture->reservation->objet->admin_id !== (int) $adminId) {
            abort(403);
        }

        $validated = $request->validate([
            'statut' => 'required|in:en_attente,payee,annulee,rembourse',
            'date_paiement' => 'nullable|date',
            'mode_paiement' => 'nullable|string|max:255',
        ]);

        $updateData = ['statut' => $validated['statut']];

        if ($validated['statut'] === 'payee' && $request->filled('date_paiement')) {
            $updateData['date_paiement'] = $validated['date_paiement'];
        } else if ($validated['statut'] === 'payee') {
            $updateData['date_paiement'] = now();
        } else {
            $updateData['date_paiement'] = null;
        }

        if ($request->filled('mode_paiement')) {
            $updateData['mode_paiement'] = $validated['mode_paiement'];
        }

        $facture->update($updateData);

        return back()->with('success', 'Le statut de la facture a été mis à jour avec succès.');
    }
}
