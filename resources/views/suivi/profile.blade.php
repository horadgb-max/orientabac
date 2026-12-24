<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil et paramètres - Orientabac</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <div class="mx-auto max-w-7xl px-4 py-6 lg:flex lg:items-start lg:gap-6">
        @include('suivi.partials.sidebar')
        <main class="min-w-0 flex-1 space-y-6 py-2 lg:py-4">
            <header><p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Mon espace étudiant</p><h1 class="mt-2 text-3xl font-bold">Profil et paramètres</h1><p class="mt-2 text-slate-400">Gère les informations qui personnalisent ton espace.</p></header>
            @if (session('success'))<div role="status" class="rounded-xl border border-emerald-800 bg-emerald-950/60 p-4 text-emerald-100">{{ session('success') }}</div>@endif
            @if ($errors->any())<div role="alert" class="rounded-xl border border-red-800 bg-red-950/60 p-4 text-red-100"><ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

            <section class="rounded-2xl border border-slate-700 bg-slate-900 p-5 sm:p-7">
                <h2 class="text-xl font-bold">Mes informations</h2>
                <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-5">@csrf @method('PUT')
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <span class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-full border-4 border-emerald-500/70 bg-slate-800 text-3xl font-bold text-emerald-200">
                            @if ($user->profile_photo_url)<img src="{{ $user->profile_photo_url }}" alt="Ta photo de profil actuelle" class="h-full w-full object-cover">@else{{ mb_strtoupper(mb_substr($user->name ?: 'E', 0, 1)) }}@endif
                        </span>
                        <div class="min-w-0"><label for="photo" class="block text-sm font-semibold">Photo de profil</label><input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-500 file:px-3 file:py-2 file:font-semibold file:text-slate-950"><p class="mt-1 text-xs text-slate-500">JPG, PNG ou WebP, 2 Mo maximum.</p></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2"><label for="name" class="mb-1 block text-sm font-medium">Nom et prénom</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="160" autocomplete="name" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5 text-white focus:border-emerald-500 focus:outline-none"></div>
                        <div><label for="email" class="mb-1 block text-sm font-medium">Adresse e-mail</label><input id="email" type="email" value="{{ $user->email }}" disabled class="w-full cursor-not-allowed rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-400"><p class="mt-1 text-xs text-slate-500">L’adresse reste protégée. Sa modification demandera une vérification.</p></div>
                        <div><label for="serie" class="mb-1 block text-sm font-medium">Série au Bac</label><select id="serie" name="serie" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5 text-white focus:border-emerald-500 focus:outline-none"><option value="">Non renseignée</option>@foreach ($series as $serie)<option value="{{ $serie }}" @selected(old('serie', $user->serie) === $serie)>{{ $serie }}</option>@endforeach</select></div>
                    </div>
                    <button class="rounded-xl bg-emerald-500 px-5 py-3 font-bold text-slate-950 transition hover:bg-emerald-400">Enregistrer mon profil</button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-700 bg-slate-900 p-5 sm:p-7">
                <h2 class="text-xl font-bold">Sécurité</h2><p class="mt-1 text-sm text-slate-400">Choisis un mot de passe d’au moins 8 caractères avec des lettres et des chiffres.</p>
                <form method="POST" action="{{ route('student.profile.password') }}" class="mt-5 grid gap-4 sm:grid-cols-2">@csrf @method('PUT')
                    <div class="sm:col-span-2"><label for="current_password" class="mb-1 block text-sm font-medium">Mot de passe actuel</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5 text-white focus:border-emerald-500 focus:outline-none"></div>
                    <div><label for="password" class="mb-1 block text-sm font-medium">Nouveau mot de passe</label><input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5 text-white focus:border-emerald-500 focus:outline-none"></div>
                    <div><label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirmer le nouveau mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5 text-white focus:border-emerald-500 focus:outline-none"></div>
                    <div class="sm:col-span-2"><button class="rounded-xl border border-emerald-600 px-5 py-3 font-semibold text-emerald-300 transition hover:bg-emerald-950">Changer mon mot de passe</button></div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
