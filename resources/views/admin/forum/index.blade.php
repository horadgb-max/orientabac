<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Modération du forum - Orientabac</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <main class="mx-auto max-w-6xl px-5 py-10">
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-emerald-300 hover:underline">← Retour à l’administration</a>
        <h1 class="mt-5 text-3xl font-bold">Modération du forum</h1>
        <p class="mt-2 text-slate-300">Examine les discussions et réponses; la suppression est définitive.</p>
        @if (session('success'))<div role="status" class="mt-5 rounded-xl border border-emerald-800 bg-emerald-950/60 p-4 text-emerald-100">{{ session('success') }}</div>@endif

        <div class="mt-7 space-y-5">
            @forelse ($posts as $post)
                <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4"><div><h2 class="text-lg font-bold text-emerald-300">{{ $post->title }}</h2><p class="mt-1 text-xs text-slate-400">Par {{ $post->author_name }} · {{ \Illuminate\Support\Carbon::parse($post->created_at)->format('d/m/Y à H:i') }} · {{ $post->reply_count }} réponse(s) @if($post->filiere) · {{ $post->filiere }} @endif</p></div><form method="POST" action="{{ route('admin.forum.posts.destroy', $post->id) }}" onsubmit="return confirm('Supprimer ce sujet et toutes ses réponses ?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-900 px-3 py-2 text-sm text-red-300 hover:bg-red-950/50">Supprimer le sujet</button></form></div>
                    <p class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-200">{{ $post->body }}</p>
                    @if (($repliesByPost[$post->id] ?? collect())->isNotEmpty())
                        <div class="mt-5 space-y-3 border-l border-slate-700 pl-4">
                            @foreach ($repliesByPost[$post->id] as $reply)
                                <div class="rounded-lg bg-slate-800 p-4"><div class="flex flex-wrap items-start justify-between gap-3"><div><p class="text-xs font-semibold text-sky-300">{{ $reply->author_name }} · {{ \Illuminate\Support\Carbon::parse($reply->created_at)->format('d/m/Y à H:i') }}</p><p class="mt-2 whitespace-pre-line text-sm text-slate-200">{{ $reply->body }}</p></div><form method="POST" action="{{ route('admin.forum.replies.destroy', $reply->id) }}" onsubmit="return confirm('Supprimer cette réponse ?')">@csrf @method('DELETE')<button class="text-xs text-red-300 hover:underline">Supprimer la réponse</button></form></div></div>
                            @endforeach
                        </div>
                    @endif
                </article>
            @empty
                <p class="rounded-xl border border-slate-700 bg-slate-900 p-5 text-slate-400">Aucun sujet à modérer.</p>
            @endforelse
        </div>
        <div class="mt-5">{{ $posts->links() }}</div>
    </main>
</body>
</html>
