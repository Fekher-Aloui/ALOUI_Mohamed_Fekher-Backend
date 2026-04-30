@extends('back.layout.layout')
@section('title', 'Modifier un article')
@section('content')
<h2>Modifier l'Article</h2>

{{-- Affichage des erreurs de validation --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('back.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')  {{-- ⚠️ Obligatoire pour UPDATE --}}

    <div class="mb-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}">
    </div>

    <div class="mb-3">
        <label>Auteur</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $post->author) }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="5">{{ old('description', $post->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image actuelle</label><br>
        <img src="{{ Storage::url($post->image) }}" width="100"> {{-- affiche l'image actuelle --}}
        <br><br>
        <label>Changer l'image (optionnel)</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-warning">Mettre à jour</button>
    <a href="{{ route('back.posts.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection