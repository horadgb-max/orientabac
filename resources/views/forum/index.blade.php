<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum étudiant - Orientabac</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <div class="mx-auto max-w-7xl px-4 py-6 lg:flex lg:items-start lg:gap-6">
        @include('suivi.partials.sidebar')
        <main class="min-w-0 flex-1 py-2 lg:py-4">
        <a href="{{ route('student-followup.space') }}" class="text-sm text-emerald-300 hover:underline">← Mon espace étudiant</a>
        <header class="mt-5"><p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Communauté Orientabac</p><h1 class="mt-2 text-3xl font-bold">Forum étudiant</h1><p class="mt-2 text-slate-300">Pose une question et échange avec d’autres étudiants sur leur orientation.</p></header>
        @if (session('success'))<div role="status" class="mt-5 rounded-xl border border-emerald-800 bg-emerald-950/60 p-4 text-emerald-100">{{ session('success') }}</div>@endif
        @if ($errors->any())<div role="alert" class="mt-5 rounded-xl border border-red-800 bg-red-950/60 p-4 text-red-100"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <section class="mt-7 rounded-2xl border border-slate-700 bg-slate-900 p-6">
            <h2 class="text-xl font-bold">Démarrer une discussion</h2>
            <form method="POST" action="{{ route('forum.posts.store') }}" class="mt-4 space-y-4">@csrf
                <div><label for="title" class="mb-1 block text-sm font-medium">Sujet</label><input id="title" name="title" value="{{ old('title') }}" maxlength="150" required class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5" placeholder="Ex. Comment préparer mon inscription ?"></div>
                <div><label for="body" class="mb-1 block text-sm font-medium">Message</label><textarea id="body" name="body" rows="4" maxlength="6000" required class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5" placeholder="Explique ta question ou partage ton expérience…">{{ old('body') }}</textarea></div>
                @if ($selectedGuides->isNotEmpty())
                    <div><label for="guide_id" class="mb-1 block text-sm font-medium">Filière concernée (facultatif)</label><select id="guide_id" name="guide_id" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5"><option value="">Discussion générale</option>@foreach ($selectedGuides as $guide)<option value="{{ $guide->id }}" @selected(old('guide_id') == $guide->id)>{{ $guide->filiere }} — {{ $guide->universite }}</option>@endforeach</select></div>
                @endif
                <button class="rounded-xl bg-emerald-500 px-5 py-3 font-bold text-slate-950 hover:bg-emerald-400">Publier le sujet</button>
            </form>
        </section>

        <section class="mt-9"><h2 class="text-xl font-bold">Discussions récentes</h2><div class="mt-4 space-y-3">
            @forelse ($posts as $post)
                <a href="{{ route('forum.show', $post->id) }}" class="block rounded-2xl border border-slate-700 bg-slate-900 p-5 transition hover:border-emerald-700">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><h3 class="text-lg font-bold text-emerald-300">{{ $post->title }}</h3><p class="mt-1 line-clamp-2 text-sm text-slate-300">{{ $post->body }}</p></div><span class="rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-300">{{ $post->reply_count }} réponse(s)</span></div>
                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-400"><span>Par {{ $post->author_name }}</span><span>{{ \Illuminate\Support\Carbon::parse($post->created_at)->format('d/m/Y à H:i') }}</span>@if ($post->filiere)<span>{{ $post->filiere }} · {{ $post->universite }}</span>@endif</div>
                </a>
            @empty
                <p class="rounded-xl border border-slate-700 bg-slate-900 p-5 text-slate-400">Aucune discussion pour l’instant. Lance la première.</p>
            @endforelse
        </div><div class="mt-5">{{ $posts->links() }}</div></section>
        </main>
    </div>
</body>
</html>
