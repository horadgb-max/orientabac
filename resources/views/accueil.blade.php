<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Orientabac</title>
    <!-- Inclusion de Tailwind CSS pour un design moderne -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 font-sans text-gray-900">
    @include('partials.navigation')

    <!-- Section Héro (Hero Section) avec image dynamique -->
    <section class="max-w-7xl mx-auto px-4 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="bg-indigo-100 text-indigo-700 text-sm font-semibold px-3 py-1 rounded-full">Votre avenir commence ici</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mt-4 leading-tight">
                Trouvez la filière idéale selon votre série au <span class="text-indigo-600">Bac</span>.
            </h1>
            <p class="mt-4 text-lg text-gray-600">
                Orientabac vous accompagne pas à pas pour analyser vos options d'orientation universitaire en toute simplicité et efficacité.
            </p>
            <div class="mt-8 flex space-x-4">
                <!-- Redirige vers la page d'authentification -->
                <a href="{{ route('auth.index') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-medium shadow-lg hover:bg-indigo-700 transition">Commencer l'orientation</a>

                <!-- Redirige vers la nouvelle page "À propos / En savoir plus" -->
                <a href="{{ route('apropos') }}" class="border border-gray-300 text-gray-700 px-6 py-3 rounded-xl font-medium hover:bg-gray-100 transition">En savoir plus</a>
            </div>
        </div>
        <div>
        
            <!-- Image professionnelle et moderne (libre de droits) -->
             <img src="{{ asset('img/img1.jpg') }}" alt="Étudiants orientation" class="rounded-2xl shadow-2xl object-cover w-full h-96"> 
        </div>
    </section>

    <!-- Section Fonctionnalités rapides -->
    <section class="bg-white py-16 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6 rounded-xl bg-indigo-50">
                <div class="text-indigo-600 text-3xl font-bold mb-2">01</div>
                <h3 class="font-bold text-xl mb-2">Filtrez par série</h3>
                <p class="text-gray-600 text-sm">Entrez votre série de bac pour n'afficher que les filières qui vous sont accessibles.</p>
            </div>
            <div class="p-6 rounded-xl bg-indigo-50">
                <div class="text-indigo-600 text-3xl font-bold mb-2">02</div>
                <h3 class="font-bold text-xl mb-2">Guide Officiel</h3>
                <p class="text-gray-600 text-sm">Accédez aux données centralisées des universités et des quotas de bourses.</p>
            </div>
            <div class="p-6 rounded-xl bg-indigo-50">
                <div class="text-indigo-600 text-3xl font-bold mb-2">03</div>
                <h3 class="font-bold text-xl mb-2">Simple & Rapide</h3>
                <p class="text-gray-600 text-sm">Une interface fluide pensée pour vous guider sans stress vers vos choix.</p>
            </div>
        </div>
    </section>

    <!-- Pied de page -->
    <footer class="bg-gray-900 text-white py-8 text-center">
        <p class="text-gray-400 text-sm">&copy; 2026 Orientabac. Tous droits réservés.</p>
    </footer>

</body>

</html>
