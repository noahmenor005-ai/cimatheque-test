@extends('layouts.app')

@section('title', $movie->exists ? 'Modifier film' : 'Ajouter film')

@section('content')
<div class="mx-auto max-w-3xl glass rounded-lg p-6">
    <h1 class="mb-6 text-3xl font-black">{{ $movie->exists ? 'Modifier film' : 'Ajouter film' }}</h1>
    <form method="POST" action="{{ $movie->exists ? route('movies.update', $movie) : route('movies.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
        @csrf
        @if($movie->exists) @method('PUT') @endif
        <input class="input" name="title" placeholder="Titre" value="{{ old('title', $movie->title) }}" required>
        <input class="input" name="genre" placeholder="Genre" value="{{ old('genre', $movie->genre) }}" required>
        <input class="input" name="duration_minutes" type="number" placeholder="Durée" value="{{ old('duration_minutes', $movie->duration_minutes) }}" required>
        <input class="input" name="age_rating" placeholder="Classification" value="{{ old('age_rating', $movie->age_rating) }}">
        <input class="input" name="release_date" type="date" value="{{ old('release_date', optional($movie->release_date)->format('Y-m-d')) }}">
        <input class="input" name="trailer_url" placeholder="Bande-annonce URL" value="{{ old('trailer_url', $movie->trailer_url) }}">
        <input class="input md:col-span-2" name="poster_path" placeholder="URL affiche" value="{{ old('poster_path', $movie->poster_path) }}">
        <label class="md:col-span-2 grid gap-2 text-sm text-slate-300">
            Image depuis l'ordinateur
            <input class="input" name="poster_image" type="file" accept="image/jpeg,image/png,image/webp">
        </label>
        <textarea class="input md:col-span-2" name="description" rows="5" placeholder="Description" required>{{ old('description', $movie->description) }}</textarea>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $movie->is_active ?? true))> Actif</label>
        <button class="btn-primary md:col-span-2">Enregistrer</button>
    </form>
</div>
@endsection
