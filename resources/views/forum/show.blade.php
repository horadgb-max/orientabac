<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Discussion - Orientabac</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <div class="mx-auto max-w-7xl px-4 py-6 lg:flex lg:items-start lg:gap-6">
        @include('suivi.partials.sidebar')
        <main class="min-w-0 flex-1 py-2 lg:py-4">
        <a href="{{ route('forum.index') }}" class="text-sm text-emerald-300 hover:underline">← Retour au forum</a>
        @if (session('success'))<div role="status" class="mt-5 rounded-xl border border-emerald-800 bg-emerald-950/60 p-4 text-emerald-100">{{ session('success') }}</div>@endif
        <article class="mt-6 rounded-2xl border border-slate-700 bg-slate-900 p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4"><h1 class="text-2xl font-bold text-emerald-300">{{ $post->title }}</h1>@if ((int) $post->user_id === auth()->id() || $canModerate)<form method="POST" action="{{ route('forum.posts.destroy', $post->id) }}" onsubmit="return confirm('Supprimer ce sujet et ses réponses ?')">@csrf @method('DELETE')<button class="text-sm text-red-300 hover:underline">Supprimer</button></form>@endif</div>
            @if ($post->filiere)<p class="mt-2 text-sm text-emerald-200">{{ $post->filiere }} · {{ $post->universite }}</p>@endif
            <p class="mt-4 whitespace-pre-line leading-7 text-slate-200">{{ $post->body }}</p>
            <p class="mt-5 text-xs text-slate-500">Par {{ $post->author_name }} · {{ \Illuminate\Support\Carbon::parse($post->created_at)->format('d/m/Y à H:i') }}</p>
        </article>

        <section class="mt-8"><h2 class="text-xl font-bold">Réponses ({{ $replies->count() }})</h2><div class="mt-4 space-y-3">
            @forelse ($replies as $reply)
                <article class="rounded-xl border border-slate-700 bg-slate-900 p-5"><div class="flex justify-between gap-4"><p class="text-sm font-semibold text-emerald-300">{{ $reply->author_name }}</p>@if ((int) $reply->user_id === auth()->id() || $canModerate)<form method="POST" action="{{ route('forum.replies.destroy', $reply->id) }}" onsubmit="return confirm('Supprimer cette réponse ?')">@csrf @method('DELETE')<button class="text-xs text-red-300 hover:underline">Supprimer</button></form>@endif</div><p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-200">{{ $reply->body }}</p><p class="mt-3 text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($reply->created_at)->format('d/m/Y à H:i') }}</p></article>
            @empty
                <p class="text-sm text-slate-400">Pas encore de réponse.</p>
            @endforelse
        </div></section>

        <section class="mt-7 rounded-2xl border border-slate-700 bg-slate-900 p-6"><h2 class="text-lg font-bold">Répondre</h2>@if ($errors->any())<div role="alert" class="mt-3 text-sm text-red-300">{{ $errors->first() }}</div>@endif<form method="POST" action="{{ route('forum.replies.store', $post->id) }}" class="mt-4 space-y-3">@csrf<textarea name="body" rows="4" maxlength="4000" required class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5" placeholder="Écris ta réponse…">{{ old('body') }}</textarea><button class="rounded-xl bg-emerald-500 px-5 py-3 font-bold text-slate-950 hover:bg-emerald-400">Publier ma réponse</button></form></section>
        </main>
    </div>
</body>
</html>
