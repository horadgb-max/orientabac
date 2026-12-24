<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer mes notes - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-6">
    @include('partials.navigation')
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-8 bg-slate-800 p-6 rounded-2xl border border-slate-700">
            <div>
                <span class="bg-emerald-500/10 text-emerald-400 text-xs font-bold px-3 py-1 rounded-full border border-emerald-500/20">Espace Notes</span>
                <h1 class="text-2xl font-extrabold text-white mt-2">Saisie & Relevé de Notes</h1>
                <p class="text-sm text-slate-400">Adapté automatiquement pour la Série : <span class="text-emerald-400 font-bold uppercase">{{ $user->serie }}</span></p>
            </div>
            <a href="{{ route('espace') }}" class="text-xs bg-slate-700 hover:bg-slate-600 px-4 py-2 rounded-xl transition">← Retour</a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('notes.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- L'import automatique n'est pas activé; éviter de promettre un traitement inexistant. -->
            <div class="bg-slate-800/80 border border-slate-700 p-6 rounded-2xl shadow-xl">
                <h2 class="text-lg font-bold text-white mb-2">Saisie manuelle</h2>
                <p class="text-xs text-slate-400">L’import automatique d’un relevé n’est pas encore disponible. Saisis tes notes ci-dessous.</p>
            </div>

            <!-- Section 2 : Saisie manuelle des notes par matière de la série -->
            <div class="bg-slate-800/80 border border-slate-700 p-6 rounded-2xl shadow-xl">
                <h2 class="text-lg font-bold text-white mb-4">✍️ Saisie de vos notes (sur 20)</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($matieres as $matiere)
                        <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-700/60 flex flex-col justify-between">
                            <label class="text-sm font-semibold text-slate-300 mb-2">{{ $matiere }}</label>
                            <input type="number" step="0.01" min="0" max="20" name="notes[{{ $matiere }}]" value="{{ old('notes.'.$matiere) }}" placeholder="Ex: 14.5" class="bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-500">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold px-8 py-3.5 rounded-xl shadow-xl transition">
                    Enregistrer mes notes →
                </button>
            </div>
        </form>
    </div>
</body>
</html>
