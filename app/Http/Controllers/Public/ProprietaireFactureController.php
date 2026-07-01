<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ProprietaireFactureController extends Controller
{
    protected function adminId()
    {
        return auth()->user()->admin->id;
    }

    public function index(Request $request)
    {
        $adminId = $this->adminId();
        $query = Facture::whereHas('reservation.objet', fn($q) => $q->where('admin_id', $adminId))
            ->with(['reservation.objet.categorie', 'reservation.user']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('date_debut')) {
            $query->where('date_facture', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->where('date_facture', '<=', $request->date_fin);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('numero_facture', 'like', '%' . $search . '%')
                ->orWhereHas('reservation', fn($q2) => $q2->where('nom', 'like', '%' . $search . '%')
                    ->orWhere('prenoms', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%'))
                ->orWhereHas('reservation.user', fn($q3) => $q3->where('nom', 'like', '%' . $search . '%')
                    ->orWhere('prenoms', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')));
        }

        $factures = $query->latest('date_facture')->paginate(15)->withQueryString();
        $stats = [
            'total' => Facture::whereHas('reservation.objet', fn($q) => $q->where('admin_id', $adminId))->count(),
            'payees' => Facture::whereHas('reservation.objet', fn($q) => $q->where('admin_id', $adminId))->where('statut', 'payee')->count(),
            'en_attente' => Facture::whereHas('reservation.objet', fn($q) => $q->where('admin_id', $adminId))->where('statut', 'en_attente')->count(),
            'montant_total' => Facture::whereHas('reservation.objet', fn($q) => $q->where('admin_id', $adminId))->where('statut', 'payee')->sum('montant_total'),
        ];

        return view('public.proprietaire.factures.index', compact('factures', 'stats'));
    }

    public function create(Request $request)
    {
        $adminId = $this->adminId();
        $reservationId = $request->input('reservation_id');
        if (!$reservationId) {
            return redirect()->route('public.user.proprietaire.reservations.index')
                ->with('error', 'Veuillez sélectionner une réservation.');
        }
        $reservation = Reservation::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))
            ->with(['objet.categorie', 'user'])
            ->findOrFail($reservationId);
        if (Facture::where('reservation_id', $reservationId)->exists()) {
            return redirect()->route('public.user.proprietaire.reservations.index')
                ->with('error', 'Une facture existe déjà pour cette réservation.');
        }
        $jours = $reservation->date_debut->diffInDays($reservation->date_fin) + 1;
        $montantLocation = $reservation->objet->prix_location * $jours;
        $montantCaution = $reservation->objet->prix_caution ?? 0;
        $tva = 0;
        $montantTva = 0;
        $montantTotal = $montantLocation + $montantCaution;

        return view('public.proprietaire.factures.create', compact('reservation', 'jours', 'montantLocation', 'montantCaution', 'tva', 'montantTva', 'montantTotal'));
    }

    public function store(Request $request)
    {
        $adminId = $this->adminId();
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
        $reservation = Reservation::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))
            ->findOrFail($validated['reservation_id']);
        if (Facture::where('reservation_id', $validated['reservation_id'])->exists()) {
            return back()->withErrors(['reservation_id' => 'Une facture existe déjà pour cette réservation.'])->withInput();
        }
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

        return redirect()->route('public.user.proprietaire.factures.show', $facture)
            ->with('success', 'La facture a été créée avec succès.');
    }

    public function show(Facture $facture)
    {
        if ((int) $facture->reservation->objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        $facture->load(['reservation.objet.categorie', 'reservation.user', 'reservation.admin']);
        return view('public.proprietaire.factures.show', compact('facture'));
    }

    public function download(Facture $facture)
    {
        if ((int) $facture->reservation->objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        $facture->load(['reservation.objet.categorie', 'reservation.objet.admin', 'reservation.user', 'reservation.admin']);
        return view('public.proprietaire.factures.print', compact('facture'));
    }

    public function updateStatut(Request $request, Facture $facture)
    {
        if ((int) $facture->reservation->objet->admin_id !== (int) $this->adminId()) {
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
        } elseif ($validated['statut'] === 'payee') {
            $updateData['date_paiement'] = now();
        } else {
            $updateData['date_paiement'] = null;
        }
        if ($request->filled('mode_paiement')) {
            $updateData['mode_paiement'] = $validated['mode_paiement'];
        }
        $facture->update($updateData);
        return back()->with('success', 'Le statut de la facture a été mis à jour.');
    }
}
