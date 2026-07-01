<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Litige;
use App\Models\LitigeMessage;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LitigeController extends Controller
{
    /**
     * Affiche la liste des litiges de l'utilisateur
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Litige::where('user_id', $user->id)
            ->with(['reservation.objet.categorie', 'admin', 'messages' => function($q) {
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

        $litiges = $query->latest('date_ouverture')->paginate(15)->withQueryString();

        return view('public.litiges.index', compact('litiges'));
    }

    /**
     * Affiche le formulaire de création d'un litige
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $reservationId = $request->input('reservation_id');

        // Si une réservation est spécifiée, vérifier qu'elle appartient à l'utilisateur
        if ($reservationId) {
            $reservation = Reservation::where('id', $reservationId)
                ->where('user_id', $user->id)
                ->with('objet.admin')
                ->firstOrFail();

            // Vérifier qu'il n'y a pas déjà un litige ouvert pour cette réservation
            $litigeExistant = Litige::where('reservation_id', $reservationId)
                ->where('user_id', $user->id)
                ->whereIn('statut', ['ouvert', 'en_cours'])
                ->exists();

            if ($litigeExistant) {
                return redirect()->route('public.litiges.index')
                    ->with('error', 'Un litige est déjà ouvert pour cette réservation.');
            }

            return view('public.litiges.create', compact('reservation'));
        }

        // Sinon, afficher la liste des réservations disponibles
        $reservations = Reservation::where('user_id', $user->id)
            ->with('objet.categorie', 'objet.admin')
            ->whereNotIn('id', function($query) {
                $query->select('reservation_id')
                    ->from('litiges')
                    ->where('user_id', Auth::id())
                    ->whereIn('statut', ['ouvert', 'en_cours']);
            })
            ->latest('created_at')
            ->paginate(10);

        return view('public.litiges.create', compact('reservations'));
    }

    /**
     * Crée un nouveau litige
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'sujet' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'priorite' => 'required|in:basse,moyenne,haute,urgente',
            'photos' => 'required|array|min:2|max:2',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max par photo
        ], [
            'photos.required' => 'Vous devez ajouter exactement 2 photos.',
            'photos.min' => 'Vous devez ajouter exactement 2 photos.',
            'photos.max' => 'Vous devez ajouter exactement 2 photos.',
            'photos.*.required' => 'Chaque photo est obligatoire.',
            'photos.*.image' => 'Les fichiers doivent être des images.',
            'photos.*.mimes' => 'Les images doivent être au format JPEG, PNG, JPG ou GIF.',
            'photos.*.max' => 'Chaque photo ne doit pas dépasser 5 Mo.',
        ]);

        // Vérifier que la réservation appartient à l'utilisateur
        $reservation = Reservation::where('id', $validated['reservation_id'])
            ->where('user_id', $user->id)
            ->with('objet')
            ->firstOrFail();

        // Vérifier qu'il n'y a pas déjà un litige ouvert
        $litigeExistant = Litige::where('reservation_id', $validated['reservation_id'])
            ->where('user_id', $user->id)
            ->whereIn('statut', ['ouvert', 'en_cours'])
            ->exists();

        if ($litigeExistant) {
            return back()->withErrors(['reservation_id' => 'Un litige est déjà ouvert pour cette réservation.'])->withInput();
        }

        // Uploader les photos
        $photosPaths = [];
        foreach ($request->file('photos') as $photo) {
            $imageName = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('images/litiges'), $imageName);
            $photosPaths[] = 'images/litiges/' . $imageName;
        }

        // Créer le litige
        $litige = Litige::create([
            'reservation_id' => $validated['reservation_id'],
            'user_id' => $user->id,
            'admin_id' => $reservation->objet->admin_id,
            'sujet' => $validated['sujet'],
            'description' => $validated['description'],
            'photos' => $photosPaths,
            'priorite' => $validated['priorite'],
            'statut' => 'ouvert',
            'date_ouverture' => now(),
        ]);

        return redirect()->route('public.litiges.show', $litige)
            ->with('success', 'Votre litige a été créé avec succès. Le propriétaire de l\'objet sera notifié.');
    }

    /**
     * Affiche les détails d'un litige
     */
    public function show(Litige $litige)
    {
        $user = Auth::user();

        // Vérifier que le litige appartient à l'utilisateur
        if ($litige->user_id !== $user->id) {
            abort(403);
        }

        $litige->load([
            'reservation.objet.categorie',
            'reservation.objet.admin',
            'admin',
            'messages' => function($q) {
                $q->orderBy('created_at');
            }
        ]);

        // Marquer les messages non lus comme lus
        $litige->messages()
            ->where('auteur_type', 'admin')
            ->where('lu', false)
            ->update(['lu' => true]);

        return view('public.litiges.show', compact('litige'));
    }

    /**
     * Ajoute un message à un litige
     */
    public function addMessage(Request $request, Litige $litige)
    {
        $user = Auth::user();

        // Vérifier que le litige appartient à l'utilisateur
        if ($litige->user_id !== $user->id) {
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
            'auteur_type' => 'user',
            'auteur_id' => $user->id,
            'message' => $validated['message'],
            'lu' => false,
        ]);

        // Mettre à jour le statut du litige si nécessaire
        if ($litige->statut === 'resolu') {
            $litige->update(['statut' => 'en_cours']);
        }

        return back()->with('success', 'Votre message a été ajouté avec succès.');
    }
}
