<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">
    @include('partials.navigation')

    <!-- Contenu Principal -->
    <main class="max-w-5xl mx-auto px-4 py-16">
        
        <!-- En-tête de la page -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="bg-indigo-100 text-indigo-700 text-sm font-semibold px-3 py-1 rounded-full">À propos de la plateforme</span>
            <h1 class="text-4xl font-extrabold text-gray-900 mt-4 mb-4">Pourquoi Orientabac ?</h1>
            <p class="text-lg text-gray-600">
                Découvrez comment notre plateforme simplifie l'orientation post-bac et aide chaque bachelier à faire les meilleurs choix pour son avenir universitaire.
            </p>
        </div>

        <!-- Section Mission / Vision -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Notre Mission</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Obtenir son baccalauréat est une immense victoire, mais le véritable parcours du combattant commence souvent au moment de choisir sa filière universitaire. Entre les critères d'admission, les séries requises et les différentes universités, il est facile de se sentir perdu.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    <strong>Orientabac</strong> a été conçu pour centraliser l'information officielle, offrir un accès rapide aux filières adaptées à votre profil et vous guider pas à pas sans stress.
                </p>
            </div>
            <div class="bg-indigo-50 p-8 rounded-2xl border border-indigo-100">
                <h3 class="text-xl font-bold text-indigo-900 mb-4">Ce que nous offrons :</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <span class="text-indigo-600 font-bold mr-2">✓</span> Un filtrage intelligent basé sur votre série au bac.
                    </li>
                    <li class="flex items-start">
                        <span class="text-indigo-600 font-bold mr-2">✓</span> Un accès direct au guide officiel des universités et établissements.
                    </li>
                    <li class="flex items-start">
                        <span class="text-indigo-600 font-bold mr-2">✓</span> Une recherche rapide par mot-clé pour trouver instantanément une formation.
                    </li>
                    <li class="flex items-start">
                        <span class="text-indigo-600 font-bold mr-2">✓</span> Un espace personnel sécurisé pour centraliser vos choix.
                    </li>
                </ul>
            </div>
        </div>

        <!-- Appel à l'action final -->
        <div class="bg-indigo-600 rounded-3xl p-10 text-center text-white shadow-xl">
            <h2 class="text-3xl font-bold mb-4">Prêt à planifier votre avenir ?</h2>
            <p class="text-indigo-100 mb-8 max-w-xl mx-auto">Rejoignez dès maintenant Orientabac et explorez toutes les opportunités qui s'offrent à vous.</p>
            <a href="{{ route('auth.index') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-xl font-bold shadow-md hover:bg-gray-100 transition">Créer mon compte gratuitement</a>
        </div>

    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-900 text-white py-8 text-center mt-16">
        <p class="text-gray-400 text-sm">&copy; 2026 Orientabac. Tous droits réservés.</p>
    </footer>

</body>
</html>
