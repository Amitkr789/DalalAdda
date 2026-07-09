<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPublicController extends Controller
{
    public function index(Request $request)
    {
        $posts = BlogPost::published()
            ->with('category')
            ->when($request->category, function ($q, $slug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->when($request->q, function ($q, $term) {
                $q->where('title', 'like', "%{$term}%");
            })
            ->orderByDesc('published_at')
            ->paginate(12)
            ->withQueryString();

        $categories = BlogCategory::where('status', true)->orderBy('name')->get();

        return view('blog.index', compact('posts', 'categories'));
    }

    public function show(BlogPost $blogPost)
    {
        abort_unless($blogPost->status === 'Published' || $blogPost->published_at?->isPast(), 404);

        $blogPost->increment('views');

        // 1) Try same-category posts first -- these are the truly "related" reads.
        $related = BlogPost::published()
            ->where('id', '!=', $blogPost->id)
            ->whereNotNull('blog_category_id')
            ->where('blog_category_id', $blogPost->blog_category_id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $categoryMatchCount = $related->count();

        // 2) If the category is empty or too small, fill remaining slots with
        //    the latest posts from anywhere else so the post never ends on
        //    an empty "related" section.
        if ($related->count() < 3) {
            $excludeIds = $related->pluck('id')->push($blogPost->id);

            $fallback = BlogPost::published()
                ->whereNotIn('id', $excludeIds)
                ->latest('published_at')
                ->limit(3 - $related->count())
                ->get();

            $related = $related->concat($fallback);
        }

        return view('blog.show', [
            'post' => $blogPost,
            'related' => $related,
            // Drives the sidebar heading: a genuine "Related Posts" match vs.
            // a "You Might Also Like" fallback when the category had nothing (or too little).
            'relatedByCategory' => $categoryMatchCount === $related->count() && $categoryMatchCount > 0,
        ]);
    }

    public function category(BlogCategory $category)
    {
        $posts = BlogPost::published()
            ->where('blog_category_id', $category->id)
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('blog.index', [
            'posts' => $posts,
            'categories' => BlogCategory::where('status', true)->orderBy('name')->get(),
            'activeCategory' => $category,
        ]);
    }
}
