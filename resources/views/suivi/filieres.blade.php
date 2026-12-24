<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes filières choisies - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <div class="mx-auto max-w-7xl px-4 py-6 lg:flex lg:items-start lg:gap-6">
        @include('suivi.partials.sidebar')
        <main class="min-w-0 flex-1 py-2 lg:py-4">
        <a href="{{ route('student-followup.index') }}" class="text-sm text-emerald-300 hover:underline">← Modifier ma réponse</a>
        <h1 class="mt-5 text-3xl font-bold">Quelles filières as-tu choisies ?</h1>
        <p class="mt-2 text-slate-300">Ajoute à ta liste les filières que tu as sélectionnées sur ApresMonBac.</p>

        @if (session('success')) <div role="status" class="mt-5 rounded-xl bg-emerald-900/60 p-4 text-emerald-100">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div role="alert" class="mt-5 rounded-xl bg-red-950/60 p-4 text-red-200">{{ $errors->first() }}</div> @endif

        <section class="mt-7 rounded-2xl border border-slate-700 bg-slate-900 p-5">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <h2 class="text-xl font-semibold">Ma liste <span class="text-sm font-normal text-slate-400">({{ $selectedFilieres->count() }})</span></h2>
                @if ($selectedFilieres->isNotEmpty())
                    <form method="POST" action="{{ route('student-followup.complete') }}">@csrf<button class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-emerald-400">Enregistrer et ouvrir mon espace</button></form>
                @endif
            </div>
            @if ($selectedFilieres->isEmpty())
                <p class="mt-3 text-sm text-slate-400">Aucune filière ajoutée pour le moment.</p>
            @else
                <ul class="mt-4 grid gap-3 md:grid-cols-2">
                    @foreach ($selectedFilieres as $filiere)
                        <li class="flex items-center justify-between gap-3 rounded-xl bg-slate-800 p-4">
                            <span><strong>{{ $filiere->filiere }}</strong><span class="block text-sm text-slate-400">{{ $filiere->universite }} · {{ $filiere->etablissement }}</span></span>
                            <form method="POST" action="{{ route('student-followup.remove', $filiere->id) }}">@csrf @method('DELETE')<button class="text-sm text-red-300 hover:underline">Retirer</button></form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <form method="GET" action="{{ route('student-followup.filieres') }}" class="mt-8 flex gap-2">
            <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher une filière, une université…" class="min-w-0 flex-1 rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500">
            <button class="rounded-xl border border-slate-600 px-5 py-3 hover:border-emerald-400">Rechercher</button>
        </form>

        <div class="mt-5 grid gap-4 md:grid-cols-2">
            @forelse ($filieres as $filiere)
                <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5">
                    <h2 class="font-bold text-emerald-300">{{ $filiere->filiere }}</h2>
                    <p class="mt-1 text-sm text-slate-300">{{ $filiere->universite }} · {{ $filiere->etablissement }}</p>
                    <form method="POST" action="{{ route('student-followup.add', $filiere->id) }}" class="mt-4">@csrf<input type="hidden" name="q" value="{{ $search }}"><button class="rounded-lg border border-emerald-500/60 px-3 py-2 text-sm text-emerald-300 hover:bg-emerald-500/10">Ajouter à ma liste</button></form>
                </article>
            @empty
                <p class="text-slate-400">Aucune filière correspondante.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $filieres->links() }}</div>
        </main>
    </div>
</body>
</html>
