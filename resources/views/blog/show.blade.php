@extends('layouts.app')

{{-- Adjust 'layouts.app' above to match your actual public-facing master layout. --}}

@section('title', $post->seoTitle())

@section('meta')
    <meta name="description" content="{{ $post->seoDescription() }}">
    @if($post->meta_keywords)
        <meta name="keywords" content="{{ $post->meta_keywords }}">
    @endif
    <meta name="robots" content="{{ $post->robotsContent() }}">
    <link rel="canonical" href="{{ $post->canonicalUrl() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->og_title ?: $post->seoTitle() }}">
    <meta property="og:description" content="{{ $post->og_description ?: $post->seoDescription() }}">
    <meta property="og:url" content="{{ $post->canonicalUrl() }}">
    @if($post->og_image ?: $post->featured_image)
        <meta property="og:image" content="{{ $post->og_image ?: $post->featured_image }}">
        <meta property="og:image:alt" content="{{ $post->seoImageAlt() }}">
    @endif
    <meta property="article:published_time" content="{{ optional($post->published_at)->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $post->updated_at->toIso8601String() }}">
    @if($post->category)
        <meta property="article:section" content="{{ $post->category->name }}">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="{{ $post->twitter_card ?: 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $post->og_title ?: $post->seoTitle() }}">
    <meta name="twitter:description" content="{{ $post->og_description ?: $post->seoDescription() }}">
    @if($post->og_image ?: $post->featured_image)
        <meta name="twitter:image" content="{{ $post->og_image ?: $post->featured_image }}">
    @endif

    {{-- JSON-LD: BlogPosting --}}
    <script type="application/ld+json">{!! json_encode($post->schemaJsonLd(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- JSON-LD: Breadcrumbs --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => url('/blog')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => $post->canonicalUrl()],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')
@php
    // Safe default in case an older controller version didn't pass this yet.
    $relatedByCategory = $relatedByCategory ?? false;
@endphp
<style>
    :root{ --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8; --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95; --accent:#ff2e88; }

    .post-shell{ max-width:800px; margin:0 auto; padding:40px 20px; font-family:'Inter',system-ui,sans-serif; color:var(--ink); }
    .post-breadcrumb{ font-size:.8rem; color:var(--muted); margin-bottom:16px; }
    .post-breadcrumb a{ color:var(--ink-soft); text-decoration:none; }
    .post-category{ display:inline-block; background:#FFF0EA; color:var(--accent); text-decoration: none; font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; padding:5px 12px; border-radius:999px; margin-bottom:14px; }
    .post-title{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:2.1rem; line-height:1.25; margin:0 0 12px; }
    .post-meta{ display:flex; gap:14px; align-items:center; color:var(--muted); font-size:.85rem; margin-bottom:26px; flex-wrap:wrap; }
    .post-hero{ width:100%; border-radius:16px; overflow:hidden; margin-bottom:30px; border:1px solid var(--border); }
    .post-hero picture, .post-hero img{ width:100%; height:auto; display:block; }
    .post-body{ font-size:1.02rem; line-height:1.8; color:var(--ink); }
    .post-body img{ max-width:100%; height:auto; border-radius:10px; margin:18px 0; }
    .post-body h2{ font-family:'Space Grotesk',sans-serif; font-weight:700; margin-top:34px; }
    .post-body h3{ font-family:'Space Grotesk',sans-serif; font-weight:600; margin-top:26px; }

    .related-section{ margin-top:52px; padding-top:32px; border-top:1px solid var(--border); }
    .related-section h3{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.2rem; margin:0 0 4px; }
    .related-section .related-sub{ font-size:.82rem; color:var(--muted); margin:0 0 18px; }
    .related-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; }
    .related-card{ border:1px solid var(--border); border-radius:12px; overflow:hidden; text-decoration:none; color:var(--ink); background:var(--surface); transition:.15s; }
    .related-card:hover{ border-color:var(--accent); transform:translateY(-2px); }
    .related-card img{ width:100%; height:130px; object-fit:cover; display:block; }
    .related-card .rc-img-empty{ width:100%; height:130px; background:var(--paper); display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:1.4rem; }
    .related-card .rc-body{ padding:12px 14px; }
    .related-card .rc-cat{ font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em; color:var(--accent); margin-bottom:4px; display:block; }
    .related-card .rc-title{ font-weight:600; font-size:.9rem; line-height:1.4; }
</style>

<div class="post-shell">

    @if($post->category)
        <a href="{{ url('/blog?category='.$post->category->slug) }}" class="post-category">{{ $post->category->name }}</a>
    @endif

    <h1 class="post-title">{{ $post->title }}</h1>

    <div class="post-meta">
        <span><i class="ti ti-calendar"></i> {{ optional($post->published_at)->format('d M Y') }}</span>
        <span><i class="ti ti-clock"></i> {{ $post->reading_time_minutes }} min read</span>
        <span><i class="ti ti-eye"></i> {{ $post->views }} views</span>
    </div>

    @if($post->featured_image)
    <div class="post-hero">
        <picture>
            @if($post->featured_image_webp)
                <source srcset="{{ $post->featured_image_webp }}" type="image/webp">
            @endif
            <img src="{{ $post->featured_image }}"
                 alt="{{ $post->seoImageAlt() }}"
                 width="{{ $post->featured_image_width }}"
                 height="{{ $post->featured_image_height }}"
                 loading="eager"
                 fetchpriority="high"
                 decoding="async">
        </picture>
    </div>
    @endif

    <article class="post-body">
        {!! $post->content !!}
    </article>

    {{--
        Related reads:
        - If the post's category has other posts, these are genuinely "related" (same topic).
        - If not (empty/small category, or no category at all), the controller backfills
          this same list with the latest posts from anywhere else, so a reader never hits
          a dead end at the bottom of the page. The heading below is honest about which
          case we're in instead of always saying "Related Posts".
    --}}
    @if($related->count())
    <div class="related-section">
        <h3>{{ $relatedByCategory ? 'Related Posts' : 'You Might Also Like' }}</h3>
        <p class="related-sub">
            {{ $relatedByCategory
                ? 'More from '.($post->category->name ?? 'this category')
                : 'More reads from the blog' }}
        </p>
        <div class="related-grid">
            @foreach($related as $r)
            <a href="{{ url('/blog/'.$r->slug) }}" class="related-card">
                @if($r->featured_image)
                    <img src="{{ $r->featured_image }}" alt="{{ $r->seoImageAlt() }}" loading="lazy" width="{{ $r->featured_image_width }}" height="{{ $r->featured_image_height }}">
                @else
                    <div class="rc-img-empty"><i class="ti ti-article"></i></div>
                @endif
                <div class="rc-body">
                    @if(!$relatedByCategory && $r->category)
                        <span class="rc-cat">{{ $r->category->name }}</span>
                    @endif
                    <div class="rc-title">{{ $r->title }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
