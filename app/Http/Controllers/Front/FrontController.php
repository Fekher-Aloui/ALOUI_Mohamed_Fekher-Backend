<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Testimonial;

class FrontController extends Controller
{
    public function home() {
        $posts = Post::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        return view('front.home', compact('posts', 'testimonials'));
    }

    public function blog() {
        $posts = Post::latest()->get();
        $testimonials = Testimonial::latest()->get();
        return view('front.blog', compact('posts', 'testimonials'));
    }

    public function about() {
        $posts = Post::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        return view('front.about', compact('posts', 'testimonials'));
    }

    public function services() {
        $posts = Post::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        return view('front.services', compact('posts', 'testimonials'));
    }
}