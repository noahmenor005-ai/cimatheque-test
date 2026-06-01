@extends('layouts.app')

@section('title', 'Films')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-3xl font-black">Films</h1>
    @if(auth()->user()->isAdmin())
        <a class="btn-primary" href="{{ route('movies.create') }}">Ajouter</a>
    @endif
</div>
<form class="mb-6 flex gap-3">
    <input class="input max-w-sm" name="search" placeholder="Recherche avancée" value="{{ request('search') }}">
    <button class="rounded-lg border border-white/15 px-4 font-bold">Filtrer</button>
</form>
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @foreach($movies as $movie)
        <article class="glass overflow-hidden rounded-lg">
            <div class="aspect-[2/3] bg-slate-800 bg-cover bg-center" style="background-image:url('{{ $movie->poster_path ?: 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?auto=format&fit=crop&w=600&q=80' }}')"></div>
            <div class="p-4">
                <h2 class="font-black">{{ $movie->title }}</h2>
                <p class="text-sm text-slate-400">{{ $movie->genre }} · {{ $movie->duration_minutes }} min</p>
                @if(auth()->user()->isAdmin())
                    <div class="mt-4 flex gap-2">
                        <a class="rounded-lg border border-white/15 px-3 py-2 text-sm" href="{{ route('movies.edit', $movie) }}">Modifier</a>
                        <form method="POST" action="{{ route('movies.destroy', $movie) }}">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-rose-400/30 px-3 py-2 text-sm text-rose-200">Supprimer</button>
                        </form>
                    </div>
                @endif
            </div>
        </article>
    @endforeach
</div>
<div class="mt-6">{{ $movies->links() }}</div>
@endsection
