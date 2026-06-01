@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="mx-auto max-w-md glass rounded-lg p-6">
    <h1 class="mb-6 text-3xl font-black">Connexion</h1>
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <input class="input" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
        <input class="input" name="password" type="password" placeholder="Mot de passe" required>
        <label class="flex items-center gap-2 text-sm text-slate-300">
            <input type="checkbox" name="remember" value="1"> Rester connecté
        </label>
        <button class="btn-primary w-full">Se connecter</button>
    </form>
</div>
@endsection
