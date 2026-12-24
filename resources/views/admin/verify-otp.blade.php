<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Vérification admin - Orientabac</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <main class="mx-auto max-w-lg px-5 py-12">
        <section class="rounded-3xl border border-amber-900/70 bg-slate-900 p-7 shadow-xl sm:p-9">
            <p class="text-sm font-semibold uppercase tracking-wider text-amber-300">Vérification administrateur</p>
            <h1 class="mt-2 text-2xl font-bold">Confirme ton adresse e-mail</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">Entre le code à six chiffres envoyé à <strong>{{ $email }}</strong>. Il expire dans 10 minutes.</p>
            @if (session('success'))<div role="status" class="mt-5 rounded-xl border border-emerald-800 bg-emerald-950/50 p-3 text-sm text-emerald-100">{{ session('success') }}</div>@endif
            @if ($errors->any())<div role="alert" class="mt-5 rounded-xl border border-red-800 bg-red-950/60 p-3 text-sm text-red-100">{{ $errors->first() }}</div>@endif
            @if (app()->environment('local') && config('mail.default') === 'log')<p class="mt-4 rounded-xl border border-amber-800 bg-amber-950/40 p-3 text-sm text-amber-100">Mode local : le code est dans <code>storage/logs/laravel.log</code>, car aucun envoi réel d’e-mail n’est configuré.</p>@endif
            <form method="POST" action="{{ route('admin.register.verify') }}" class="mt-6 space-y-4">@csrf<div><label for="otp" class="mb-1 block text-sm font-medium">Code à six chiffres</label><input id="otp" name="otp" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus class="w-full rounded-xl border border-slate-600 bg-slate-800 px-4 py-3 text-center text-2xl font-bold tracking-[0.4em]" placeholder="000000"></div><button class="w-full rounded-xl bg-amber-400 px-5 py-3 font-bold text-slate-950 hover:bg-amber-300">Vérifier et ouvrir l’administration</button></form>
            <form method="POST" action="{{ route('admin.register.resend') }}" class="mt-4 text-center">@csrf<button class="text-sm text-amber-300 hover:underline">Renvoyer un nouveau code</button></form>
        </section>
    </main>
</body>
</html>
