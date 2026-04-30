@extends('front.layout.layout')

@section('title', 'Accueil - Meubles Tozeur')

@section('content')

{{-- Colle ici tout le contenu principal de index.html --}}
{{-- Hero section, featured products, etc. --}}

{{-- Section Blog dynamique --}}
<div class="blog-section">
    <div class="container">
        <div class="row">
            @foreach($posts as $post)
            <div class="col-md-4">
                <div class="post-entry">
                    <img src="{{ Storage::url($post->image) }}" class="img-fluid" alt="{{ $post->title }}">
                    <h3>{{ $post->title }}</h3>
                    <p>Par {{ $post->author }}</p>
                    <p>{{ Str::limit($post->description, 100) }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Section Testimonials dynamique --}}
<div class="testimonial-section">
    <div class="container">
        <div class="row">
            @foreach($testimonials as $testimonial)
            <div class="col-md-4">
                <div class="testimonial">
                    <img src="{{ Storage::url($testimonial->image) }}" width="60" class="rounded-circle">
                    <p>{{ $testimonial->description }}</p>
                    <strong>{{ $testimonial->name }}</strong>
                    <span>{{ $testimonial->job }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection