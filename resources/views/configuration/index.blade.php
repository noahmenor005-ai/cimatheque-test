@extends('layouts.app')

@section('title', 'Configuration')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-black">Configuration</h1>
    <p class="text-slate-400">Parametres generaux de CineGestion.</p>
</div>

<div class="grid gap-4 md:grid-cols-2">
    <section class="glass rounded-lg p-5">
        <h2 class="text-xl font-black">Application</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-slate-400">Nom</dt>
                <dd class="font-bold">{{ config('app.name') }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-400">Environnement</dt>
                <dd class="font-bold">{{ app()->environment() }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-400">URL</dt>
                <dd class="font-bold">{{ config('app.url') }}</dd>
            </div>
        </dl>
    </section>

    <section class="glass rounded-lg p-5">
        <h2 class="text-xl font-black">Securite</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-slate-400">Admin principal</dt>
                <dd class="font-bold">{{ \App\Models\User::PRIMARY_ADMIN_EMAIL }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-400">Role admin</dt>
                <dd class="font-bold">{{ \App\Models\User::ROLE_ADMINISTRATEUR }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-400">Role par defaut</dt>
                <dd class="font-bold">{{ \App\Models\User::ROLE_CLIENT }}</dd>
            </div>
        </dl>
    </section>
</div>
@endsection
