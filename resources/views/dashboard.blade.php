<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js pour gérer facilement la fluidité du carrousel si besoin, ou JS pur -->
</head>

<body class="{{ $user->is_paid ? 'bg-slate-900 text-slate-100' : 'bg-gray-50 text-gray-900' }} min-h-screen transition-colors duration-500">
    @include('partials.navigation')

    <div class="max-w-6xl mx-auto p-6">

        @if(session('success'))
            <div role="status" class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if($user->is_paid)
        <!-- ================================================= -->
        <!-- ESPACE POST-PAIEMENT (Accès Avancé & Ambiance Pro) -->
        <!-- ================================================= -->

        <!-- En-tête de bienvenue VIP -->
        <div class="bg-gradient-to-r from-emerald-800 to-teal-900 rounded-3xl p-8 text-white shadow-2xl mb-8 flex flex-col md:flex-row justify-between items-center border border-emerald-700/50">
            <div>
                <div class="flex items-center space-x-2 mb-2">
                    <span class="bg-emerald-500 text-slate-950 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Accès Avancé Actif</span>
                    <span class="text-xs text-emerald-300">✓ Paiement vérifié</span>
                </div>
                <h1 class="text-3xl font-extrabold">Ravi de vous revoir, {{ $user->name }} !</h1>
                <p class="text-emerald-100 mt-2">Votre espace complet est débloqué pour la série <strong>{{ $user->serie }}</strong>.</p>
            </div>

            <!-- Barre de progression "Profil complété" -->
            <div class="mt-6 md:mt-0 bg-slate-900/60 backdrop-blur-md p-5 rounded-2xl border border-emerald-700/40 w-full md:w-72">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-semibold text-emerald-300 uppercase tracking-wider">Suivi de mes choix</span>
                    <span class="text-xs font-bold text-white">{{ $followupProgress }}%</span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-2.5 overflow-hidden" role="progressbar" aria-label="Progression du suivi de mes choix" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $followupProgress }}">
                    <div class="bg-emerald-400 h-2.5 rounded-full transition-all duration-1000" style="width: {{ $followupProgress }}%"></div>
                </div>
                <p class="text-[11px] text-slate-400 mt-2">
                    @if ($studentFollowup && $studentFollowup->has_made_official_choices)
                        @if ($followupProgress === 100)
                            Tes filières sont enregistrées et toutes les démarches sont cochées.
                        @else
                            Tes filières sont enregistrées. Coche les démarches terminées dans ton espace étudiant.
                        @endif
                    @elseif ($studentFollowup)
                        Réponse enregistrée. Revenez après vos choix sur ApresMonBac pour compléter le suivi.
                    @else
                        Indiquez si vous avez déjà fait vos choix sur ApresMonBac.
                    @endif
                </p>
                <a href="{{ $studentFollowup && $studentFollowup->has_made_official_choices ? route('student-followup.space') : route('student-followup.index') }}" class="mt-3 inline-block text-xs font-semibold text-emerald-300 hover:underline">{{ $studentFollowup && $studentFollowup->has_made_official_choices ? 'Ouvrir mon espace étudiant →' : 'Continuer mon suivi →' }}</a>
            </div>
        </div>

        <!-- SECTION : Métiers et débouchés -->
        <div class="mb-10">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-emerald-400 flex items-center space-x-2">
                    <span>🚀 Métiers et débouchés</span>
                </h2>
                <a href="{{ route('metiers.avenir') }}" class="text-xs font-semibold text-emerald-300 hover:underline">Voir le catalogue complet →</a>
            </div>

            <!-- Conteneur du carrousel -->
            <div class="relative overflow-hidden rounded-2xl bg-slate-800/60 border border-slate-700 p-6 shadow-lg">
                <div id="carousel-metiers" class="flex transition-transform duration-700 ease-in-out">
                    @foreach($metiers as $index => $metier)
                    <div class="w-full flex-shrink-0 px-2">
                        <div class="bg-slate-800 border border-slate-700/80 rounded-xl p-6 flex flex-col justify-between">
                            <div>
                                <span class="inline-block bg-emerald-500/10 text-emerald-400 text-xs font-semibold px-3 py-1 rounded-full mb-3 border border-emerald-500/20">
                                    {{ $metier->secteur }}
                                </span>
                                <h3 class="text-xl font-bold text-white mb-2">{{ $metier->titre }}</h3>
                                <p class="text-slate-300 text-sm mb-4">{{ $metier->description }}</p>
                            </div>
                            <div class="border-t border-slate-700 pt-4 mt-2">
                                <p class="text-xs text-slate-400"><strong>Écoles recommandées :</strong> <span class="text-emerald-300">{{ $metier->ecoles }}</span></p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Fonctionnalités avancées -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            <article class="flex h-full flex-col rounded-2xl border border-slate-700 bg-slate-800 p-6 shadow-lg transition hover:border-emerald-500/50">
                <h3 class="mb-2 text-lg font-bold text-emerald-400">🎯 Sélection & Universités</h3>
                <p class="mb-5 flex-1 text-sm text-slate-300">Choisissez vos filières et visualisez les universités compatibles avec vos critères.</p>
                <a href="{{ route('selection.filieres') }}" class="text-xs font-semibold text-emerald-400 hover:underline">Accéder à la sélection →</a>
            </article>

            <article class="flex h-full flex-col rounded-2xl border border-slate-700 bg-slate-800 p-6 shadow-lg transition hover:border-emerald-500/50">
                <h3 class="mb-2 text-lg font-bold text-emerald-400">📊 Notes & Moyennes</h3>
                <p class="mb-5 flex-1 text-sm text-slate-300">Saisissez vos notes pour obtenir une estimation indicative de votre classement.</p>
                <a href="{{ route('notes.form') }}" class="text-xs font-semibold text-emerald-400 hover:underline">Gérer mes notes →</a>
            </article>

            <article class="flex h-full flex-col rounded-2xl border border-slate-700 bg-slate-800 p-6 shadow-lg transition hover:border-emerald-500/50">
                <h3 class="mb-2 text-lg font-bold text-emerald-400">🎓 Suivi Universitaire</h3>
                <p class="mb-5 flex-1 text-sm text-slate-300">Enregistrez les filières choisies sur ApresMonBac et retrouvez-les dans votre espace étudiant.</p>
                <a href="{{ route('student-followup.index') }}" class="text-xs font-semibold text-emerald-400 hover:underline">Ouvrir mon suivi →</a>
            </article>
        </div>
    </div>

    <!-- Script JavaScript pour le carrousel automatique (toutes les 5 secondes) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('carousel-metiers');
            if (!carousel) return;
            const items = carousel.children;
            let currentIndex = 0;
            const totalItems = items.length;

            function nextSlide() {
                currentIndex = (currentIndex + 1) % totalItems;
                carousel.style.transform = `translateX(-${currentIndex * 100}%)`;
            }

            // Défilement automatique toutes les 5 secondes
            setInterval(nextSlide, 5000);
        });
    </script>

    @else
    <!-- ================================================= -->
    <!-- ESPACE AVANT PAIEMENT (Ambiance Standard) -->
    <!-- ================================================= -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl mb-8 flex flex-col md:flex-row justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold">Bienvenue, {{ $user->name }} !</h1>
            <p class="text-indigo-100 mt-2">Votre profil est configuré pour la **Série {{ $user->serie }}**.</p>
        </div>

        <div class="mt-6 md:mt-0">
            <a href="{{ route('payment.index') }}" class="bg-white text-indigo-700 px-6 py-3 rounded-xl font-semibold shadow-md hover:bg-indigo-50 transition flex items-center space-x-2">
                <span>Continuer mon orientation (Paiement)</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Débloquez votre potentiel</h3>
        <p class="text-gray-600 text-sm max-w-md mx-auto mb-6">Procédez au paiement pour accéder aux métiers d'avenir, aux quotas de bourses, au calcul de vos moyennes et au suivi personnalisé.</p>
        <a href="{{ route('payment.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-indigo-700 transition">
            Voir les options de paiement
        </a>
    </div>
    @endif

    </div>

</body>

</html>
