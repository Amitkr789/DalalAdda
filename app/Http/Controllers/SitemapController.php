<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;

class SitemapController extends Controller
{
    /**
     * GET /sitemap-blog.xml
     * Add this file's URL as one <sitemap> entry inside your master sitemap index.
     * Includes <image:image> tags so featured images get crawled for Google Image search.
     */
    public function blog()
    {
        $posts = BlogPost::published()
            ->where('robots_index', 'index')
            ->orderByDesc('published_at')
            ->get(['slug', 'updated_at', 'featured_image', 'featured_image_alt', 'title']);

        return response()
            ->view('sitemap.blog', compact('posts'))
            ->header('Content-Type', 'application/xml');
    }
}
