@extends('back.layout.layout')
@section('title', 'Articles')
@section('content')
<h2>Gestion des Articles</h2>
<a href="{{ route('back.posts.create') }}" class="btn btn-primary mb-3">+ Nouvel article</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr><th>Titre</th><th>Auteur</th><th>Image</th><th>Actions</th></tr>
    </thead>
    <tbody>
    @foreach($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>{{ $post->author }}</td>
            <td><img src="{{ Storage::url($post->image) }}" width="60"></td>
            <td>
                <a href="{{ route('back.posts.edit', $post) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('back.posts.destroy', $post) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection