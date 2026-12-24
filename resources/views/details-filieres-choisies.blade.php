<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails des Filières Choisies - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-6">
    @include('partials.navigation')
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8 bg-slate-800 p-6 rounded-2xl border border-slate-700">
            <div>
                <span class="bg-emerald-500/10 text-emerald-400 text-xs font-bold px-3 py-1 rounded-full border border-emerald-500/20">Récapitulatif</span>
                <h1 class="text-2xl font-extrabold text-white mt-2">Détails complets de vos filières sélectionnées</h1>
            </div>
            <a href="{{ route('selection.filieres') }}" class="text-xs bg-slate-700 hover:bg-slate-600 px-4 py-2 rounded-xl transition">← Modifier mes choix</a>
        </div>

        <div class="space-y-6">
            @foreach($filieresDetails as $f)
                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 shadow-xl">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-slate-700 pb-4 mb-4">
                        <div>
                            <span class="text-xs text-slate-400">ID : #{{ $f->id }}</span>
                            <h2 class="text-xl font-bold text-emerald-400">{{ $f->filiere }}</h2>
                        </div>
                        <div class="mt-2 md:mt-0 flex gap-2">
                            <span class="bg-slate-900 text-slate-300 text-xs px-3 py-1 rounded-lg border border-slate-700">{{ $f->universite }}</span>
                            <span class="bg-emerald-500/20 text-emerald-300 text-xs px-3 py-1 rounded-lg">{{ $f->type_etablissement }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                        <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/50">
                            <p class="text-slate-400 text-xs mb-1">Établissement</p>
                            <p class="font-semibold text-white">{{ $f->etablissement ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/50">
                            <p class="text-slate-400 text-xs mb-1">Mode d'entrée</p>
                            <p class="font-semibold text-white">{{ $f->mode_entree ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/50">
                            <p class="text-slate-400 text-xs mb-1">Bac recommandé</p>
                            <p class="font-semibold text-emerald-400 uppercase">{{ $f->bac_recommande ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/50">
                            <p class="text-slate-400 text-xs mb-1">Quota Bourse</p>
                            <p class="font-semibold text-white">{{ $f->quota_bourse ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/50">
                            <p class="text-slate-400 text-xs mb-1">Quota Aide / FPP</p>
                            <p class="font-semibold text-white">{{ $f->quota_aide_fpp ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/50">
                            <p class="text-slate-400 text-xs mb-1">Matières clés</p>
                            <p class="font-semibold text-white">{{ $f->matieres ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="mt-4 bg-slate-900/80 p-4 rounded-xl border border-slate-700/50">
                        <p class="text-slate-400 text-xs mb-1">Débouchés professionnels</p>
                        <p class="text-sm text-slate-200">{{ $f->debouches ?? 'Non spécifié' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
