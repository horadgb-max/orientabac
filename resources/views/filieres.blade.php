<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorer les filières - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">
    @include('partials.navigation')

    <!-- Contenu Principal -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        <div class="text-center mb-10">
            <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900">Guide des Filières Universitaires</h1>
            <p class="text-gray-600 mt-2">Découvrez l'ensemble des formations disponibles répertoriées dans la base de données.</p>
        </div>

        <!-- Barre de recherche moderne -->
        <div class="max-w-xl mx-auto mb-12">
            <form action="{{ route('filieres.index') }}" method="GET" class="flex gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher par filière, université, série..." class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:outline-none bg-white shadow-sm">
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-indigo-700 transition shadow-sm">Rechercher</button>
                @if(isset($search) && $search)
                    <a href="{{ route('filieres.index') }}" class="bg-gray-200 text-gray-700 px-4 py-3 rounded-xl font-medium hover:bg-gray-300 transition flex items-center">Réinitialiser</a>
                @endif
            </form>
        </div>

        <!-- Grille des filières -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($filieres as $filiere)
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Badge de l'université et de la série -->
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">{{ $filiere->universite ?? 'Université' }}</span>
                            @if (filled($filiere->bac_recommande) && !in_array(strtolower(trim($filiere->bac_recommande)), ['n/a', 'na', '-'], true))
                                <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-md">Série : {{ $filiere->bac_recommande }}</span>
                            @endif
                        </div>

                        <!-- Nom de la filière -->
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $filiere->filiere ?? 'Nom de la filière' }}</h3>
                        
                        <!-- Établissement / Localisation -->
                        <p class="text-gray-600 text-sm mb-4 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            {{ $filiere->etablissement ?? 'Établissement non spécifié' }}
                        </p>
                    </div>

                    <!-- Infos complémentaires (Quota / Mode d'entrée) -->
                    <div class="border-t border-gray-100 pt-4 mt-4 flex justify-between items-center text-sm">
                        <span class="text-gray-500">Quotas bourses : <strong class="text-gray-800">{{ $filiere->quota_bourse ?? 'N/A' }}</strong></span>
                        <span class="text-indigo-600 font-medium text-xs bg-indigo-50 px-2 py-1 rounded">{{ $filiere->mode_entree ?? 'Concours / Étude' }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Aucune filière ne correspond à votre recherche.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-900 text-white py-8 text-center mt-16">
        <p class="text-gray-400 text-sm">&copy; 2026 Orientabac. Tous droits réservés.</p>
    </footer>

</body>
</html>
