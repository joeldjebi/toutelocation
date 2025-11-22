<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Objet;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    /**
     * Affiche la liste des avis pour les objets de l'admin
     */
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        $query = Avis::whereHas('objet', function($q) use ($adminId) {
                $q->where('admin_id', $adminId);
            })
            ->with(['objet.categorie', 'objet.admin', 'user', 'reservation']);

        // Filtre par objet
        if ($request->filled('objet_id')) {
            $query->where('objet_id', $request->objet_id);
        }

        // Filtre par note
        if ($request->filled('note')) {
            $query->where('note', $request->note);
        }

        // Filtre par statut d'approbation
        if ($request->filled('approuve')) {
            $query->where('approuve', $request->approuve == '1');
        }

        // Filtre par recherche (commentaire)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('commentaire', 'like', '%' . $search . '%');
        }

        $avis = $query->latest('created_at')->paginate(15)->withQueryString();

        // Récupérer les objets de l'admin pour le filtre
        $objets = Objet::where('admin_id', $adminId)
            ->orderBy('nom')
            ->get();

        // Statistiques
        $stats = [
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

        return view('admin.avis.index', compact('avis', 'objets', 'stats'));
    }

    /**
     * Approuve ou désapprouve un avis
     */
    public function toggleApprouve(Avis $avis)
    {
        $adminId = auth('admin')->id();

        // Vérifier que l'avis appartient à un objet de l'admin
        if ($avis->objet->admin_id !== $adminId) {
            abort(403);
        }

        $avis->update(['approuve' => !$avis->approuve]);

        $message = $avis->approuve 
            ? 'L\'avis a été approuvé avec succès.' 
            : 'L\'avis a été désapprouvé.';

        return back()->with('success', $message);
    }

    /**
     * Supprime un avis
     */
    public function destroy(Avis $avis)
    {
        $adminId = auth('admin')->id();

        // Vérifier que l'avis appartient à un objet de l'admin
        if ($avis->objet->admin_id !== $adminId) {
            abort(403);
        }

        $avis->delete();

        return back()->with('success', 'L\'avis a été supprimé avec succès.');
    }
}
