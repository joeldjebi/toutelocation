<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function showLoginForm()
    {
        return view('public.auth.login');
    }

    /**
     * Affiche le formulaire d'inscription.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function showRegisterForm()
    {
        $villes = Ville::orderBy('nom')->get();
        return view('public.auth.register', compact('villes'));
    }

    /**
     * Traite la demande de connexion.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('public.objets.index'));
        }

        throw ValidationException::withMessages([
            'email' => ['Les identifiants fournis sont incorrects.'],
        ]);
    }

    /**
     * Traite la demande d'inscription.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'telephone' => 'required|string|max:20',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'password' => 'required|string|min:8|confirmed',
        ], [], [
            'ville_id' => 'ville',
            'commune_id' => 'commune',
        ]);

        if (!empty($validated['commune_id']) && !empty($validated['ville_id'])) {
            $commune = \App\Models\Commune::where('id', $validated['commune_id'])->where('ville_id', $validated['ville_id'])->exists();
            if (!$commune) {
                throw ValidationException::withMessages([
                    'commune_id' => ['La commune sélectionnée n\'appartient pas à la ville choisie.'],
                ]);
            }
        }

        $user = User::create([
            'name' => $validated['nom'] . ' ' . $validated['prenoms'],
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenoms'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'ville_id' => $validated['ville_id'] ?? null,
            'commune_id' => $validated['commune_id'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect()->route('public.objets.index')
            ->with('success', 'Votre compte a été créé avec succès. Vous êtes maintenant connecté.');
    }

    /**
     * Déconnecte l'utilisateur.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('public.objets.index')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }
}
