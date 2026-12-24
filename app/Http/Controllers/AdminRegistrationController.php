<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminRegistrationController extends Controller
{
    public function form()
    {
        $adminEmails = config('orientabac.admin_emails', []);
        abort_if($adminEmails === [], 404);

        return view('admin.register', compact('adminEmails'));
    }

    public function sendCode(Request $request)
    {
        $adminEmails = config('orientabac.admin_emails', []);
        abort_if($adminEmails === [], 404);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80', "regex:/^[\\p{L}\\p{M}][\\p{L}\\p{M}\\s'-]*$/u"],
            'last_name' => ['required', 'string', 'max:80', "regex:/^[\\p{L}\\p{M}][\\p{L}\\p{M}\\s'-]*$/u"],
            'email' => ['required', 'email:rfc', Rule::in($adminEmails)],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'first_name.required' => 'Saisis ton prénom.',
            'first_name.regex' => 'Le prénom contient des caractères non autorisés.',
            'last_name.required' => 'Saisis ton nom.',
            'last_name.regex' => 'Le nom contient des caractères non autorisés.',
            'email.in' => 'Cette adresse n’est pas autorisée pour un compte administrateur.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        ]);

        $email = Str::lower(trim($validated['email']));
        if (User::where('email', $email)->exists()) {
            return redirect()->route('auth.index')->withErrors([
                'email' => 'Un compte existe déjà avec cette adresse. Connecte-toi avec ce compte.',
            ]);
        }

        $otp = (string) random_int(100000, 999999);
        $request->session()->put('pending_admin_registration', [
            'name' => trim($validated['first_name']).' '.trim($validated['last_name']),
            'email' => $email,
            'password_hash' => Hash::make($validated['password']),
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
        ]);

        try {
            Mail::raw(
                "Bonjour,\n\nTon code de vérification administrateur Orientabac est : {$otp}\n\nIl expire dans 10 minutes.",
                function ($message) use ($email): void {
                    $message->to($email)->subject('Vérification du compte administrateur Orientabac');
                }
            );
        } catch (\Throwable $exception) {
            $request->session()->forget('pending_admin_registration');
            Log::error('Échec de l’envoi du code OTP d’inscription admin.', ['exception' => $exception]);

            return back()->withErrors(['email' => 'Le code n’a pas pu être envoyé. Vérifie la configuration e-mail.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        return redirect()->route('admin.register.otp.form')
            ->with('success', 'Un code de vérification a été envoyé à ton adresse.');
    }

    public function verificationForm()
    {
        $pending = session('pending_admin_registration');
        abort_unless($pending, 404);

        return view('admin.verify-otp', ['email' => $pending['email']]);
    }

    public function verify(Request $request)
    {
        $pending = $request->session()->get('pending_admin_registration');
        abort_unless($pending, 404);

        if (!in_array($pending['email'], config('orientabac.admin_emails', []), true)) {
            $request->session()->forget('pending_admin_registration');

            return redirect()->route('admin.register.form')->withErrors(['email' => 'Cette adresse n’est plus autorisée comme administrateur.']);
        }

        if (now()->timestamp > $pending['expires_at'] || $pending['attempts'] >= 5) {
            $request->session()->forget('pending_admin_registration');

            return redirect()->route('admin.register.form')->withErrors(['otp' => 'Le code a expiré ou le nombre de tentatives est dépassé. Recommence l’inscription.']);
        }

        $validated = $request->validate(['otp' => ['required', 'digits:6']]);
        if (!Hash::check($validated['otp'], $pending['otp_hash'])) {
            $pending['attempts']++;
            $request->session()->put('pending_admin_registration', $pending);

            return back()->withErrors(['otp' => 'Le code est incorrect. Réessaie.']);
        }

        if (User::where('email', $pending['email'])->exists()) {
            $request->session()->forget('pending_admin_registration');

            return redirect()->route('auth.index')->withErrors(['email' => 'Un compte existe déjà avec cette adresse. Connecte-toi.']);
        }

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'serie' => null,
            'password' => $pending['password_hash'],
            'email_verified_at' => now(),
        ]);

        $request->session()->forget('pending_admin_registration');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Compte administrateur créé et adresse vérifiée.');
    }

    public function resendCode(Request $request)
    {
        $pending = $request->session()->get('pending_admin_registration');
        abort_unless($pending, 404);

        $otp = (string) random_int(100000, 999999);
        $pending['otp_hash'] = Hash::make($otp);
        $pending['expires_at'] = now()->addMinutes(10)->timestamp;
        $request->session()->put('pending_admin_registration', $pending);

        try {
            Mail::raw(
                "Ton nouveau code de vérification administrateur Orientabac est : {$otp}\n\nIl expire dans 10 minutes.",
                function ($message) use ($pending): void {
                    $message->to($pending['email'])->subject('Nouveau code administrateur Orientabac');
                }
            );
        } catch (\Throwable $exception) {
            Log::error('Échec du renvoi du code OTP d’inscription admin.', ['exception' => $exception]);

            return back()->withErrors(['otp' => 'Le nouveau code n’a pas pu être envoyé.']);
        }

        return back()->with('success', 'Un nouveau code a été envoyé.');
    }
}
