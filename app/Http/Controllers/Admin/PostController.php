<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\StoresUploadedImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    use StoresUploadedImages;

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $posts = Post::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('title', "%{$search}%")
                    ->orWhereLike('slug', "%{$search}%")
                    ->orWhereLike('content', "%{$search}%");
            }))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'search'));
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post()]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = $this->storeImage($request->file('image'), 'uploads/posts');

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = $this->storeImage($request->file('image'), 'uploads/posts', $post->image_path);

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteImage($post->image_path);
        $post->delete();

        return back()->with('status', 'Berita berhasil dihapus.');
    }
}
