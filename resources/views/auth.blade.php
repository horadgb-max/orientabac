<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion & Inscription - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 font-sans text-gray-900 flex min-h-screen flex-col items-center justify-center">
    @include('partials.navigation')

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden p-8 m-4">

        <!-- En-tête -->
        <div class="text-center mb-8">
            <a href="{{ route('accueil') }}" class="text-2xl font-extrabold text-indigo-600">Orientabac</a>
            <p class="text-gray-500 text-sm mt-1">Votre guide d'orientation universitaire</p>
        </div>

        <!-- Boutons de bascule (Tabs) -->
        <div class="flex bg-gray-100 p-1 rounded-xl mb-6">
            <button id="tab-login" onclick="switchTab('login')" class="flex-1 py-2 text-sm font-semibold rounded-lg bg-white text-indigo-600 shadow-sm transition">Connexion</button>
            <button id="tab-register" onclick="switchTab('register')" class="flex-1 py-2 text-sm font-semibold rounded-lg text-gray-500 transition">Inscription</button>
        </div>

        @if (session('success'))
            <div role="status" class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <!-- Formulaire de Connexion -->
        <form id="form-login" action="{{ route('auth.login') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="form_type" value="login">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse email</label>
                <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="username" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="votre@email.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input type="password" name="password" required autocomplete="current-password" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="••••••••">
            </div>
            <div class="-mt-2 text-right">
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-indigo-600 hover:underline">Mot de passe oublié ?</a>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-medium hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">Se connecter</button>
        </form>

        <!-- Formulaire d'Inscription -->
        <form id="form-register" action="{{ route('auth.register') }}" method="POST" class="space-y-4 hidden">
            @csrf
            <input type="hidden" name="form_type" value="register">

            <div>
                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required maxlength="80" autocomplete="given-name" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="Jean">
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required maxlength="80" autocomplete="family-name" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="D'Almeida">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Série au Bac</label>
                <select name="serie" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none bg-white">
                    <option value="">Sélectionnez votre série</option>
                    @foreach (\App\Support\SeriesBac::supported() as $serie)
                        <option value="{{ $serie }}" @selected(old('serie') === $serie)>Série {{ $serie }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse email</label>
                <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="votre@email.com">
            </div>

            <!-- Mot de passe avec option voir/masquer -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required minlength="8" autocomplete="new-password" class="w-full px-4 py-3 pr-12 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="8 caractères minimum, lettres et chiffres">
                    <button type="button" onclick="togglePassword('password', 'eye-icon-1')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                        <svg id="eye-icon-1" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Confirmation de mot de passe avec option voir/masquer -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full px-4 py-3 pr-12 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="Répète le même mot de passe">
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-2')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                        <svg id="eye-icon-2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-medium hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">Créer mon compte</button>
        </form>

        <!-- Script JavaScript pour basculer la visibilité -->
        <script>
            function togglePassword(fieldId, iconId) {
                const input = document.getElementById(fieldId);
                const icon = document.getElementById(iconId);

                if (input.type === 'password') {
                    input.type = 'text';
                    // Change l'icône en œil barré (masquer)
                    icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />`;
                } else {
                    input.type = 'password';
                    // Remet l'icône de l'œil normal
                    icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
                }
            }
        </script>

        <!-- Retour à l'accueil -->
        <div class="text-center mt-6">
            <a href="{{ route('accueil') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">&larr; Retour à l'accueil</a>
            <p class="mt-3"><a href="{{ route('admin.register.form') }}" class="text-xs text-gray-400 hover:text-indigo-600">Inscription administrateur dédiée</a></p>
        </div>
    </div>

    <!-- Script JavaScript simple pour basculer dynamiquement -->
    <script>
        function switchTab(tab) {
            const loginForm = document.getElementById('form-login');
            const registerForm = document.getElementById('form-register');
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');

            if (tab === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
                tabLogin.className = "flex-1 py-2 text-sm font-semibold rounded-lg bg-white text-indigo-600 shadow-sm transition";
                tabRegister.className = "flex-1 py-2 text-sm font-semibold rounded-lg text-gray-500 transition";
            } else {
                registerForm.classList.remove('hidden');
                loginForm.classList.add('hidden');
                tabRegister.className = "flex-1 py-2 text-sm font-semibold rounded-lg bg-white text-indigo-600 shadow-sm transition";
                tabLogin.className = "flex-1 py-2 text-sm font-semibold rounded-lg text-gray-500 transition";
            }
        }

        if (new URLSearchParams(window.location.search).get('tab') === 'register' || @json(old('form_type') === 'register')) {
            switchTab('register');
        }
    </script>
</body>

</html>
