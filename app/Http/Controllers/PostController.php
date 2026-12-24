<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()->with('user:id,name')
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('public.posts.index', compact('posts'));
    }

    public function show(string $slug): View
    {
        $post = Post::published()->with('user:id,name')
            ->where('slug', $slug)->firstOrFail();

        return view('public.posts.show', compact('post'));
    }
}
