<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration des opportunités - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <main class="mx-auto max-w-6xl px-5 py-10">
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-emerald-300 hover:underline">← Retour à l’administration</a>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Administration</p>
        <h1 class="mt-2 text-3xl font-bold">Opportunités étudiantes</h1>
        <p class="mt-2 text-slate-300">Publie des offres et cible les étudiants qui suivent les filières sélectionnées.</p>

        @if (session('success'))<div role="status" class="mt-5 rounded-xl border border-emerald-800 bg-emerald-950/60 p-4 text-emerald-100">{{ session('success') }}</div>@endif
        @if ($errors->any())<div role="alert" class="mt-5 rounded-xl border border-red-800 bg-red-950/60 p-4 text-red-100"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <section class="mt-8 rounded-2xl border border-slate-700 bg-slate-900 p-6">
            <h2 class="text-xl font-bold">Publier une opportunité</h2>
            <form method="POST" action="{{ route('admin.opportunities.store') }}" class="mt-5 grid gap-4 md:grid-cols-2">
                @csrf
                <div class="md:col-span-2"><label for="title" class="mb-1 block text-sm font-medium">Titre</label><input id="title" name="title" value="{{ old('title') }}" required maxlength="180" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5" placeholder="Ex. Bourse de formation en... "></div>
                <div class="md:col-span-2"><label for="description" class="mb-1 block text-sm font-medium">Description et conditions</label><textarea id="description" name="description" rows="4" required maxlength="10000" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5" placeholder="Décris l’opportunité, les conditions et les démarches.">{{ old('description') }}</textarea></div>
                <div><label for="deadline" class="mb-1 block text-sm font-medium">Date limite (facultative)</label><input id="deadline" type="date" name="deadline" value="{{ old('deadline') }}" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5"></div>
                <div><label for="url" class="mb-1 block text-sm font-medium">Lien d’information (facultatif)</label><input id="url" type="url" name="url" value="{{ old('url') }}" maxlength="2048" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5" placeholder="https://..."></div>
                <fieldset class="md:col-span-2">
                    <legend class="mb-2 text-sm font-medium">Filières concernées</legend>
                    <p class="mb-3 text-xs text-slate-400">Les étudiants qui ont enregistré au moins une de ces filières verront l’opportunité.</p>
                    <select name="guide_ids[]" multiple size="8" required class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2 text-sm">
                        @foreach ($guides as $guide)
                            <option value="{{ $guide->id }}" @selected(in_array((string) $guide->id, (array) old('guide_ids', []), true))>{{ $guide->filiere }} — {{ $guide->universite }} / {{ $guide->etablissement }}</option>
                        @endforeach
                    </select>
                </fieldset>
                <label class="flex items-center gap-2 text-sm md:col-span-2"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', '1') === '1') class="accent-emerald-500"> Publier maintenant pour les étudiants concernés</label>
                <div class="md:col-span-2"><button class="rounded-xl bg-emerald-500 px-5 py-3 font-bold text-slate-950 hover:bg-emerald-400">Enregistrer l’opportunité</button></div>
            </form>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-bold">Opportunités publiées et brouillons</h2>
            <div class="mt-4 space-y-4">
                @forelse ($opportunities as $opportunity)
                    <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div><h3 class="text-lg font-bold">{{ $opportunity->title }}</h3><p class="mt-1 text-sm text-slate-300">{{ $opportunity->description }}</p><p class="mt-2 text-xs text-slate-400">{{ $opportunity->target_count }} filière(s) ciblée(s) · {{ $opportunity->deadline ? 'Date limite : '.\Illuminate\Support\Carbon::parse($opportunity->deadline)->format('d/m/Y') : 'Sans date limite' }}</p></div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $opportunity->is_published ? 'bg-emerald-950 text-emerald-300' : 'bg-amber-950 text-amber-300' }}">{{ $opportunity->is_published ? 'Publiée' : 'Brouillon' }}</span>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <form method="POST" action="{{ route('admin.opportunities.publish', $opportunity->id) }}">@csrf @method('PATCH')<input type="hidden" name="is_published" value="{{ $opportunity->is_published ? 0 : 1 }}"><button class="rounded-lg border border-slate-600 px-3 py-2 text-sm hover:border-emerald-500">{{ $opportunity->is_published ? 'Mettre en brouillon' : 'Publier' }}</button></form>
                            <form method="POST" action="{{ route('admin.opportunities.destroy', $opportunity->id) }}" onsubmit="return confirm('Supprimer cette opportunité ?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-900 px-3 py-2 text-sm text-red-300 hover:bg-red-950/50">Supprimer</button></form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl border border-slate-700 bg-slate-900 p-5 text-slate-400">Aucune opportunité n’a encore été créée.</p>
                @endforelse
            </div>
            <div class="mt-5">{{ $opportunities->links() }}</div>
        </section>
    </main>
</body>
</html>
