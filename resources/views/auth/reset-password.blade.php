<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir un nouveau mot de passe - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-900">
    @include('partials.navigation')
    <main class="mx-auto max-w-lg px-4 py-12">
        <section class="rounded-2xl border border-gray-100 bg-white p-7 shadow-xl sm:p-9">
            <h1 class="text-2xl font-bold">Choisis un nouveau mot de passe</h1>
            <p class="mt-2 text-sm text-gray-600">Il doit contenir au moins 8 caractères, avec des lettres et des chiffres.</p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Adresse e-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
                    <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700">Enregistrer le nouveau mot de passe</button>
            </form>
        </section>
    </main>
</body>
</html>
