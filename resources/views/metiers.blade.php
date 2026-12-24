<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Métiers et débouchés - Orientabac</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">
    @include('partials.navigation')

    <main class="mx-auto max-w-7xl px-5 py-10">
        <div class="mb-8 max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Orientabac · Série {{ $user->serie }}</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight md:text-4xl">Métiers et débouchés</h1>
            <p class="mt-3 text-slate-600">Explore des pistes professionnelles et les débouchés associés aux formations du guide d’orientation 2026–2027.</p>
        </div>

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500"><span id="metier-count">{{ $metiers->count() }}</span> pistes répertoriées</p>
            <label class="sr-only" for="metier-search">Rechercher un métier ou un secteur</label>
            <input id="metier-search" type="search" placeholder="Rechercher un métier ou un secteur…" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 sm:max-w-sm">
        </div>

        <div id="metier-grid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($metiers as $metier)
                <article class="metier-card flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" data-search="{{ $metier->titre }} {{ $metier->secteur }} {{ $metier->description }} {{ $metier->ecoles }}">
                    <span class="mb-3 inline-flex w-fit rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $metier->secteur }}</span>
                    <h2 class="text-xl font-bold">{{ $metier->titre }}</h2>
                    <p class="mt-3 flex-1 text-sm leading-6 text-slate-600">{{ $metier->description }}</p>
                    <div class="mt-5 border-t border-slate-100 pt-4 text-xs leading-5 text-slate-500">
                        <strong class="text-slate-700">Formations / établissements :</strong> {{ $metier->ecoles }}
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                    Aucun métier n’est encore enregistré.
                </div>
            @endforelse
        </div>

        <p id="metier-empty-search" class="mt-8 hidden rounded-xl bg-white p-6 text-center text-slate-500">Aucun résultat pour cette recherche.</p>
        <p class="mt-8 text-xs leading-5 text-slate-500">Les débouchés cités dans le guide décrivent des possibilités liées aux filières; ils ne constituent pas une garantie d’emploi.</p>
    </main>

    <script>
        const search = document.getElementById('metier-search');
        const cards = Array.from(document.querySelectorAll('.metier-card'));
        const count = document.getElementById('metier-count');
        const empty = document.getElementById('metier-empty-search');
        const normalize = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

        search.addEventListener('input', () => {
            const query = normalize(search.value.trim());
            let visible = 0;

            cards.forEach((card) => {
                const matches = normalize(card.dataset.search).includes(query);
                card.classList.toggle('hidden', !matches);
                if (matches) visible += 1;
            });

            count.textContent = visible;
            empty.classList.toggle('hidden', visible > 0);
        });
    </script>
</body>

</html>
