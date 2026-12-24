<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estimation d'orientation - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-6">
    @include('partials.navigation')
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8 bg-slate-800 p-6 rounded-2xl border border-slate-700">
            <div>
                <span class="bg-emerald-500/10 text-emerald-400 text-xs font-bold px-3 py-1 rounded-full border border-emerald-500/20">Estimation indicative</span>
                <h1 class="text-2xl font-extrabold text-white mt-2">Filières compatibles selon tes notes</h1>
                <p class="text-sm text-slate-400">Série <span class="text-emerald-400 font-bold uppercase">{{ $user->serie }}</span></p>
            </div>
            <a href="{{ route('espace') }}" class="text-xs bg-slate-700 hover:bg-slate-600 px-4 py-2 rounded-xl transition">← Retour</a>
        </div>

        <div class="mb-6 rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm leading-6 text-amber-100">
            Cette estimation utilise des coefficients internes à Orientabac et les notes que tu as saisies. Elle ne reproduit pas le classement officiel d’ApresMonBac et ne garantit pas une admission. Les matières laissées vides ne sont pas comptées comme des zéros.
        </div>

        <div class="space-y-4">
            @forelse($resultatsFilieres as $index => $item)
                @php 
                    $filiere = $item['filiere_obj'];
                    $score = $item['score'];
                @endphp
                <div class="bg-slate-800/80 border border-slate-700 p-6 rounded-2xl shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4 transition hover:border-emerald-500/50">
                    <div class="flex items-center gap-4">
                        <div class="bg-slate-900 border border-slate-700 text-emerald-400 font-extrabold text-lg w-12 h-12 rounded-xl flex items-center justify-center shrink-0">
                            @if($score !== null)
                                #{{ $index + 1 }}
                            @else
                                —
                            @endif
                        </div>
                        <div>
                            <span class="text-xs font-semibold bg-emerald-500/10 text-emerald-400 px-2.5 py-1 rounded-lg">{{ $filiere->universite ?? 'Université' }}</span>
                            <h3 class="text-lg font-bold text-white mt-1">{{ $filiere->filiere }}</h3>
                            <p class="text-xs text-slate-400">{{ $filiere->etablissement }} • Entrée : <span class="text-slate-300">{{ $filiere->mode_entree ?? 'Concours' }}</span></p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 w-full md:w-auto justify-between md:justify-end border-t md:border-t-0 pt-4 md:pt-0 border-slate-700">
                        <div class="text-right">
                            @if($score !== null)
                                <span class="text-xs text-slate-400 block">Moyenne estimée · {{ count($item['matieres_renseignees']) }}/{{ count($item['matieres_attendues']) }} matières</span>
                                <span class="text-xl font-black text-emerald-400">{{ $score }} / 20</span>
                            @else
                                <span class="text-sm font-semibold text-amber-300">Matières insuffisantes</span>
                                <span class="mt-1 block text-xs text-slate-400">{{ count($item['matieres_renseignees']) }}/{{ count($item['matieres_attendues']) }} matières saisies</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-slate-800/40 rounded-2xl border border-slate-700">
                    <p class="text-slate-400">Aucune filière ne correspond à ta série dans le guide chargé.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
