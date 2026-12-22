<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSampleData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PostController extends Controller
{
    use HasSampleData;

    private const PER_PAGE = 6;

    public function index(Request $request): View
    {
        $allPosts = $this->posts();

        $categories = collect($allPosts)
            ->pluck('category')
            ->unique()
            ->values()
            ->all();

        $activeCategory = $request->string('kategori')->toString();

        if (! in_array($activeCategory, $categories, true)) {
            $activeCategory = '';
        }

        $filtered = collect($allPosts)
            ->when($activeCategory !== '', fn ($posts) => $posts->where('category', $activeCategory))
            ->values();

        $featured = $filtered->first();
        $remaining = $filtered->slice(1)->values();

        $currentPage = max(1, $request->integer('page', 1));

        $posts = new LengthAwarePaginator(
            $remaining->forPage($currentPage, self::PER_PAGE)->values(),
            $remaining->count(),
            self::PER_PAGE,
            $currentPage,
            [
                'path' => route('posts.index'),
                'query' => $request->except('page'),
            ],
        );

        return view('posts.index', compact(
            'featured',
            'posts',
            'categories',
            'activeCategory',
        ));
    }

    public function show(string $slug): View
    {
        $allPosts = collect($this->posts());
        $post = $allPosts->firstWhere('slug', $slug);

        abort_if($post === null, 404);

        $related = $allPosts
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();

        $announcements = array_slice($this->announcements(), 0, 3);

        return view('posts.show', compact('post', 'related', 'announcements'));
    }
}
