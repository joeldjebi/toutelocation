<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SuperAdminAuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function showLoginForm()
    {
        return view('super-admin.auth.login');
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

        // Log pour déboguer
        \Illuminate\Support\Facades\Log::info('🔐 Tentative de connexion super admin', [
            'email' => $credentials['email'],
            'guard' => 'super_admin',
            'connection' => \Illuminate\Support\Facades\DB::connection()->getName(),
            'driver' => \Illuminate\Support\Facades\DB::connection()->getDriverName(),
        ]);

        // Vérifier si le super admin existe avant la tentative d'authentification
        $superAdmin = SuperAdmin::where('email', $credentials['email'])->first();

        if (!$superAdmin) {
            \Illuminate\Support\Facades\Log::warning('❌ Super admin non trouvé', [
                'email' => $credentials['email'],
                'connection' => \Illuminate\Support\Facades\DB::connection()->getName(),
                'driver' => \Illuminate\Support\Facades\DB::connection()->getDriverName(),
                'table_exists' => \Illuminate\Support\Facades\Schema::hasTable('super_admins'),
            ]);
            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        // Vérifier le mot de passe manuellement
        if (!Hash::check($credentials['password'], $superAdmin->password)) {
            \Illuminate\Support\Facades\Log::warning('❌ Mot de passe incorrect', ['email' => $credentials['email']]);
            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        // Tenter l'authentification
        if (Auth::guard('super_admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            \Illuminate\Support\Facades\Log::info('✅ Connexion super admin réussie', ['email' => $credentials['email']]);
            return redirect()->intended('/super-admin/dashboard');
        }

        \Illuminate\Support\Facades\Log::error('❌ Échec de l\'authentification avec le guard', [
            'email' => $credentials['email'],
            'user_exists' => true,
            'password_check' => true,
            'guard' => 'super_admin',
        ]);

        throw ValidationException::withMessages([
            'email' => ['Les identifiants fournis sont incorrects.'],
        ]);
    }

    /**
     * Déconnecte le super admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::guard('super_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super-admin.login');
    }
}
