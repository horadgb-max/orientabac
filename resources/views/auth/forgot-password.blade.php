<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser mon mot de passe - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-900">
    @include('partials.navigation')
    <main class="mx-auto max-w-lg px-4 py-12">
        <section class="rounded-2xl border border-gray-100 bg-white p-7 shadow-xl sm:p-9">
            <h1 class="text-2xl font-bold">Mot de passe oublié ?</h1>
            <p class="mt-2 text-sm leading-6 text-gray-600">Saisis l’adresse e-mail de ton compte. Nous t’enverrons un lien temporaire pour choisir un nouveau mot de passe.</p>

            @if (session('status'))
                <div role="status" class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @if (app()->environment('local') && config('mail.default') === 'log')
                <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">Mode local : le lien est écrit dans <code>storage/logs/laravel.log</code>. Un serveur SMTP est nécessaire pour recevoir le lien par e-mail.</p>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Adresse e-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" autofocus class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" placeholder="votre@email.com">
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700">Envoyer le lien</button>
            </form>
            <a href="{{ route('auth.index') }}" class="mt-5 block text-center text-sm text-indigo-600 hover:underline">← Retour à la connexion</a>
        </section>
    </main>
</body>
</html>
