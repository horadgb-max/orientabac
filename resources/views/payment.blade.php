<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col justify-center items-center p-6">
    @include('partials.navigation')

    <div class="max-w-xl w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">

        @if(session('error'))
            <div role="alert" class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                {{ session('error') }}
            </div>
        @endif

        <div>
            <div class="text-center mb-6">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3 text-xl font-bold">
                    💳
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Choisissez votre moyen de paiement</h1>
                <p class="text-gray-600 text-sm mt-1">Accédez à l'orientation complète pour la <strong>Série {{ $user->serie }}</strong></p>
                <p class="text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mt-4 text-sm">Mode simulation : aucun paiement réel ne sera effectué.</p>
            </div>

            <form action="{{ route('payment.simulate') }}" method="POST">
                @csrf
                <div class="space-y-3 mb-6">
                <label class="flex items-center p-4 border border-gray-200 rounded-2xl cursor-pointer hover:border-indigo-600 transition bg-white shadow-sm">
                    <input type="radio" name="payment_method" value="MTN Mobile Money" required class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-3 font-semibold text-gray-800">MTN Mobile Money</span>
                </label>

                <label class="flex items-center p-4 border border-gray-200 rounded-2xl cursor-pointer hover:border-indigo-600 transition bg-white shadow-sm">
                    <input type="radio" name="payment_method" value="Moov Money" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-3 font-semibold text-gray-800">Moov Money</span>
                </label>

                <label class="flex items-center p-4 border border-gray-200 rounded-2xl cursor-pointer hover:border-indigo-600 transition bg-white shadow-sm">
                    <input type="radio" name="payment_method" value="Celtiis Cash" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-3 font-semibold text-gray-800">Celtiis Cash</span>
                </label>

                <label class="flex items-center p-4 border border-gray-200 rounded-2xl cursor-pointer hover:border-indigo-600 transition bg-white shadow-sm">
                    <input type="radio" name="payment_method" value="Carte Bancaire (Visa / Mastercard)" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-3 font-semibold text-gray-800">Carte Bancaire (Visa / Mastercard)</span>
                </label>
                </div>

                @error('payment_method')
                    <p class="text-red-600 text-sm mb-4">{{ $message }}</p>
                @enderror

                <button type="submit" class="w-full bg-indigo-600 text-white py-3.5 rounded-xl font-medium hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                    Simuler le paiement
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition">← Retour au tableau de bord</a>
            </div>
        </div>

    </div>

</body>

</html>
