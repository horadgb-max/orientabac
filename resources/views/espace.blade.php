<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Filières - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 font-sans text-gray-900">
    @include('partials.navigation')

    <!-- Contenu Principal -->
    <main class="max-w-7xl mx-auto px-4 py-10">

        <!-- Message de bienvenue conditionnel -->
        @auth
            <div class="bg-indigo-600 rounded-2xl p-8 text-white shadow-lg mb-10 flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Bienvenue, {{ $user->name }} !</h1>
                    <p class="text-indigo-100 mt-2">Votre profil est configuré pour la <strong>Série {{ $user->serie }}</strong>.</p>
                </div>
                <a href="{{ route('payment.index') }}" class="mt-4 md:mt-0 bg-white text-indigo-600 hover:bg-indigo-50 font-bold px-6 py-3 rounded-xl text-sm transition shadow-lg flex items-center gap-2">
                    <span>Continuer Mon Orientation</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        @else
            <div class="bg-indigo-600 rounded-2xl p-8 text-white shadow-lg mb-10 flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Catalogue des filières universitaires</h1>
                    <p class="text-indigo-100 mt-2">Connectez-vous pour filtrer instantanément les résultats selon votre série de Bac.</p>
                </div>
                <a href="{{ route('auth.index') }}" class="mt-4 md:mt-0 bg-white text-indigo-600 hover:bg-indigo-50 font-bold px-6 py-3 rounded-xl text-sm transition shadow-lg">
                    Se connecter pour filtrer
                </a>
            </div>
        @endauth

        <!-- Section des filières -->
        <h2 class="text-2xl font-bold text-gray-900 mb-6">
            @auth Filières recommandées pour votre série ({{ $user->serie }}) @else Toutes les filières disponibles @endauth
        </h2>

        <form action="{{ route('filieres.index') }}" method="GET" role="search" class="mb-8 flex flex-col gap-3 sm:flex-row">
            <label for="search-filieres" class="sr-only">Rechercher une filière</label>
            <input
                id="search-filieres"
                type="search"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Rechercher une filière, une université, un établissement ou une série…"
                class="min-w-0 flex-1 rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
            >
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-indigo-700">Rechercher</button>
            @if (!empty($search))
                <a href="{{ route('filieres.index') }}" class="rounded-xl bg-gray-200 px-5 py-3 text-center font-medium text-gray-700 transition hover:bg-gray-300">Effacer</a>
            @endif
        </form>

        <p class="mb-4 text-sm text-gray-500">
            {{ $filieresCompatibles->count() }} résultat(s){{ !empty($search) ? ' pour « '.$search.' »' : '' }}
        </p>

        @if ($filieresParUniversite->isNotEmpty())
            <h3 class="mb-4 text-lg font-bold text-gray-800">Choisis une université</h3>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($filieresParUniversite as $universite => $filieresUniversite)
                    <button
                        type="button"
                        data-university-button="{{ $loop->index }}"
                        aria-controls="university-panel-{{ $loop->index }}"
                        aria-expanded="false"
                        class="flex min-h-20 items-center justify-between gap-3 rounded-xl border border-indigo-100 bg-white px-5 py-4 text-left shadow-sm transition hover:border-indigo-400 hover:bg-indigo-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        <span class="font-semibold text-indigo-900">{{ $universite }}</span>
                        <span class="shrink-0 rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">{{ $filieresUniversite->count() }}</span>
                    </button>
                @endforeach
            </div>

            @foreach ($filieresParUniversite as $universite => $filieresUniversite)
                <section id="university-panel-{{ $loop->index }}" data-university-panel="{{ $loop->index }}" class="mt-6 hidden rounded-2xl border border-indigo-100 bg-indigo-50/60 p-5 sm:p-7">
                    <h4 class="mb-5 text-xl font-bold text-indigo-900">{{ $universite }} <span class="text-sm font-medium text-gray-500">· {{ $filieresUniversite->count() }} filière(s)</span></h4>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($filieresUniversite as $filiere)
                            <article class="flex flex-col justify-between rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                                <div>
                                    @if (filled($filiere->bac_recommande) && !in_array(strtolower(trim($filiere->bac_recommande)), ['n/a', 'na', '-'], true))
                                        <span class="mb-3 inline-block rounded-md bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">Série : {{ $filiere->bac_recommande }}</span>
                                    @endif
                                    <h5 class="mb-2 text-lg font-bold text-gray-900">{{ $filiere->filiere }}</h5>
                                    <p class="mb-4 text-sm text-gray-600">{{ $filiere->etablissement ?? 'Établissement non spécifié' }}</p>
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 text-sm">
                                    <span class="text-gray-500">Quotas : <strong class="text-gray-800">{{ $filiere->quota_bourse ?? 'N/A' }}</strong></span>
                                    <span class="rounded bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-600">{{ $filiere->mode_entree ?? 'Concours' }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @else
            <div class="rounded-2xl bg-white p-8 text-center text-gray-500">
                <p>Aucune filière ne correspond à votre recherche ou à votre série pour le moment.</p>
            </div>
        @endif

    </main>

    <script>
        document.querySelectorAll('[data-university-button]').forEach((button) => {
            button.addEventListener('click', () => {
                const selectedIndex = button.dataset.universityButton;
                const selectedPanel = document.getElementById(`university-panel-${selectedIndex}`);
                const shouldOpen = selectedPanel.classList.contains('hidden');

                document.querySelectorAll('[data-university-panel]').forEach((panel) => panel.classList.add('hidden'));
                document.querySelectorAll('[data-university-button]').forEach((item) => item.setAttribute('aria-expanded', 'false'));

                if (shouldOpen) {
                    selectedPanel.classList.remove('hidden');
                    button.setAttribute('aria-expanded', 'true');
                    selectedPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>

</body>

</html>
