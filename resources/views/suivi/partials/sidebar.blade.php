@php($student = auth()->user())
@php($initial = mb_strtoupper(mb_substr($student->name ?: 'E', 0, 1)))

<div class="mb-5 lg:sticky lg:top-20 lg:mb-0 lg:w-64 lg:shrink-0">
    <details class="group rounded-2xl border border-slate-700 bg-slate-900 lg:hidden">
        <summary class="flex cursor-pointer list-none items-center gap-3 p-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-emerald-400 bg-emerald-950 text-lg font-bold text-emerald-200">
                @if ($student->profile_photo_url)<img src="{{ $student->profile_photo_url }}" alt="Photo de profil de {{ $student->name }}" class="h-full w-full object-cover">@else{{ $initial }}@endif
            </span>
            <span class="min-w-0 flex-1"><span class="block truncate font-semibold">{{ $student->name }}</span><span class="block text-xs text-slate-400">{{ $student->serie ? 'Série '.$student->serie : 'Espace étudiant' }}</span></span>
            <span class="text-slate-400 transition group-open:rotate-180" aria-hidden="true">⌄</span>
        </summary>
        <nav class="space-y-1 border-t border-slate-700 p-3" aria-label="Menu étudiant">
            @include('suivi.partials.student-links')
        </nav>
    </details>

    <aside class="hidden overflow-hidden rounded-2xl border border-slate-700 bg-slate-900 shadow-lg lg:block">
        <div class="border-b border-slate-700 bg-gradient-to-b from-emerald-950/80 to-slate-900 px-5 py-6 text-center">
            <span class="mx-auto flex h-24 w-24 items-center justify-center overflow-hidden rounded-full border-4 border-emerald-400/80 bg-slate-800 text-3xl font-bold text-emerald-200 shadow-lg shadow-emerald-950/50">
                @if ($student->profile_photo_url)<img src="{{ $student->profile_photo_url }}" alt="Photo de profil de {{ $student->name }}" class="h-full w-full object-cover">@else{{ $initial }}@endif
            </span>
            <p class="mt-3 truncate font-bold text-white">{{ $student->name }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $student->serie ? 'Série '.$student->serie : 'Espace étudiant' }}</p>
            <a href="{{ route('student.profile.edit') }}" class="mt-3 inline-flex rounded-full border border-emerald-700 px-3 py-1.5 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-950">Modifier mon profil</a>
        </div>
        <nav class="space-y-1 p-3" aria-label="Menu étudiant">
            @include('suivi.partials.student-links')
        </nav>
        <div class="border-t border-slate-700 p-3">
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-rose-300 transition hover:bg-rose-950/40">↪ Déconnexion</button></form>
        </div>
    </aside>
</div>
