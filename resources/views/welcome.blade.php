@extends('layouts.app')

@section('title', 'CineGestion')

@section('content')
<section class="grid min-h-[70vh] items-center gap-8 md:grid-cols-[1.1fr_0.9fr]">
    <div>
        <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-rose-300">Gestion professionnelle de cinéma</p>
        <h1 class="max-w-3xl text-5xl font-black leading-tight text-white md:text-7xl">CineGestion</h1>
        <p class="mt-5 max-w-2xl text-lg text-slate-300">Films, séances, salles, réservations, tickets QR et statistiques dans une interface rapide, sécurisée et prête pour l’exploitation.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            @auth
                <a class="btn-primary" href="{{ route('dashboard') }}">Ouvrir le dashboard</a>
                <a class="rounded-lg border border-white/15 px-4 py-3 font-bold hover:bg-white/10" href="{{ route('reservations.create') }}">Réserver</a>
            @else
                <a class="btn-primary" href="{{ route('register') }}">Commencer</a>
                <a class="rounded-lg border border-white/15 px-4 py-3 font-bold hover:bg-white/10" href="{{ route('login') }}">Connexion</a>
            @endauth
        </div>
    </div>
    <div class="glass rounded-lg p-5">
        <div class="aspect-[4/5] rounded-lg bg-[url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=900&q=80')] bg-cover bg-center"></div>
    </div>
</section>
@endsection
