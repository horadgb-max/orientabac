@php($links = [
    ['student-followup.space', 'Mon tableau de bord', '⌂'],
    ['student-followup.index', 'Mon suivi', '◷'],
    ['forum.*', 'Forum étudiant', '☏'],
    ['student-assistant.*', 'Assistant', '✦'],
    ['student.profile.*', 'Profil et paramètres', '⚙'],
])
@foreach ($links as [$pattern, $label, $icon])
    <a href="{{ $pattern === 'forum.*' ? route('forum.index') : ($pattern === 'student-assistant.*' ? route('student-assistant.index') : route(str_replace('.*', '.edit', $pattern))) }}"
       @class(['flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition', 'bg-emerald-950/70 text-emerald-200' => request()->routeIs($pattern), 'text-slate-300 hover:bg-slate-800 hover:text-white' => !request()->routeIs($pattern)])>
        <span class="w-5 text-center text-base" aria-hidden="true">{{ $icon }}</span>{{ $label }}
    </a>
@endforeach
