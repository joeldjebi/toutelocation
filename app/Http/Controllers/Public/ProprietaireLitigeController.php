<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Litige;
use App\Models\LitigeMessage;
use Illuminate\Http\Request;

class ProprietaireLitigeController extends Controller
{
    protected function adminId()
    {
        return auth()->user()->admin->id;
    }

    public function index(Request $request)
    {
        $adminId = $this->adminId();
        $query = Litige::where('admin_id', $adminId)
            ->with(['reservation.objet.categorie', 'user', 'messages']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('sujet', 'like', '%' . $search . '%')->orWhere('description', 'like', '%' . $search . '%'));
        }

        $litiges = $query->latest('date_ouverture')->paginate(15)->withQueryString();
        $stats = [
            'total' => Litige::where('admin_id', $adminId)->count(),
            'ouverts' => Litige::where('admin_id', $adminId)->where('statut', 'ouvert')->count(),
            'en_cours' => Litige::where('admin_id', $adminId)->where('statut', 'en_cours')->count(),
            'resolus' => Litige::where('admin_id', $adminId)->where('statut', 'resolu')->count(),
        ];

        return view('public.proprietaire.litiges.index', compact('litiges', 'stats'));
    }

    public function show(Litige $litige)
    {
        if ((int) $litige->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        $litige->load(['reservation.objet.categorie', 'reservation.objet.admin', 'user', 'admin', 'messages' => fn($q) => $q->orderBy('created_at')]);
        $litige->messages()->where('auteur_type', 'user')->where('lu', false)->update(['lu' => true]);

        return view('public.proprietaire.litiges.show', compact('litige'));
    }

    public function updateStatut(Request $request, Litige $litige)
    {
        $adminId = $this->adminId();
        if ((int) $litige->admin_id !== (int) $adminId) {
            abort(403);
        }
        $validated = $request->validate(['statut' => 'required|in:ouvert,en_cours,resolu,ferme']);
        $updateData = ['statut' => $validated['statut']];
        if (in_array($validated['statut'], ['resolu', 'ferme'])) {
            $updateData['date_resolution'] = now();
            $updateData['resolu_par_admin_id'] = $adminId;
        }
        $litige->update($updateData);
        return back()->with('success', 'Statut mis à jour.');
    }

    public function addMessage(Request $request, Litige $litige)
    {
        if ((int) $litige->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        if ($litige->statut === 'ferme') {
            return back()->withErrors(['message' => 'Ce litige est fermé.']);
        }
        $validated = $request->validate(['message' => 'required|string|min:5']);
        LitigeMessage::create([
            'litige_id' => $litige->id,
            'auteur_type' => 'admin',
            'auteur_id' => $this->adminId(),
            'message' => $validated['message'],
            'lu' => false,
        ]);
        if ($litige->statut === 'ouvert') {
            $litige->update(['statut' => 'en_cours']);
        }
        return back()->with('success', 'Message ajouté.');
    }

    public function resoudre(Request $request, Litige $litige)
    {
        if ((int) $litige->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        $litige->update([
            'statut' => 'resolu',
            'date_resolution' => now(),
            'resolu_par_admin_id' => $this->adminId(),
        ]);
        return back()->with('success', 'Litige marqué comme résolu.');
    }
}
