<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasProprietaire
{
    /**
     * Vérifie que l'utilisateur connecté a un compte propriétaire (admin) lié.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !$user->admin) {
            return redirect()->route('public.user.dashboard')
                ->with('warning', 'Vous devez devenir propriétaire pour accéder à cette section.');
        }
        return $next($request);
    }
}
