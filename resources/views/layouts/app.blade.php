<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CineGestion')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #0f1115; }
        .glass { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); backdrop-filter: blur(14px); }
        .btn-primary { background: #e11d48; color: white; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; padding: .7rem 1rem; font-weight: 700; }
        .input { width: 100%; border-radius: 8px; border: 1px solid #334155; background: #111827; color: white; padding: .7rem .85rem; }
    </style>
</head>
<body class="min-h-screen bg-[#0f1115] text-slate-100">
    <header class="border-b border-white/10 bg-black/30">
        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('home') }}" class="text-xl font-black tracking-wide text-white">CineGestion</a>
            <div class="flex flex-wrap items-center gap-3 text-sm">
                @auth
                    <a class="hover:text-rose-300" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">Aujourd'hui</a>
                    <a class="hover:text-rose-300" href="{{ route('movies.index') }}">Films</a>
                    <a class="hover:text-rose-300" href="{{ route('reservations.index') }}">Réservations</a>
                    @if(auth()->user()->hasRole([\App\Models\User::ROLE_ADMINISTRATEUR, \App\Models\User::ROLE_CAISSIER]))
                        <a class="hover:text-rose-300" href="{{ route('screenings.index') }}">Séances</a>
                        <a class="hover:text-rose-300" href="{{ route('screenings.upcoming') }}">A venir</a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a class="hover:text-rose-300" href="{{ route('rooms.index') }}">Salles</a>
                        <a class="hover:text-rose-300" href="{{ route('users.index') }}">Utilisateurs</a>
                        <a class="hover:text-rose-300" href="{{ route('payments.index') }}">Paiements</a>
                        <a class="hover:text-rose-300" href="{{ route('configuration.index') }}">Configuration</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg border border-white/15 px-3 py-2 hover:bg-white/10">Sortir</button>
                    </form>
                @else
                    <a class="hover:text-rose-300" href="{{ route('login') }}">Connexion</a>
                    <a class="btn-primary" href="{{ route('register') }}">Inscription</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8">
        @if(session('status'))
            <div class="mb-6 rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-emerald-100">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-rose-100">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
