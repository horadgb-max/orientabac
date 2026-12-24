<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace étudiant - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <div class="mx-auto max-w-7xl px-4 py-6 lg:flex lg:items-start lg:gap-6">
        @include('suivi.partials.sidebar')
        <main class="min-w-0 flex-1 py-2 lg:py-4">
        <a href="{{ route('dashboard') }}" class="text-sm text-emerald-300 hover:underline">← Retour à mon espace VIP</a>

        @if (session('success'))
            <div role="status" class="mt-5 rounded-xl border border-emerald-700 bg-emerald-950/70 p-4 text-emerald-100">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-xl border border-red-700 bg-red-950/70 p-4 text-red-100">
                <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <header class="mt-6 rounded-3xl border border-emerald-800 bg-gradient-to-r from-emerald-950 to-slate-900 p-7 sm:p-9">
            <span class="text-sm font-semibold uppercase tracking-wider text-emerald-300">Suivi universitaire</span>
            <h1 class="mt-2 text-3xl font-bold">Bienvenue dans ton espace étudiant, {{ $user->name }}</h1>
            @if ($followup->has_made_official_choices)
                <p class="mt-3 max-w-3xl leading-7 text-slate-300">Retrouve tes filières, mets à jour leur statut et garde en mémoire tes prochaines démarches.</p>
                <p class="mt-3 text-sm text-amber-200">Les statuts sont saisis par toi. Vérifie toujours les résultats et consignes officielles sur ApresMonBac et auprès des établissements.</p>
            @else
                <p class="mt-3 max-w-3xl leading-7 text-slate-300">Tu n’as pas encore fait tes choix officiels. Quand tu les auras faits, enregistre les filières ici pour démarrer ton suivi.</p>
                <a href="https://apresmonbac.bj" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex rounded-xl bg-emerald-500 px-5 py-3 font-bold text-slate-950 hover:bg-emerald-400">Aller sur ApresMonBac ↗</a>
            @endif
        </header>

        <section class="mt-6 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('forum.index') }}" class="rounded-2xl border border-slate-700 bg-slate-900 p-5 transition hover:border-emerald-600"><span class="text-2xl">💬</span><h2 class="mt-2 font-bold text-emerald-300">Forum étudiant</h2><p class="mt-1 text-sm text-slate-400">Pose tes questions et échange avec les autres étudiants.</p></a>
            <a href="{{ route('student-assistant.index') }}" class="rounded-2xl border border-slate-700 bg-slate-900 p-5 transition hover:border-emerald-600"><span class="text-2xl">🤖</span><h2 class="mt-2 font-bold text-emerald-300">Assistant d’orientation</h2><p class="mt-1 text-sm text-slate-400">Interroge le prototype sur tes filières et ton suivi.</p></a>
        </section>

        @if ($followup->has_made_official_choices)
            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-700 bg-slate-900 p-5"><p class="text-sm text-slate-400">Filières suivies</p><p class="mt-1 text-2xl font-bold text-emerald-300">{{ $filieres->count() }}</p></div>
                <div class="rounded-2xl border border-slate-700 bg-slate-900 p-5"><p class="text-sm text-slate-400">Démarches cochées</p><p class="mt-1 text-2xl font-bold text-emerald-300">{{ $completedTaskCount }} / {{ $tasks->count() }}</p></div>
                <a href="{{ route('student-followup.index') }}" class="flex items-center justify-center rounded-2xl border border-emerald-700 bg-emerald-950/40 p-5 text-center font-semibold text-emerald-300 transition hover:bg-emerald-900/50">Modifier mes filières</a>
            </div>

            <section class="mt-8 rounded-2xl border border-slate-700 bg-slate-900 p-6 sm:p-7">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div><p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Mon organisation</p><h2 class="mt-1 text-2xl font-bold">Prochaines démarches</h2></div>
                    <span class="text-sm text-slate-400">Coche chaque étape quand elle est faite.</span>
                </div>
                <div class="grid gap-3 md:grid-cols-2">
                    @forelse ($tasks as $task)
                        <form method="POST" action="{{ route('student-followup.toggle-task', $task->id) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_completed" value="{{ $task->is_completed ? 0 : 1 }}">
                            <button type="submit" class="flex min-h-20 w-full items-start gap-3 rounded-xl border p-4 text-left transition {{ $task->is_completed ? 'border-emerald-800 bg-emerald-950/40' : 'border-slate-700 bg-slate-800 hover:border-emerald-700' }}">
                                <span aria-hidden="true" class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded border {{ $task->is_completed ? 'border-emerald-400 bg-emerald-400 text-slate-950' : 'border-slate-500 text-transparent' }}">✓</span>
                                <span class="flex-1 text-sm {{ $task->is_completed ? 'text-emerald-100' : 'text-slate-200' }}">{{ $task->label }}
                                    @if ($task->completed_at)<span class="mt-1 block text-xs text-slate-400">Fait le {{ \Illuminate\Support\Carbon::parse($task->completed_at)->format('d/m/Y') }}</span>@endif
                                </span>
                            </button>
                        </form>
                    @empty
                        <p class="text-sm text-slate-400">Aucune démarche pour le moment.</p>
                    @endforelse
                </div>
            </section>

            <section class="mt-8">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div><p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Mes candidatures</p><h2 class="mt-1 text-2xl font-bold">Mes filières ({{ $filieres->count() }})</h2></div>
                    <a href="https://apresmonbac.bj" target="_blank" rel="noopener noreferrer" class="text-sm text-emerald-300 hover:underline">Vérifier sur ApresMonBac ↗</a>
                </div>
                <div class="grid gap-5 lg:grid-cols-2">
                    @forelse ($filieres as $filiere)
                        <article class="rounded-2xl border border-slate-700 bg-slate-900 p-5 sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-xl font-bold text-emerald-300">{{ $filiere->filiere }}</h3>
                                    <p class="mt-1 text-sm text-slate-300">{{ $filiere->universite }}</p>
                                    <p class="text-sm text-slate-400">{{ $filiere->etablissement }}</p>
                                </div>
                                <span class="rounded-full border border-emerald-700 bg-emerald-950/60 px-3 py-1 text-xs font-semibold text-emerald-200">{{ $trackingStatuses[$filiere->tracking_status] ?? 'À vérifier' }}</span>
                            </div>

                            <form method="POST" action="{{ route('student-followup.update-filiere', $filiere->id) }}" class="mt-5 space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="status-{{ $filiere->id }}" class="mb-1 block text-sm font-medium text-slate-300">Statut de ma filière</label>
                                    <select id="status-{{ $filiere->id }}" name="tracking_status[{{ $filiere->id }}]" required class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none">
                                        @foreach ($trackingStatuses as $value => $label)
                                            <option value="{{ $value }}" @selected(old('tracking_status.'.$filiere->id, $filiere->tracking_status) === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="note-{{ $filiere->id }}" class="mb-1 block text-sm font-medium text-slate-300">Ma note personnelle <span class="font-normal text-slate-500">(facultatif)</span></label>
                                    <textarea id="note-{{ $filiere->id }}" name="student_note[{{ $filiere->id }}]" rows="2" maxlength="2000" class="w-full rounded-lg border border-slate-600 bg-slate-800 px-3 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-emerald-500 focus:outline-none" placeholder="Ex. document à préparer, date à vérifier…">{{ old('student_note.'.$filiere->id, $filiere->student_note) }}</textarea>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <span class="text-xs text-slate-500">@if ($filiere->status_updated_at) Mis à jour le {{ \Illuminate\Support\Carbon::parse($filiere->status_updated_at)->format('d/m/Y à H:i') }} @else Pas encore mis à jour @endif</span>
                                    <button type="submit" class="rounded-lg bg-emerald-500 px-4 py-2 text-sm font-bold text-slate-950 transition hover:bg-emerald-400">Enregistrer</button>
                                </div>
                            </form>
                        </article>
                    @empty
                        <p class="rounded-xl border border-slate-700 bg-slate-900 p-5 text-slate-400">Aucune filière n’est enregistrée. <a href="{{ route('student-followup.index') }}" class="text-emerald-300 hover:underline">Compléter mon suivi</a>.</p>
                    @endforelse
                </div>
            </section>
        @else
            <section class="mt-7 rounded-2xl border border-slate-700 bg-slate-900 p-6 sm:p-7">
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Prochaine étape</p>
                <h2 class="mt-1 text-xl font-bold">Enregistrer tes choix quand ils seront faits</h2>
                <p class="mt-2 max-w-3xl text-slate-300">Après avoir choisi tes filières sur ApresMonBac, reviens ici. Tu pourras ensuite suivre leur statut et organiser tes démarches.</p>
                <a href="{{ route('student-followup.index') }}" class="mt-5 inline-flex rounded-xl border border-emerald-500 px-4 py-2.5 text-sm font-semibold text-emerald-300 hover:bg-emerald-500/10">Compléter mon suivi</a>
            </section>
        @endif

        <section id="opportunites" class="mt-8 rounded-2xl border border-slate-700 bg-slate-900 p-6 sm:p-7">
            <div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Sélectionnées pour ton parcours</p><h2 class="mt-1 text-2xl font-bold">Opportunités</h2></div><span class="text-sm text-slate-400">{{ $opportunities->count() }} disponible(s)</span></div>
            @if ($opportunities->isNotEmpty())
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    @foreach ($opportunities as $opportunity)
                        <article class="rounded-xl border border-slate-700 bg-slate-800 p-5">
                            <h3 class="font-bold text-emerald-200">{{ $opportunity->title }}</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-300">{{ $opportunity->description }}</p>
                            @if ($opportunity->deadline)<p class="mt-3 text-xs text-amber-200">Date limite indiquée : {{ \Illuminate\Support\Carbon::parse($opportunity->deadline)->format('d/m/Y') }}</p>@endif
                            @if ($opportunity->url)<a href="{{ $opportunity->url }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-block text-sm font-semibold text-emerald-300 hover:underline">Consulter l’opportunité ↗</a>@endif
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-4 text-sm leading-6 text-slate-400">Aucune opportunité n’est publiée pour tes filières pour le moment. Les nouvelles annonces ciblées apparaîtront ici.</p>
            @endif
        </section>
        </main>
    </div>
</body>
</html>
