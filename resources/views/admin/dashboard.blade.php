<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Administration - Orientabac</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <main class="mx-auto max-w-6xl px-5 py-10">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-300">Console d’administration</p>
        <h1 class="mt-2 text-3xl font-extrabold">Bienvenue dans l’espace admin</h1>
        <p class="mt-2 text-slate-300">Gère les opportunités partagées avec les étudiants et veille aux échanges du forum.</p>

        <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5"><p class="text-sm text-slate-400">Comptes étudiants</p><p class="mt-2 text-3xl font-bold text-emerald-300">{{ $stats['students'] }}</p></article>
            <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5"><p class="text-sm text-slate-400">Discussions du forum</p><p class="mt-2 text-3xl font-bold text-sky-300">{{ $stats['discussions'] }}</p></article>
            <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5"><p class="text-sm text-slate-400">Opportunités publiées</p><p class="mt-2 text-3xl font-bold text-emerald-300">{{ $stats['published_opportunities'] }}</p></article>
            <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5"><p class="text-sm text-slate-400">Brouillons</p><p class="mt-2 text-3xl font-bold text-amber-300">{{ $stats['draft_opportunities'] }}</p></article>
        </section>

        <section class="mt-7 grid gap-4 md:grid-cols-2">
            <a href="{{ route('admin.opportunities.index') }}" class="rounded-2xl border border-emerald-800 bg-emerald-950/40 p-6 transition hover:bg-emerald-950/70"><span class="text-2xl">📣</span><h2 class="mt-2 text-xl font-bold text-emerald-200">Gérer les opportunités</h2><p class="mt-2 text-sm text-slate-300">Créer des annonces et les cibler selon les filières des étudiants.</p><span class="mt-4 inline-block text-sm font-semibold text-emerald-300">Ouvrir la gestion →</span></a>
            <a href="{{ route('admin.forum.index') }}" class="rounded-2xl border border-sky-900 bg-sky-950/30 p-6 transition hover:bg-sky-950/60"><span class="text-2xl">🛡️</span><h2 class="mt-2 text-xl font-bold text-sky-200">Modérer le forum</h2><p class="mt-2 text-sm text-slate-300">Consulter les discussions et retirer les sujets ou réponses inappropriés.</p><span class="mt-4 inline-block text-sm font-semibold text-sky-300">Ouvrir la modération →</span></a>
        </section>

        <section class="mt-9 rounded-2xl border border-slate-700 bg-slate-900 p-6">
            <div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-xl font-bold">Discussions récentes</h2><a href="{{ route('admin.forum.index') }}" class="text-sm text-sky-300 hover:underline">Tout modérer →</a></div>
            <div class="mt-4 divide-y divide-slate-800">
                @forelse ($recentPosts as $post)
                    <div class="flex flex-wrap justify-between gap-2 py-3"><div><p class="font-semibold">{{ $post->title }}</p><p class="text-sm text-slate-400">Par {{ $post->author_name }}</p></div><span class="text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($post->created_at)->format('d/m/Y à H:i') }}</span></div>
                @empty
                    <p class="py-4 text-sm text-slate-400">Aucune discussion pour le moment.</p>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
