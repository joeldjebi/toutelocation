<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Objet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProprietaireObjetController extends Controller
{
    protected function adminId()
    {
        return auth()->user()->admin->id;
    }

    public function index(Request $request)
    {
        $adminId = $this->adminId();
        $query = Objet::with(['categorie'])->where('admin_id', $adminId);

        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }
        if ($request->filled('type') && in_array($request->type, ['objet', 'service'], true)) {
            $query->where('type', $request->type);
        }
        if ($request->filled('disponible')) {
            $query->where('disponible', $request->disponible == '1');
        }

        $objets = $query->latest()->paginate(15)->withQueryString();
        $categories = \App\Models\Categorie::orderBy('nom')->get();

        $objetIdsAvecDemandeActive = \App\Models\Reservation::whereIn('statut', ['en_attente', 'en_cours'])
            ->whereIn('objet_id', $objets->pluck('id'))
            ->pluck('objet_id')
            ->unique()
            ->values();

        return view('public.proprietaire.objets.index', compact('objets', 'categories', 'objetIdsAvecDemandeActive'));
    }

    public function create()
    {
        $adminId = $this->adminId();
        $categories = \App\Models\Categorie::orderBy('nom')->get();
        $typesLocation = \App\Models\TypeLocation::orderBy('nom')->get();
        $villes = \App\Models\Ville::orderBy('nom')->get();
        $pays = \App\Models\Pays::orderBy('nom')->get();
        $sousCategories = \App\Models\SousCategorie::orderBy('nom')->get();
        $brouillons = \App\Models\ObjetBrouillon::where(function ($q) use ($adminId) {
            $q->where('admin_id', $adminId)->orWhereNull('admin_id');
        })->orderBy('created_at', 'desc')->get();

        $brouillon = null;
        if (request('brouillon')) {
            $brouillon = \App\Models\ObjetBrouillon::where(function ($q) use ($adminId) {
                $q->where('admin_id', $adminId)->orWhereNull('admin_id');
            })->find(request('brouillon'));
        }

        return view('public.proprietaire.objets.create', compact('categories', 'typesLocation', 'villes', 'pays', 'sousCategories', 'brouillons', 'brouillon'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:objet,service',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'sous_categorie_id' => 'nullable|exists:sous_categories,id',
            'type_location_id' => 'nullable|exists:types_location,id',
            'prix_location' => 'required|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required_if:type,objet|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'pays_id' => 'nullable|exists:pays,id',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->type === 'service') {
            $validated['etat'] = 'bon_etat';
            $validated['prix_caution'] = null;
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/objets'), $imageName);
            $validated['image'] = 'images/objets/' . $imageName;
        } elseif ($request->type === 'service') {
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image) {
                $validated['image'] = $categorie->image;
            }
        }

        $validated['admin_id'] = $this->adminId();
        $validated['disponible'] = $request->has('disponible');
        $objet = Objet::create($validated);

        if ($request->has('conditions')) {
            $ordre = 1;
            foreach ($request->input('conditions', []) as $conditionData) {
                if (!empty($conditionData['titre'])) {
                    \App\Models\Condition::create([
                        'objet_id' => $objet->id,
                        'titre' => $conditionData['titre'],
                        'description' => $conditionData['description'] ?? null,
                        'ordre' => $conditionData['ordre'] ?? $ordre++,
                        'obligatoire' => isset($conditionData['obligatoire']),
                    ]);
                }
            }
        }

        return redirect()->route('public.user.proprietaire.objets.index')->with('success', 'Objet ajouté avec succès');
    }

    public function show(Objet $objet)
    {
        if ((int) $objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        $objet->load(['categorie', 'sousCategorie', 'typeLocation', 'ville', 'commune', 'conditions']);
        $peutModifierSupprimer = !$objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists();
        return view('public.proprietaire.objets.show', compact('objet', 'peutModifierSupprimer'));
    }

    public function edit(Objet $objet)
    {
        if ((int) $objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        if ($objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists()) {
            return redirect()->route('public.user.proprietaire.objets.index')
                ->with('error', 'Cet objet ne peut pas être modifié : une ou plusieurs demandes sont en attente ou en cours.');
        }
        $categories = \App\Models\Categorie::orderBy('nom')->get();
        $typesLocation = \App\Models\TypeLocation::orderBy('nom')->get();
        $villes = \App\Models\Ville::orderBy('nom')->get();
        $pays = \App\Models\Pays::orderBy('nom')->get();
        $sousCategories = \App\Models\SousCategorie::orderBy('nom')->get();
        $objet->load('conditions');
        return view('public.proprietaire.objets.edit', compact('objet', 'categories', 'typesLocation', 'villes', 'pays', 'sousCategories'));
    }

    public function update(Request $request, Objet $objet)
    {
        if ((int) $objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        if ($objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists()) {
            return redirect()->route('public.user.proprietaire.objets.index')
                ->with('error', 'Cet objet ne peut pas être modifié : une ou plusieurs demandes sont en attente ou en cours.');
        }

        $type = $request->input('type', $objet->type);
        $request->merge(['type' => $type]);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'sous_categorie_id' => 'nullable|exists:sous_categories,id',
            'type_location_id' => 'nullable|exists:types_location,id',
            'prix_location' => 'required|numeric|min:0',
            'prix_caution' => 'nullable|numeric|min:0',
            'etat' => 'required_if:type,objet|in:neuf,bon_etat,usage,endommage',
            'localisation' => 'nullable|string|max:255',
            'pays_id' => 'nullable|exists:pays,id',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'image' => 'nullable|image|max:2048',
        ]);
        $validated['type'] = $type;

        if ($type === 'service') {
            $validated['etat'] = 'bon_etat';
            $validated['prix_caution'] = null;
        }

        if ($request->hasFile('image')) {
            if ($objet->image && strpos($objet->image, 'images/objets/') !== false && file_exists(public_path($objet->image))) {
                unlink(public_path($objet->image));
            }
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/objets'), $imageName);
            $validated['image'] = 'images/objets/' . $imageName;
        } elseif ($type === 'service' && !$objet->image) {
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image) {
                $validated['image'] = $categorie->image;
            }
        } elseif ($type === 'service' && $objet->image && strpos($objet->image, 'images/categories/') !== false) {
            $categorie = \App\Models\Categorie::find($request->categorie_id);
            if ($categorie && $categorie->image && $categorie->image !== $objet->image) {
                $validated['image'] = $categorie->image;
            }
        }

        $validated['disponible'] = $request->has('disponible');
        $objet->update($validated);

        if ($request->has('conditions')) {
            $objet->conditions()->delete();
            $ordre = 1;
            foreach ($request->input('conditions', []) as $conditionData) {
                if (!empty($conditionData['titre'])) {
                    \App\Models\Condition::create([
                        'objet_id' => $objet->id,
                        'titre' => $conditionData['titre'],
                        'description' => $conditionData['description'] ?? null,
                        'ordre' => $conditionData['ordre'] ?? $ordre++,
                        'obligatoire' => isset($conditionData['obligatoire']),
                    ]);
                }
            }
        }

        return redirect()->route('public.user.proprietaire.objets.index')->with('success', 'Objet modifié avec succès');
    }

    public function destroy(Objet $objet)
    {
        if ((int) $objet->admin_id !== (int) $this->adminId()) {
            abort(403);
        }
        if ($objet->reservations()->whereIn('statut', ['en_attente', 'en_cours'])->exists()) {
            return redirect()->route('public.user.proprietaire.objets.index')
                ->with('error', 'Cet objet ne peut pas être supprimé : une ou plusieurs demandes sont en attente ou en cours.');
        }
        if ($objet->image && strpos($objet->image, 'images/objets/') !== false && file_exists(public_path($objet->image))) {
            unlink(public_path($objet->image));
        }
        $objet->delete();
        return redirect()->route('public.user.proprietaire.objets.index')->with('success', 'Objet supprimé avec succès');
    }

    public function getCommunes(Request $request, $ville)
    {
        $communes = \App\Models\Commune::where('ville_id', $ville)->orderBy('nom')->get();
        return response()->json($communes);
    }

    public function getSousCategories(Request $request, $categorie)
    {
        $sousCategories = \App\Models\SousCategorie::where('categorie_id', $categorie)->orderBy('nom')->get();
        return response()->json($sousCategories);
    }
}
