<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function requestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ], [
            'email.required' => 'Saisis l’adresse e-mail associée à ton compte.',
            'email.email' => 'Saisis une adresse e-mail valide.',
        ]);

        try {
            Password::sendResetLink(['email' => mb_strtolower(trim($validated['email']))]);
        } catch (\Throwable $exception) {
            Log::error('Échec de l’envoi d’un lien de réinitialisation.', ['exception' => $exception]);
        }

        // Réponse identique que l’adresse existe ou non, pour éviter de révéler les comptes inscrits.
        return back()->with('status', 'Si cette adresse est associée à un compte, un lien de réinitialisation lui a été envoyé.');
    }

    public function resetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'email.required' => 'Saisis l’adresse e-mail associée au compte.',
            'email.email' => 'Saisis une adresse e-mail valide.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        ]);

        $status = Password::reset(
            [
                'email' => mb_strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('auth.index')->with('success', 'Ton mot de passe a été réinitialisé. Tu peux maintenant te connecter.');
        }

        return back()->withErrors([
            'email' => 'Le lien est invalide ou a expiré. Demande un nouveau lien de réinitialisation.',
        ])->withInput($request->only('email'));
    }
}
