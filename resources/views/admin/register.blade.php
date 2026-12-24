<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Inscription administrateur - Orientabac</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <main class="mx-auto max-w-xl px-5 py-10">
        <a href="{{ route('auth.index') }}" class="text-sm text-emerald-300 hover:underline">← Retour à la connexion</a>
        <section class="mt-5 rounded-3xl border border-amber-900/70 bg-slate-900 p-7 shadow-xl sm:p-9">
            <p class="text-sm font-semibold uppercase tracking-wider text-amber-300">Accès réservé</p>
            <h1 class="mt-2 text-2xl font-bold">Créer le compte administrateur</h1>
            <p class="mt-2 text-sm leading-6 text-slate-300">Cette inscription distincte est réservée aux adresses autorisées par Orientabac et doit être confirmée par un code e-mail.</p>

            @if ($errors->any())<div role="alert" class="mt-5 rounded-xl border border-red-800 bg-red-950/60 p-4 text-sm text-red-100"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

            <form method="POST" action="{{ route('admin.register.send-code') }}" class="mt-6 space-y-4">
                @csrf
                <div><label for="first_name" class="mb-1 block text-sm font-medium">Prénom</label><input id="first_name" name="first_name" value="{{ old('first_name') }}" required maxlength="80" autocomplete="given-name" class="w-full rounded-xl border border-slate-600 bg-slate-800 px-4 py-3" placeholder="Jean"></div>
                <div><label for="last_name" class="mb-1 block text-sm font-medium">Nom</label><input id="last_name" name="last_name" value="{{ old('last_name') }}" required maxlength="80" autocomplete="family-name" class="w-full rounded-xl border border-slate-600 bg-slate-800 px-4 py-3" placeholder="D'Almeida"></div>
                <div><label for="email" class="mb-1 block text-sm font-medium">Adresse administrateur autorisée</label>
                    @if (count($adminEmails) === 1)
                        <input id="email" type="email" name="email" value="{{ old('email', $adminEmails[0]) }}" readonly class="w-full rounded-xl border border-slate-700 bg-slate-800/70 px-4 py-3 text-emerald-200">
                    @else
                        <select id="email" name="email" required class="w-full rounded-xl border border-slate-600 bg-slate-800 px-4 py-3"><option value="">Sélectionne ton adresse autorisée</option>@foreach ($adminEmails as $adminEmail)<option value="{{ $adminEmail }}" @selected(old('email') === $adminEmail)>{{ $adminEmail }}</option>@endforeach</select>
                    @endif
                </div>
                <div><label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-600 bg-slate-800 px-4 py-3" placeholder="8 caractères minimum, lettres et chiffres"></div>
                <div><label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirmer le mot de passe</label><input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-600 bg-slate-800 px-4 py-3"></div>
                <button class="w-full rounded-xl bg-amber-400 px-5 py-3 font-bold text-slate-950 hover:bg-amber-300">Recevoir le code de vérification</button>
            </form>
        </section>
    </main>
</body>
</html>
