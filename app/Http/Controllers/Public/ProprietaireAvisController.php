<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Objet;
use Illuminate\Http\Request;

class ProprietaireAvisController extends Controller
{
    protected function adminId()
    {
        return auth()->user()->admin->id;
    }

    public function index(Request $request)
    {
        $adminId = $this->adminId();
        $query = Avis::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))
            ->with(['objet.categorie', 'user', 'reservation']);

        if ($request->filled('objet_id')) {
            $query->where('objet_id', $request->objet_id);
        }
        if ($request->filled('note')) {
            $query->where('note', $request->note);
        }
        if ($request->filled('approuve')) {
            $query->where('approuve', $request->approuve == '1');
        }
        if ($request->filled('search')) {
            $query->where('commentaire', 'like', '%' . $request->search . '%');
        }

        $avis = $query->latest('created_at')->paginate(15)->withQueryString();
        $objets = Objet::where('admin_id', $adminId)->orderBy('nom')->get();
        $stats = [
            'total' => Avis::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))->count(),
            'approuves' => Avis::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))->where('approuve', true)->count(),
            'en_attente' => Avis::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))->where('approuve', false)->count(),
            'note_moyenne' => round(Avis::whereHas('objet', fn($q) => $q->where('admin_id', $adminId))->where('approuve', true)->avg('note') ?? 0, 1),
        ];

        return view('public.proprietaire.avis.index', compact('avis', 'objets', 'stats'));
    }

    public function toggleApprouve(Avis $avis)
    {
        if ((int) $avis->objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        $avis->update(['approuve' => !$avis->approuve]);
        return back()->with('success', $avis->approuve ? 'Avis approuvé.' : 'Avis désapprouvé.');
    }

    public function destroy(Avis $avis)
    {
        if ((int) $avis->objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        $avis->delete();
        return back()->with('success', 'Avis supprimé.');
    }
}
