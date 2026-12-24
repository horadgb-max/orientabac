<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use App\Support\SeriesBac;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth'); // Vue unique avec onglets bascule
    }

    // Traitement de la Connexion
    public function login(Request $request)
    {
        // 1. Validation des champs du formulaire de connexion
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Saisis ton adresse e-mail.',
            'email.email' => 'Saisis une adresse e-mail valide.',
            'password.required' => 'Saisis ton mot de passe.',
        ]);

        // 2. Tentative de connexion
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Connexion réussie !');
        }

        // 3. Si échec, retour en arrière avec une erreur
        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    // Traitement de l'Inscription
    public function register(Request $request)
    {
        $submittedEmail = mb_strtolower(trim((string) $request->input('email', '')));
        if (in_array($submittedEmail, config('orientabac.admin_emails', []), true)) {
            return redirect()->route('admin.register.form')
                ->withErrors(['email' => 'Cette adresse utilise l’inscription administrateur dédiée.']);
        }

        // Validation des données d'inscription
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80', "regex:/^[\\p{L}\\p{M}][\\p{L}\\p{M}\\s'-]*$/u"],
            'last_name' => ['required', 'string', 'max:80', "regex:/^[\\p{L}\\p{M}][\\p{L}\\p{M}\\s'-]*$/u"],
            'serie' => ['required', 'string', Rule::in(SeriesBac::supported())],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)->letters()->numbers()],
        ], [
            'first_name.required' => 'Saisis ton prénom.',
            'first_name.regex' => 'Le prénom ne doit contenir que des lettres, des espaces, des apostrophes ou des tirets.',
            'last_name.required' => 'Saisis ton nom.',
            'last_name.regex' => 'Le nom ne doit contenir que des lettres, des espaces, des apostrophes ou des tirets.',
            'serie.required' => 'Choisis ta série au Bac.',
            'serie.in' => 'La série sélectionnée n’est pas reconnue.',
            'email.required' => 'Saisis ton adresse e-mail.',
            'email.email' => 'Saisis une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail possède déjà un compte.',
            'password.required' => 'Choisis un mot de passe.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $otp = (string) random_int(100000, 999999);

        $request->session()->put('pending_registration', [
            'name' => trim($validated['first_name']).' '.trim($validated['last_name']),
            'serie' => $validated['serie'],
            'email' => $email,
            'password_hash' => Hash::make($validated['password']),
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
        ]);

        try {
            Mail::raw(
                "Bonjour,\n\nTon code de vérification Orientabac est : {$otp}\n\nIl expire dans 10 minutes. Si tu n'es pas à l'origine de cette demande, ignore ce message.",
                function ($message) use ($email): void {
                    $message->to($email)->subject('Ton code de vérification Orientabac');
                }
            );
        } catch (\Throwable $exception) {
            $request->session()->forget('pending_registration');
            Log::error('Échec de l’envoi du code OTP d’inscription.', ['exception' => $exception]);

            return redirect()->route('auth.index', ['tab' => 'register'])
                ->withErrors(['email' => 'Le code de vérification n’a pas pu être envoyé. Vérifie la configuration e-mail du projet.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        return redirect()->route('register.otp.form')->with('success', 'Un code de vérification a été envoyé à ton adresse e-mail.');
    }

    public function verificationForm()
    {
        if (!session()->has('pending_registration')) {
            return redirect()->route('auth.index', ['tab' => 'register']);
        }

        return view('auth.verify-otp', ['email' => session('pending_registration.email')]);
    }

    public function verifyEmail(Request $request)
    {
        $pending = $request->session()->get('pending_registration');

        if (!$pending) {
            return redirect()->route('auth.index', ['tab' => 'register']);
        }

        if (now()->timestamp > $pending['expires_at']) {
            $request->session()->forget('pending_registration');

            return redirect()->route('auth.index', ['tab' => 'register'])
                ->withErrors(['email' => 'Le code a expiré. Recommence l’inscription pour en recevoir un nouveau.']);
        }

        if ($pending['attempts'] >= 5) {
            $request->session()->forget('pending_registration');

            return redirect()->route('auth.index', ['tab' => 'register'])
                ->withErrors(['email' => 'Trop de codes incorrects. Recommence l’inscription.']);
        }

        $validated = $request->validate(['otp' => ['required', 'digits:6']]);

        if (!Hash::check($validated['otp'], $pending['otp_hash'])) {
            $pending['attempts']++;
            $request->session()->put('pending_registration', $pending);

            return back()->withErrors(['otp' => 'Ce code est incorrect. Vérifie le message reçu et réessaie.']);
        }

        if (User::where('email', $pending['email'])->exists()) {
            $request->session()->forget('pending_registration');

            return redirect()->route('auth.index', ['tab' => 'register'])
                ->withErrors(['email' => 'Cette adresse e-mail possède déjà un compte.']);
        }

        $user = User::create([
            'name' => $pending['name'],
            'serie' => $pending['serie'],
            'email' => $pending['email'],
            'password' => $pending['password_hash'],
            'email_verified_at' => now(),
        ]);

        $request->session()->forget('pending_registration');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('espace')->with('success', 'Adresse e-mail vérifiée et compte créé avec succès !');
    }

    public function resendVerificationCode(Request $request)
    {
        $pending = $request->session()->get('pending_registration');

        if (!$pending) {
            return redirect()->route('auth.index', ['tab' => 'register']);
        }

        $otp = (string) random_int(100000, 999999);
        $pending['otp_hash'] = Hash::make($otp);
        $pending['expires_at'] = now()->addMinutes(10)->timestamp;
        $request->session()->put('pending_registration', $pending);

        try {
            Mail::raw(
                "Bonjour,\n\nTon nouveau code de vérification Orientabac est : {$otp}\n\nIl expire dans 10 minutes.",
                function ($message) use ($pending): void {
                    $message->to($pending['email'])->subject('Ton nouveau code Orientabac');
                }
            );
        } catch (\Throwable $exception) {
            Log::error('Échec du renvoi du code OTP d’inscription.', ['exception' => $exception]);

            return back()->withErrors(['otp' => 'Le nouveau code n’a pas pu être envoyé. Vérifie la configuration e-mail du projet.']);
        }

        return back()->with('success', 'Un nouveau code a été envoyé à ton adresse e-mail.');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('accueil');
    }
}
