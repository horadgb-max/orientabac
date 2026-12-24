@php($isVipNavigation = auth()->check() && auth()->user()->is_paid)
<header class="fixed inset-x-0 top-0 z-50 w-full border-b shadow-sm backdrop-blur {{ $isVipNavigation ? 'border-slate-700 bg-slate-900/95 text-slate-100' : 'border-slate-200 bg-white/95 text-slate-800' }}">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ route('accueil') }}" class="shrink-0 text-xl font-extrabold tracking-tight {{ $isVipNavigation ? 'text-emerald-400' : 'text-indigo-600' }}">Orientabac</a>

        <nav class="hidden items-center gap-5 text-sm font-medium md:flex" aria-label="Navigation principale">
            <a href="{{ route('accueil') }}" class="{{ $isVipNavigation ? 'hover:text-emerald-300' : 'hover:text-indigo-600' }}">Accueil</a>
            <a href="{{ route('filieres.index') }}" class="{{ $isVipNavigation ? 'hover:text-emerald-300' : 'hover:text-indigo-600' }}">Filières</a>
            <a href="{{ route('apropos') }}" class="{{ $isVipNavigation ? 'hover:text-emerald-300' : 'hover:text-indigo-600' }}">À propos</a>
            @auth
                <a href="{{ route('dashboard') }}" class="{{ $isVipNavigation ? 'hover:text-emerald-300' : 'hover:text-indigo-600' }}">Mon espace</a>
                @if (in_array(strtolower(auth()->user()->email), config('orientabac.admin_emails', []), true))
                    <a href="{{ route('admin.dashboard') }}" class="{{ $isVipNavigation ? 'hover:text-emerald-300' : 'hover:text-indigo-600' }}">Administration</a>
                @endif
                @if (auth()->user()->is_paid)
                    <a href="{{ route('metiers.avenir') }}" class="hover:text-emerald-300">Métiers d’avenir</a>
                    <a href="{{ route('student-followup.index') }}" class="hover:text-emerald-300">Suivi</a>
                    <a href="{{ route('selection.filieres') }}" class="hover:text-emerald-300">Orientation</a>
                @else
                    <a href="{{ route('payment.index') }}" class="rounded-lg bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700">Accès VIP</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-rose-600 hover:text-rose-700">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('auth.index') }}" class="rounded-lg bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700">Connexion / Inscription</a>
            @endauth
        </nav>

        <details class="relative md:hidden">
            <summary class="cursor-pointer list-none rounded-lg border px-3 py-2 text-sm font-semibold {{ $isVipNavigation ? 'border-slate-600 hover:bg-slate-800' : 'border-slate-300 hover:bg-slate-50' }}">Menu</summary>
            <nav class="absolute right-0 top-12 z-50 flex min-w-56 flex-col gap-1 rounded-xl border p-3 text-sm font-medium shadow-xl {{ $isVipNavigation ? 'border-slate-700 bg-slate-900 text-slate-100' : 'border-slate-200 bg-white text-slate-800' }}" aria-label="Navigation mobile">
                <a href="{{ route('accueil') }}" class="rounded-lg px-3 py-2 {{ $isVipNavigation ? 'hover:bg-slate-800' : 'hover:bg-slate-100' }}">Accueil</a>
                <a href="{{ route('filieres.index') }}" class="rounded-lg px-3 py-2 {{ $isVipNavigation ? 'hover:bg-slate-800' : 'hover:bg-slate-100' }}">Filières</a>
                <a href="{{ route('apropos') }}" class="rounded-lg px-3 py-2 {{ $isVipNavigation ? 'hover:bg-slate-800' : 'hover:bg-slate-100' }}">À propos</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 {{ $isVipNavigation ? 'hover:bg-slate-800' : 'hover:bg-slate-100' }}">Mon espace</a>
                    @if (in_array(strtolower(auth()->user()->email), config('orientabac.admin_emails', []), true))
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 {{ $isVipNavigation ? 'hover:bg-slate-800' : 'hover:bg-slate-100' }}">Administration</a>
                    @endif
                    @if (auth()->user()->is_paid)
                        <a href="{{ route('metiers.avenir') }}" class="rounded-lg px-3 py-2 hover:bg-slate-800">Métiers d’avenir</a>
                        <a href="{{ route('student-followup.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-800">Suivi</a>
                        <a href="{{ route('selection.filieres') }}" class="rounded-lg px-3 py-2 hover:bg-slate-800">Orientation</a>
                    @else
                        <a href="{{ route('payment.index') }}" class="rounded-lg px-3 py-2 text-indigo-700 hover:bg-indigo-50">Accès VIP</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="border-t border-slate-100 pt-1">@csrf<button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-rose-600 hover:bg-rose-50">Déconnexion</button></form>
                @else
                    <a href="{{ route('auth.index') }}" class="rounded-lg px-3 py-2 text-indigo-700 hover:bg-indigo-50">Connexion / Inscription</a>
                @endauth
            </nav>
        </details>
    </div>
</header>
<div class="h-[60px] w-full shrink-0" aria-hidden="true"></div>
