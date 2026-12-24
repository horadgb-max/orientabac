<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon suivi universitaire - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <div class="mx-auto max-w-7xl px-4 py-6 lg:flex lg:items-start lg:gap-6">
        @include('suivi.partials.sidebar')
        <main class="min-w-0 flex-1 py-2 lg:py-4">
        <a href="{{ route('dashboard') }}" class="text-sm text-emerald-300 hover:underline">← Retour à mon espace VIP</a>
        <section class="mt-6 rounded-3xl border border-slate-700 bg-slate-900 p-7 shadow-xl md:p-10">
            <span class="text-sm font-semibold uppercase tracking-wider text-emerald-400">Suivi universitaire</span>
            <h1 class="mt-3 text-3xl font-bold">As-tu déjà fait tes choix sur ApresMonBac ?</h1>
            <p class="mt-3 leading-7 text-slate-300">Indique-nous si tu as déjà sélectionné tes filières sur la plateforme officielle. Nous pourrons ensuite les garder dans ton espace étudiant.</p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-500/40 bg-red-950/50 p-4 text-sm text-red-200">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('student-followup.status') }}" class="mt-8 space-y-4">
                @csrf
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-700 p-4 hover:border-emerald-500">
                    <input type="radio" name="has_made_choices" value="yes" required @checked(old('has_made_choices') === 'yes' || ($followup && $followup->has_made_official_choices)) class="mt-1 accent-emerald-500">
                    <span><strong>Oui, j’ai déjà fait mes choix</strong><span class="mt-1 block text-sm text-slate-400">Je vais indiquer les filières que j’ai choisies.</span></span>
                </label>
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-700 p-4 hover:border-emerald-500">
                    <input type="radio" name="has_made_choices" value="no" required @checked(old('has_made_choices') === 'no' || ($followup && !$followup->has_made_official_choices)) class="mt-1 accent-emerald-500">
                    <span><strong>Pas encore</strong><span class="mt-1 block text-sm text-slate-400">Je pourrai compléter mon suivi après avoir fait mes choix.</span></span>
                </label>
                <button class="w-full rounded-xl bg-emerald-500 px-5 py-3 font-bold text-slate-950 hover:bg-emerald-400">Continuer</button>
            </form>
        </section>
        </main>
    </div>
</body>
</html>
