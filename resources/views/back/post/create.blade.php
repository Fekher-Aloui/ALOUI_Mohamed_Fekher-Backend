@extends('back.layout.layout')
@section('title', 'Créer un article')
@section('content')
<h2>Nouvel Article</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('back.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}">
    </div>
    <div class="mb-3">
        <label>Auteur</label>
        <input type="text" name="author" class="form-control" value="{{ old('author') }}">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>
    <button class="btn btn-success">Enregistrer</button>
    <a href="{{ route('back.posts.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection