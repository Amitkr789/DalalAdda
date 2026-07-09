<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach($posts as $post)
    <url>
        <loc>{{ url('/blog/'.$post->slug) }}</loc>
        <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
        @if($post->featured_image)
        <image:image>
            <image:loc>{{ $post->featured_image }}</image:loc>
            <image:title>{{ $post->title }}</image:title>
            <image:caption>{{ $post->featured_image_alt ?: $post->title }}</image:caption>
        </image:image>
        @endif
    </url>
@endforeach
</urlset>
