<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $posts = Post::query()
            ->published()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('title', "%{$search}%")
                    ->orWhereLike('content', "%{$search}%");
            }))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('posts.index', compact('posts', 'search'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->published_at !== null && $post->published_at->isPast(), 404);

        $related = Post::query()
            ->published()
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $announcements = Announcement::query()
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'related', 'announcements'));
    }
}
