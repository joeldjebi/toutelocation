<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Litige;
use App\Models\LitigeMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LitigeController extends Controller
{
    /**
     * Affiche la liste des litiges de l'admin
     */
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        $query = Litige::where('admin_id', $adminId)
            ->with(['reservation.objet.categorie', 'user', 'messages' => function($q) {
                $q->latest()->limit(1);
            }]);

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par priorité
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        // Filtre par recherche (sujet, description)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('sujet', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $litiges = $query->latest('date_ouverture')->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
            'total' => Litige::where('admin_id', $adminId)->count(),
            'ouverts' => Litige::where('admin_id', $adminId)->where('statut', 'ouvert')->count(),
            'en_cours' => Litige::where('admin_id', $adminId)->where('statut', 'en_cours')->count(),
            'resolus' => Litige::where('admin_id', $adminId)->where('statut', 'resolu')->count(),
            'urgents' => Litige::where('admin_id', $adminId)->where('priorite', 'urgente')->whereIn('statut', ['ouvert', 'en_cours'])->count(),
        ];

        return view('admin.litiges.index', compact('litiges', 'stats'));
    }

    /**
     * Affiche les détails d'un litige
     */
    public function show(Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        $litige->load([
            'reservation.objet.categorie',
            'reservation.objet.admin',
            'user',
            'admin',
            'messages' => function($q) {
                $q->orderBy('created_at');
            }
        ]);

        // Marquer les messages non lus comme lus
        $litige->messages()
            ->where('auteur_type', 'user')
            ->where('lu', false)
            ->update(['lu' => true]);

        return view('admin.litiges.show', compact('litige'));
    }

    /**
     * Met à jour le statut d'un litige
     */
    public function updateStatut(Request $request, Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        $validated = $request->validate([
            'statut' => 'required|in:ouvert,en_cours,resolu,ferme',
        ]);

        $updateData = ['statut' => $validated['statut']];

        // Si le litige est résolu ou fermé, enregistrer la date et l'auteur
        if (in_array($validated['statut'], ['resolu', 'ferme'])) {
            $updateData['date_resolution'] = now();
            $updateData['resolu_par_admin_id'] = $adminId;
        }

        $litige->update($updateData);

        return back()->with('success', 'Le statut du litige a été mis à jour avec succès.');
    }

    /**
     * Ajoute un message à un litige
     */
    public function addMessage(Request $request, Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        // Vérifier que le litige n'est pas fermé
        if ($litige->statut === 'ferme') {
            return back()->withErrors(['message' => 'Ce litige est fermé. Vous ne pouvez plus ajouter de messages.']);
        }

        $validated = $request->validate([
            'message' => 'required|string|min:5',
        ]);

        // Créer le message
        LitigeMessage::create([
            'litige_id' => $litige->id,
            'auteur_type' => 'admin',
            'auteur_id' => $adminId,
            'message' => $validated['message'],
            'lu' => false,
        ]);

        // Mettre à jour le statut du litige si nécessaire
        if ($litige->statut === 'ouvert') {
            $litige->update(['statut' => 'en_cours']);
        }

        return back()->with('success', 'Votre message a été ajouté avec succès.');
    }

    /**
     * Marque un litige comme résolu
     */
    public function resoudre(Request $request, Litige $litige)
    {
        $adminId = auth('admin')->id();

        // Vérifier que le litige appartient à l'admin
        if ($litige->admin_id !== $adminId) {
            abort(403);
        }

        $litige->update([
            'statut' => 'resolu',
            'date_resolution' => now(),
            'resolu_par_admin_id' => $adminId,
        ]);

        return back()->with('success', 'Le litige a été marqué comme résolu.');
    }
}
