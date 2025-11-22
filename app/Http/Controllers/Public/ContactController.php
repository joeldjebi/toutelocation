<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Affiche la page de contact
     */
    public function index()
    {
        return view('public.contact.index');
    }

    /**
     * Traite l'envoi du formulaire de contact
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'sujet' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // Ici, vous pouvez ajouter l'envoi d'email
        // Mail::to('contact@toutelocation.ci')->send(new ContactMail($validated));

        return redirect()->route('public.contact.index')
            ->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
    }
}

