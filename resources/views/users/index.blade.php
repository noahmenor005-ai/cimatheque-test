@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-black">Utilisateurs</h1>
        <p class="text-slate-400">Gestion des comptes et des roles.</p>
    </div>
</div>

<div class="overflow-hidden rounded-lg border border-white/10">
    <table class="w-full text-left text-sm">
        <thead class="bg-white/10 text-slate-300">
            <tr>
                <th class="p-3">Nom</th>
                <th class="p-3">Email</th>
                <th class="p-3">Role</th>
                <th class="p-3">Creation</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-t border-white/10">
                    <td class="p-3 font-bold">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">{{ $user->role }}</td>
                    <td class="p-3">{{ $user->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="p-3">
                        <div class="flex flex-wrap gap-2">
                            <a class="rounded-lg border border-white/15 px-3 py-2 text-sm" href="{{ route('users.edit', $user) }}">Modifier</a>
                            @if(! auth()->user()->is($user) && $user->email !== \App\Models\User::PRIMARY_ADMIN_EMAIL)
                                <form method="POST" action="{{ route('users.destroy', $user) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-400/30 px-3 py-2 text-sm text-rose-200">Supprimer</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
