<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->is_paid) {
            return redirect()->route('dashboard');
        }

        return view('payment', compact('user'));
    }

    public function simulate(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                Rule::in([
                    'MTN Mobile Money',
                    'Moov Money',
                    'Celtiis Cash',
                    'Carte Bancaire (Visa / Mastercard)',
                ]),
            ],
        ]);

        $user = Auth::user();
        $user->forceFill([
            'is_paid' => true,
            'paid_at' => now(),
        ])->save();

        return redirect()->route('dashboard')->with(
            'success',
            'Paiement simulé avec succès via '.$validated['payment_method'].'. Votre espace avancé est activé.'
        );
    }
}
