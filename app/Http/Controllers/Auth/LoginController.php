<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Gérer la connexion
     */
    public function login(Request $request)
    {
        // Vérifier le rate limiting (protection contre les attaques brute force)
        $this->checkTooManyFailedAttempts($request);

        // Validation des données
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'Veuillez entrer un email valide',
            'password.required' => 'Le mot de passe est obligatoire',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        // Tentative de connexion
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Régénérer la session pour éviter les attaques de fixation de session
            $request->session()->regenerate();
            
            // Effacer les tentatives de connexion échouées
            RateLimiter::clear($this->throttleKey($request));

            // Message de bienvenue personnalisé
            $welcomeMessage = 'Bienvenue ' . Auth::user()->name . ' !';

            // Redirection selon le rôle
            // SI UTILISATEUR EST ADMIN → REDIRIGER VERS DASHBOARD ADMIN
            // SINON → REDIRIGER VERS PAGE EVENTS
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', $welcomeMessage . ' (Administrateur)');
            } else {
                return redirect()->intended(route('events.index'))
                    ->with('success', $welcomeMessage);
            }
        }

        // Incrémenter les tentatives échouées
        RateLimiter::hit($this->throttleKey($request), 60);

        // Retourner avec erreur
        return back()
            ->withErrors([
                'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
            ])
            ->withInput($request->only('email'));
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        // Récupérer le nom avant la déconnexion
        $userName = Auth::user()->name ?? 'Utilisateur';

        // Déconnexion
        Auth::logout();

        // Invalider la session
        $request->session()->invalidate();

        // Régénérer le token CSRF
        $request->session()->regenerateToken();

        // Redirection avec message
        return redirect()->route('login')
            ->with('success', 'Au revoir ' . $userName . ' ! Vous avez été déconnecté avec succès.');
    }

    /**
     * Afficher le formulaire de réinitialisation de mot de passe
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Vérifier si trop de tentatives ont été effectuées
     */
    protected function checkTooManyFailedAttempts(Request $request)
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));
        $minutes = ceil($seconds / 60);

        throw ValidationException::withMessages([
            'email' => "Trop de tentatives de connexion. Veuillez réessayer dans {$minutes} minute(s).",
        ]);
    }

    /**
     * Obtenir la clé de throttle pour la requête
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
    }
}