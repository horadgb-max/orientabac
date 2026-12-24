<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérifier mon adresse e-mail - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-900">
    @include('partials.navigation')
    <main class="mx-auto max-w-lg px-4 py-12">
        <section class="rounded-2xl border border-gray-100 bg-white p-7 shadow-xl sm:p-9">
            <div class="mb-6 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-2xl">✉️</div>
                <h1 class="text-2xl font-bold">Vérifie ton adresse e-mail</h1>
                <p class="mt-2 text-sm leading-6 text-gray-600">Nous avons envoyé un code à six chiffres à <strong>{{ $email }}</strong>. Il est valable pendant 10 minutes.</p>
            </div>

            @if (session('success'))
                <div role="status" class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @if (app()->environment('local') && config('mail.default') === 'log')
                <p class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">Le projet est en mode local sans envoi réel d’e-mail. Pour la démonstration, le code est écrit dans <code>storage/logs/laravel.log</code>. Pour envoyer de vrais e-mails, configure un serveur SMTP.</p>
            @endif

            <form action="{{ route('register.otp.verify') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="otp" class="mb-1 block text-sm font-medium text-gray-700">Code de vérification</label>
                    <input id="otp" type="text" name="otp" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus class="w-full rounded-xl border border-gray-300 px-4 py-3 text-center text-2xl font-bold tracking-[0.4em] focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" placeholder="000000">
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700">Vérifier et créer mon compte</button>
            </form>

            <form action="{{ route('register.otp.resend') }}" method="POST" class="mt-4 text-center">
                @csrf
                <button type="submit" class="text-sm font-medium text-indigo-600 hover:underline">Renvoyer un nouveau code</button>
            </form>
        </section>
    </main>
</body>
</html>
