@extends('layouts.app')

{{-- Adjust 'layouts.app' above to match your actual public-facing master layout. --}}

@section('title', isset($activeCategory) ? $activeCategory->name.' Articles' : 'Blog')

@section('meta')
    <meta name="description" content="{{ isset($activeCategory) ? ($activeCategory->meta_description ?: 'Browse articles about '.$activeCategory->name) : 'Latest articles, guides and updates.' }}">
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');
    :root{
        --paper:#F7F6F2; --surface:#FFFFFF; --border:#E6E2D8;
        --ink:#1B1D24; --ink-soft:#5B5E68; --muted:#9C9D95;
    }

    .blog-shell{ max-width:900px; margin:0 auto; padding:40px 20px 60px; font-family:'Inter',system-ui,sans-serif; color:var(--ink); }

    .blog-head h1{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.9rem; margin:0 0 6px; }
    .blog-head p{ color:var(--ink-soft); margin:0 0 24px; font-size:.92rem; }

    /* category pills -- horizontally scrollable so they never wrap awkwardly on mobile */
    .cat-filters{ display:flex; gap:8px; overflow-x:auto; padding-bottom:6px; margin-bottom:28px; scrollbar-width:none; }
    .cat-filters::-webkit-scrollbar{ display:none; }
    .cat-filters a{ flex:0 0 auto; text-decoration:none; font-size:.82rem; font-weight:600; padding:7px 16px; border-radius:999px; border:1px solid var(--border); color:var(--ink-soft); background:var(--surface); white-space:nowrap; transition:.15s; }
    .cat-filters a:hover{ border-color:var(--brand-accent); color:var(--brand-accent); }
    .cat-filters a.active{ background:var(--ink); border-color:var(--ink); color:#fff; }

    /* list-style post rows */
    .post-list{ display:flex; flex-direction:column; gap:16px; }
    .post-row{
        display:flex; gap:20px; border:1px solid var(--border); border-radius:16px;
        background:var(--surface); padding:14px; text-decoration:none; color:var(--ink);
        transition:.18s ease;
    }
    .post-row:hover{ border-color:var(--brand-accent); box-shadow:0 10px 26px rgba(27,29,36,.07); transform:translateY(-2px); }

    .post-row-img{ flex:0 0 220px; width:220px; aspect-ratio:4/3; border-radius:11px; overflow:hidden; background:var(--paper); }
    .post-row-img img{ width:100%; height:100%; object-fit:cover; display:block; transition:.3s; }
    .post-row:hover .post-row-img img{ transform:scale(1.04); }
    .post-row-img-empty{ width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:1.6rem; }

    .post-row-body{ flex:1; min-width:0; display:flex; flex-direction:column; padding:4px 4px 4px 0; }
    .post-row-cat{ font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:var(--brand-accent); margin-bottom:8px; }
    .post-row-title{ font-family:'Space Grotesk',sans-serif; font-weight:700; font-size:1.18rem; line-height:1.35; margin:0 0 8px; }
    .post-row-excerpt{
        font-size:.88rem; color:var(--ink-soft); line-height:1.6; margin:0 0 14px; flex:1;
        display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    }
    .post-row-meta{ display:flex; gap:14px; font-size:.76rem; color:var(--muted); align-items:center; flex-wrap:wrap; margin-bottom:10px; }
    .post-row-meta span{ display:inline-flex; align-items:center; gap:5px; }
    .post-row-readmore{ font-size:.8rem; font-weight:700; color:var(--brand-accent); display:inline-flex; align-items:center; gap:5px; }
    .post-row-readmore i{ transition:.15s; }
    .post-row:hover .post-row-readmore i{ transform:translateX(3px); }

    /* empty state */
    .blog-empty{ text-align:center; padding:70px 20px; border:1px dashed var(--border); border-radius:16px; color:var(--muted); }
    .blog-empty i{ font-size:2rem; margin-bottom:10px; display:block; }
    .blog-empty p{ margin:0; font-size:.9rem; }

    /* pagination -- matches the rest of the admin/design system */
    .blog-pagination{ margin-top:34px; display:flex; justify-content:center; }
    .blog-pagination .pagination{ gap:6px; margin:0; }
    .blog-pagination .page-link{ border:1px solid var(--border) !important; color:var(--ink-soft) !important; border-radius:8px !important; font-size:.82rem; }
    .blog-pagination .page-item.active .page-link{ background:var(--ink) !important; border-color:var(--ink) !important; color:#fff !important; }
    .blog-pagination .page-item.disabled .page-link{ opacity:.5; }

    /* responsive: stack image above content on narrow screens */
    @media (max-width:680px){
        .post-row{ flex-direction:column; }
        .post-row-img{ width:100%; flex-basis:auto; aspect-ratio:16/9; }
        .post-row-body{ padding:2px 2px 2px 2px; }
        .post-row-title{ font-size:1.05rem; }
    }
    @media (max-width:420px){
        .blog-shell{ padding:28px 14px 44px; }
        .blog-head h1{ font-size:1.5rem; }
    }
</style>

<div class="blog-shell">
    <div class="blog-head">
        <h1>{{ isset($activeCategory) ? $activeCategory->name : 'Blog' }}</h1>
        <p>{{ isset($activeCategory) ? $activeCategory->description : 'Guides, tips and updates.' }}</p>
    </div>

    @if($categories->count())
    <div class="cat-filters">
        <a href="{{ url('/blog') }}" class="{{ !isset($activeCategory) ? 'active' : '' }}">All</a>
        @foreach($categories as $cat)
            <a href="{{ url('/blog/category/'.$cat->slug) }}" class="{{ isset($activeCategory) && $activeCategory->id == $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>
    @endif

    @forelse($posts as $post)
        @if($loop->first)<div class="post-list">@endif

        <a href="{{ url('/blog/'.$post->slug) }}" class="post-row">
            <div class="post-row-img">
                @if($post->featured_image)
                    <img src="{{ $post->featured_image }}" alt="{{ $post->seoImageAlt() }}" loading="lazy" width="{{ $post->featured_image_width }}" height="{{ $post->featured_image_height }}">
                @else
                    <div class="post-row-img-empty"><i class="ti ti-article"></i></div>
                @endif
            </div>

            <div class="post-row-body">
                @if($post->category)
                    <span class="post-row-cat">{{ $post->category->name }}</span>
                @endif

                <h2 class="post-row-title">{{ $post->title }}</h2>

                <p class="post-row-excerpt">{{ \Illuminate\Support\Str::limit($post->excerpt ?: strip_tags($post->content), 140) }}</p>

                <div class="post-row-meta">
                    <span><i class="ti ti-calendar"></i> {{ optional($post->published_at)->format('d M Y') }}</span>
                    <span><i class="ti ti-clock"></i> {{ $post->reading_time_minutes }} min read</span>
                </div>

                <span class="post-row-readmore">Read article <i class="ti ti-arrow-right"></i></span>
            </div>
        </a>

        @if($loop->last)</div>@endif
    @empty
        <div class="blog-empty">
            <i class="ti ti-article-off"></i>
            <p>No posts published yet{{ isset($activeCategory) ? ' in '.$activeCategory->name : '' }}.</p>
        </div>
    @endforelse

    @if($posts->hasPages())
        <div class="blog-pagination">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
