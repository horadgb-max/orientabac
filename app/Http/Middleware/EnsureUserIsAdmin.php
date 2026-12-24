<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $email = strtolower((string) $request->user()?->email);
        $adminEmails = config('orientabac.admin_emails', []);

        abort_unless($email !== '' && in_array($email, $adminEmails, true), 403, 'Accès réservé à l’administration.');

        return $next($request);
    }
}
