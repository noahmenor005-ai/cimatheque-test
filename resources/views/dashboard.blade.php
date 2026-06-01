@extends('layouts.app')

@section('title', 'Films du jour')

@section('content')
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="mb-2 text-sm font-bold uppercase tracking-[0.18em] text-rose-300">{{ now()->format('d/m/Y') }}</p>
        <h1 class="text-3xl font-black md:text-4xl">Films du jour</h1>
        <p class="mt-2 text-slate-400">Les seances disponibles aujourd'hui apres votre connexion.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('tmdb.import') }}">
            @csrf
            <button class="btn-primary">Importer TMDB</button>
        </form>
    @endif
</div>

<section class="mb-10">
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @forelse($todayScreenings as $screening)
            <article class="glass overflow-hidden rounded-lg">
                <div
                    class="aspect-[2/3] bg-slate-800 bg-cover bg-center"
                    style="background-image:url('{{ $screening->movie->poster_path ?: 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?auto=format&fit=crop&w=600&q=80' }}')"
                ></div>
                <div class="p-4">
                    <div class="mb-3 flex items-start justify-between gap-3">
                        <div>
                            <h2 class="font-black leading-tight">{{ $screening->movie->title }}</h2>
                            <p class="mt-1 text-sm text-slate-400">{{ $screening->movie->genre }} &middot; {{ $screening->movie->duration_minutes }} min</p>
                        </div>
                        <span class="rounded-md bg-rose-500/15 px-2 py-1 text-sm font-bold text-rose-100">{{ $screening->starts_at->format('H:i') }}</span>
                    </div>
                    <p class="text-sm text-slate-300">{{ $screening->room->name }}</p>
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <span class="font-black">{{ number_format($screening->base_price, 2, ',', ' ') }} $</span>
                        <a class="rounded-lg border border-white/15 px-3 py-2 text-sm font-bold hover:bg-white/10" href="{{ route('reservations.create') }}">Reserver</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="glass rounded-lg p-6 sm:col-span-2 lg:col-span-4">
                <h2 class="text-xl font-black">Aucun film programme aujourd'hui</h2>
                <p class="mt-2 text-slate-400">Les prochaines seances apparaitront ici des qu'elles seront planifiees.</p>
                @if(auth()->user()->hasRole([\App\Models\User::ROLE_ADMINISTRATEUR, \App\Models\User::ROLE_CAISSIER]))
                    <a class="mt-5 inline-flex rounded-lg border border-white/15 px-4 py-3 font-bold hover:bg-white/10" href="{{ route('screenings.create') }}">Ajouter une seance</a>
                @endif
            </div>
        @endforelse
    </div>
</section>

@if(auth()->user()->isAdmin())
    <div class="grid gap-4 md:grid-cols-4">
        @foreach($stats as $label => $value)
            <div class="glass rounded-lg p-5">
                <p class="text-sm uppercase text-slate-400">{{ $label }}</p>
                <p class="mt-2 text-3xl font-black">{{ is_numeric($value) ? number_format($value, 0, ',', ' ') : $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="glass rounded-lg p-5">
            <h2 class="mb-4 text-xl font-bold">Films populaires</h2>
            <div class="space-y-3">
                @forelse($popularMovies as $movie)
                    <div class="flex items-center justify-between rounded-lg bg-white/5 p-3">
                        <span>{{ $movie->title }}</span>
                        <strong>{{ $movie->tickets }} tickets</strong>
                    </div>
                @empty
                    <p class="text-slate-400">Aucune vente pour le moment.</p>
                @endforelse
            </div>
        </section>
        <section class="glass rounded-lg p-5">
            <h2 class="mb-4 text-xl font-bold">Prochaines seances</h2>
            <div class="space-y-3">
                @forelse($upcomingScreenings as $screening)
                    <div class="rounded-lg bg-white/5 p-3">
                        <p class="font-bold">{{ $screening->movie->title }}</p>
                        <p class="text-sm text-slate-400">{{ $screening->room->name }} &middot; {{ $screening->starts_at->format('d/m/Y H:i') }}</p>
                    </div>
                @empty
                    <p class="text-slate-400">Aucune seance planifiee.</p>
                @endforelse
            </div>
        </section>
    </div>
@endif
@endsection
