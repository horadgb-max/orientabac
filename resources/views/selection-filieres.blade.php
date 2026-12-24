<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection des Filières - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-6">
    @include('partials.navigation')
    <div class="max-w-5xl mx-auto">
        
        <!-- Barre de recherche (Formulaire GET séparé pour filtrer la liste) -->
        <form method="GET" action="{{ route('selection.filieres') }}" class="mb-8 flex gap-4">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Filtrer par nom de filière, université, établissement..." class="flex-1 bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-emerald-500 shadow-inner">
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-white font-semibold px-6 py-3 rounded-xl text-sm transition shadow-lg">
                Rechercher
            </button>
            @if(!empty($search))
                <a href="{{ route('selection.filieres') }}" class="bg-rose-500/10 border border-rose-500/30 text-rose-400 font-semibold px-4 py-3 rounded-xl text-sm flex items-center justify-center transition hover:bg-rose-500/20">
                    Réinitialiser
                </a>
            @endif
        </form>

        @if(session('error'))
            <div class="mb-6 bg-rose-500/10 border border-rose-500/30 text-rose-300 p-4 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- Formulaire unique pour les checkboxes ET le bouton de validation -->
        <form action="{{ route('selection.valider') }}" method="POST">
            @csrf

            <!-- En-tête avec le bouton de validation -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 bg-slate-800 p-6 rounded-2xl border border-slate-700 gap-4">
                <div>
                    <span class="bg-emerald-500/10 text-emerald-400 text-xs font-bold px-3 py-1 rounded-full border border-emerald-500/20">Étape 1 : Choix</span>
                    <h1 class="text-2xl font-extrabold text-white mt-2">Sélectionnez vos filières</h1>
                    <p class="text-sm text-slate-400">Série actuelle : <span class="text-emerald-400 font-bold uppercase">{{ $user->serie }}</span></p>
                </div>
                
                <div class="flex items-center gap-3 w-full md:w-auto justify-between md:justify-end">
                    <a href="{{ route('espace') }}" class="text-xs bg-slate-700 hover:bg-slate-600 px-4 py-3 rounded-xl transition text-slate-200">← Retour</a>
                    
                    @if($filieres->count() > 0)
                        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold px-6 py-3 rounded-xl shadow-xl transition text-sm flex items-center gap-2">
                            <span>Valider mes choix</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
            
            <!-- Grille des filières -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @forelse($filieres as $filiere)
                    <label class="bg-slate-800/80 border border-slate-700 hover:border-emerald-500/50 rounded-2xl p-6 shadow-xl transition cursor-pointer flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xs font-semibold bg-emerald-500/10 text-emerald-400 px-2.5 py-1 rounded-lg">{{ $filiere->universite ?? 'Université' }}</span>
                                <input type="checkbox" name="filieres[]" value="{{ $filiere->id }}" class="w-5 h-5 text-emerald-500 rounded bg-slate-900 border-slate-700 focus:ring-emerald-500">
                            </div>
                            <h3 class="text-lg font-bold text-white mb-2">{{ $filiere->filiere ?? 'Nom de filière' }}</h3>
                            <p class="text-sm text-slate-300 mb-4">{{ $filiere->etablissement ?? 'Établissement non spécifié' }}</p>
                        </div>
                        <div class="border-t border-slate-700 pt-3 text-xs text-slate-400 flex justify-between">
                            <span>Type : <span class="text-emerald-300">{{ $filiere->type_etablissement ?? 'Public/Privé' }}</span></span>
                            <span>Entrée : <span class="text-emerald-300">{{ $filiere->mode_entree ?? 'Concours/Sélection' }}</span></span>
                        </div>
                    </label>
                @empty
                    <div class="col-span-2 text-center py-12 bg-slate-800/40 rounded-2xl border border-slate-700">
                        <p class="text-slate-400">Aucune filière trouvée pour votre recherche.</p>
                    </div>
                @endforelse
            </div>
        </form>

    </div>
</body>
</html>
