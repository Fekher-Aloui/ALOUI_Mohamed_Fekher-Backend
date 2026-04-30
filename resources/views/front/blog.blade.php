@extends('front.layout.layout')

@section('title', 'Blog - Meubles Tozeur')

@section('content')

    {{-- Colle ici le contenu HTML de blog.html du template Furni --}}

    @foreach($posts as $post)
        <div>
            <img src="{{ Storage::url($post->image) }}" width="200">
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->author }}</p>
            <p>{{ $post->description }}</p>
        </div>
    @endforeach

    @foreach($testimonials as $testimonial)
        <div>
            <p>{{ $testimonial->description }}</p>
            <strong>{{ $testimonial->name }} - {{ $testimonial->job }}</strong>
        </div>
    @endforeach

@endsection