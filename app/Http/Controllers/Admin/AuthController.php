<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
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
        return view('admin.auth.login');
    }

    /**
     * Affiche le formulaire d'inscription.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function showRegisterForm()
    {
        $villes = Ville::orderBy('nom')->get();
        return view('admin.auth.register', compact('villes'));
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

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin');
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
            'email' => 'required|string|email|max:255|unique:admins',
            'mobile' => 'required|string|max:20',
            'nom_structure' => 'required|string|max:255',
            'adresse' => 'required|string',
            'ville_id' => 'nullable|exists:villes,id',
            'commune_id' => 'nullable|exists:communes,id',
            'modele_economique' => 'required|in:commission_prepayee,paiement_client',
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

        $admin = Admin::create([
            'nom' => $validated['nom'],
            'prenoms' => $validated['prenoms'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'nom_structure' => $validated['nom_structure'],
            'adresse' => $validated['adresse'],
            'ville_id' => $validated['ville_id'] ?? null,
            'commune_id' => $validated['commune_id'] ?? null,
            'modele_economique' => $validated['modele_economique'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('admin')->login($admin);

        return redirect('/admin');
    }

    /**
     * Déconnecte l'utilisateur admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
