<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $posts = Post::with('user:id,name')
            ->when($search, fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        $data['user_id'] = auth()->id();
        $data['cover_path'] = $this->uploadImage($request->file('cover'), 'posts');
        Post::create($data);

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->safe()->except('cover');
        $oldCover = $post->cover_path;

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $this->uploadImage($request->file('cover'), 'posts');
        }

        $post->update($data);

        if (isset($data['cover_path']) && $oldCover) {
            $this->deleteImage($oldCover);
        }

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $cover = $post->cover_path;
        $post->delete();
        $this->deleteImage($cover);

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil dihapus.');
    }
}
