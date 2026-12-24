<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPaid
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()?->is_paid) {
            return redirect()->route('payment.index')->with(
                'error',
                'Simule le paiement pour accéder à cette fonctionnalité.'
            );
        }

        return $next($request);
    }
}
