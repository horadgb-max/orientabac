<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection de mes Filières - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen">
    @include('partials.navigation')

    <div class="max-w-6xl mx-auto p-6">
        <!-- En-tête -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-extrabold text-emerald-400">🎯 Choisissez vos Filières</h1>
                <p class="text-sm text-slate-400">Voici toutes les filières compatibles avec votre Série : <span class="text-white font-bold">{{ $user->serie }}</span>. Cochez vos préférées.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-slate-800 text-slate-300 px-4 py-2 rounded-xl text-xs font-semibold border border-slate-700 hover:bg-slate-700 transition">
                ← Retour au tableau de bord
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulaire de sélection -->
        <form action="{{ route('selection.valider') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @forelse($filieres as $filiere)
                    <div class="bg-slate-800/80 border border-slate-700 rounded-2xl p-6 shadow-lg hover:border-emerald-500/50 transition flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-bold text-white">{{ $filiere->filiere ?? $filiere->nom_filiere ?? 'Filière' }}</h3>
                                <!-- Case à cocher pour sélectionner la filière -->
                                <label class="flex items-center space-x-2 cursor-pointer bg-slate-900 px-3 py-1.5 rounded-lg border border-slate-700 hover:border-emerald-500 transition">
                                    <input type="checkbox" name="filieres[]" value="{{ $filiere->id }}" class="w-4 h-4 text-emerald-500 rounded bg-slate-800 border-slate-700 focus:ring-emerald-500">
                                    <span class="text-xs font-semibold text-emerald-400">Sélectionner</span>
                                </label>
                            </div>
                            <p class="text-sm text-slate-300 mb-4">{{ $filiere->description ?? 'Aucune description disponible pour le moment.' }}</p>
                        </div>
                        <div class="border-t border-slate-700/80 pt-3 text-xs text-slate-400">
                            <p><strong>Établissements :</strong> <span class="text-emerald-300">{{ $filiere->universite ?? $filiere->ecoles ?? 'Non spécifié' }}</span></p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-12 bg-slate-800/40 rounded-2xl border border-slate-700">
                        <p class="text-slate-400">Aucune filière trouvée pour la série {{ $user->serie }} pour l'instant.</p>
                    </div>
                @endforelse
            </div>

            @if($filieres->count() > 0)
                <div class="flex justify-end">
                    <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold px-6 py-3 rounded-xl shadow-lg transition duration-200">
                        Enregistrer mes choix de filières →
                    </button>
                </div>
            @endif
        </form>
    </div>

</body>
</html>
