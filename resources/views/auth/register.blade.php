@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="mx-auto max-w-md glass rounded-lg p-6">
    <h1 class="mb-6 text-3xl font-black">Inscription</h1>
    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf
        <input class="input" name="name" placeholder="Nom complet" value="{{ old('name') }}" required>
        <input class="input" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
        <input class="input" name="phone" placeholder="Téléphone" value="{{ old('phone') }}">
        <input class="input" name="password" type="password" placeholder="Mot de passe" required>
        <input class="input" name="password_confirmation" type="password" placeholder="Confirmation" required>
        <button class="btn-primary w-full">Créer mon compte</button>
    </form>
</div>
@endsection
