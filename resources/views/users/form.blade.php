@extends('layouts.app')

@section('title', 'Modifier utilisateur')

@section('content')
<div class="mx-auto max-w-2xl glass rounded-lg p-6">
    <h1 class="mb-6 text-3xl font-black">Modifier utilisateur</h1>

    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <input class="input" name="name" value="{{ old('name', $user->name) }}" required>
        <input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <select class="input" name="role" @disabled($user->email === \App\Models\User::PRIMARY_ADMIN_EMAIL)>
            @foreach($roles as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>

        @if($user->email === \App\Models\User::PRIMARY_ADMIN_EMAIL)
            <input type="hidden" name="role" value="{{ \App\Models\User::ROLE_ADMINISTRATEUR }}">
            <p class="text-sm text-slate-400">Le role de l administrateur principal est verrouille.</p>
        @endif

        <div class="flex flex-wrap gap-3">
            <button class="btn-primary">Enregistrer</button>
            <a class="rounded-lg border border-white/15 px-4 py-3 font-bold hover:bg-white/10" href="{{ route('users.index') }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
