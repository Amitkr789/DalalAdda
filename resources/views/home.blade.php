@extends('layouts.app')
@section('title', 'Dalal Adda | Local Business, Service & Classified Ads in India')

@php
    $recentAds  = $recentAds ?? collect();
    $totalAds   = $cities->sum('count');
    $metaDesc   = 'Browse classified ads across India on Dalal Adda: jobs, real estate, vehicles, services and more. Find ads in your city or post your own.';

    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type' => 'Organization',
                '@id'   => url('/') . '#org',
                'name'  => 'Dalal Adda',
                'url'   => url('/'),
            ],
            [
                '@type'     => 'WebSite',
                'name'      => 'Dalal Adda',
                'url'       => url('/'),
                'publisher' => ['@id' => url('/') . '#org'],
            ],
            [
                '@type' => 'ItemList',
                'name'  => 'Ad categories',
                'itemListElement' => collect($categories)->values()->map(fn ($c, $i) => [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $c->name,
                    'url'      => url('category/' . $c->slug),
                ])->all(),
            ],
        ],
    ];
@endphp

{{-- layouts/app.blade.php needs @stack('head') inside <head> --}}
@push('head')
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ url('/') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Dalal Adda | Local Business, Service &amp; Classified Ads">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url('/') }}">
@endpush

@section('content')
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

<style>
.da-home{
    --da:var(--maincolor,#ff2e88);
    --da-grad:var(--pink-gradient,linear-gradient(45deg,#ff2e88,#ff66b2));
    --ink:#111827; --muted:#6b7280; --line:#eceef2; --soft:#fff5f9;
    color:var(--ink);
}
.da-home a{text-decoration:none}
.da-sec{padding:28px 0}
.da-head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.da-head h2{font-size:26px;font-weight:800;margin:0;letter-spacing:-.02em}
.da-head p{margin:4px 0 0;color:var(--muted);font-size:14px}
.da-more{color:var(--da);font-weight:700;font-size:14px;white-space:nowrap}

/* HERO */
.da-hero{margin:16px 0 4px;border-radius:28px;padding:44px;color:#fff;display:grid;grid-template-columns:1.1fr .9fr;gap:30px;align-items:center;
    background:radial-gradient(circle at 85% 10%,rgba(255,46,136,.55),transparent 45%),
               radial-gradient(circle at 10% 100%,rgba(124,58,237,.45),transparent 45%),#111827}
.da-pill{display:inline-block;border:1px solid rgba(255,255,255,.25);border-radius:50px;padding:6px 14px;font-size:12px;font-weight:700}
.da-hero h1{font-size:clamp(30px,4.6vw,52px);line-height:1.1;font-weight:800;letter-spacing:-.03em;margin:16px 0 14px;color:#fff}
.da-hero h1 em{font-style:normal;color:#ff7ab8}
.da-hero p{color:#d1d5db;max-width:480px;margin:0 0 24px;font-size:16px}
.da-cta{display:flex;gap:12px;flex-wrap:wrap}
.da-btn.da-btn-ghost{background:transparent;border:1px solid rgba(255,255,255,.45)}
.da-trust{display:flex;gap:18px;flex-wrap:wrap;margin-top:22px;font-size:13px;color:#e5e7eb}
.da-hero-art img{width:100%;height:auto;display:block}

/* CATEGORIES */
.da-cats{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px}
.da-cat{display:flex;flex-direction:column;align-items:center;gap:10px;padding:20px 8px;background:#fff;
    border:1px solid var(--line);border-radius:18px;text-align:center;transition:.2s}
.da-cat:hover{transform:translateY(-4px);border-color:var(--da);box-shadow:0 12px 26px rgba(17,24,39,.08)}
.da-cat i{font-size:32px}
.da-cat span{font-size:14px;font-weight:700;color:var(--ink);line-height:1.3}

/* AD CARDS */
.da-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:18px}
.da-card{position:relative;display:flex;flex-direction:column;background:#fff;border:1px solid var(--line);
    border-radius:18px;overflow:hidden;transition:.2s;min-width:0}
.da-card:hover{transform:translateY(-4px);box-shadow:0 16px 34px rgba(17,24,39,.1)}
.da-card.is-vvip{border:2px solid #f5b301}
.da-card.is-premium{border:2px solid var(--da)}
.da-media{position:relative;aspect-ratio:4/3;overflow:hidden}
.da-media img{width:100%;height:100%;object-fit:cover;display:block}
.da-media .carousel,.da-media .carousel-inner,.da-media .carousel-item{height:100%}
.da-media .carousel-control-prev,.da-media .carousel-control-next{z-index:3;width:18%}
.da-tag{position:absolute;top:10px;left:10px;z-index:2;padding:5px 11px;border-radius:50px;font-size:11px;
    font-weight:800;text-transform:uppercase;letter-spacing:.04em;background:var(--ink);color:#fff;pointer-events:none}
.is-vvip .da-tag{background:#f5b301;color:#111}
.is-premium .da-tag{background:var(--da-grad)}
.da-body{padding:14px;display:flex;flex-direction:column;gap:6px;flex:1}
.da-title{font-size:16px;font-weight:700;line-height:1.35;margin:0}
.da-title a{color:var(--ink)}
.da-desc{font-size:13px;color:var(--muted);margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.da-loc{font-size:12.5px;font-weight:600;color:#374151;margin-top:auto}
.da-loc i{color:var(--da)}
.da-actions{display:flex;gap:8px;position:relative;z-index:2;margin-top:6px}
.da-actions a{flex:1;text-align:center;border-radius:50px;padding:9px;font-size:13px;font-weight:700;color:#fff}
.da-actions a:hover{color:#fff;filter:brightness(1.1)}
.da-call{background:var(--ink)}
.da-wa{background:#128c4a}

.da-free .da-tag{position:static;align-self:flex-start;margin:14px 14px 0;background:var(--soft);color:var(--da)}

/* Skeleton on images only, so text renders immediately */
.da-skel{background:linear-gradient(100deg,#eef0f3 30%,#f8f9fb 50%,#eef0f3 70%);background-size:220% 100%;animation:daShine 1.3s linear infinite}
.da-skel.is-loaded{animation:none;background:#f3f4f6}
@keyframes daShine{to{background-position-x:-220%}}
@media (prefers-reduced-motion:reduce){.da-skel{animation:none}}

/* LIVE CHAT TEASER */
.da-chat{display:grid;grid-template-columns:1.1fr .9fr;gap:30px;align-items:center;border-radius:28px;padding:38px;
    background:linear-gradient(135deg,var(--soft),#f5f0ff);border:1px solid #fbdbea}
.da-soon{display:inline-flex;align-items:center;gap:8px;background:#fff;color:var(--da);border-radius:50px;padding:6px 14px;font-size:12px;font-weight:800}
.da-soon b{width:8px;height:8px;border-radius:50%;background:var(--da);animation:daPulse 1.4s infinite}
@keyframes daPulse{50%{opacity:.25}}
.da-chat h2{font-size:clamp(26px,4vw,36px);font-weight:800;margin:14px 0 10px;letter-spacing:-.02em}
.da-points{list-style:none;padding:0;margin:16px 0 20px;display:grid;gap:8px;font-size:14px}
.da-points i{color:var(--da);width:22px}
.da-phone{background:#fff;border-radius:26px;padding:18px;box-shadow:0 24px 50px rgba(124,58,237,.16);max-width:320px;width:100%;margin:0 auto}
.da-bubble{padding:10px 14px;border-radius:16px;font-size:13px;margin-top:10px;max-width:80%;background:#f3f4f6}
.da-bubble.me{margin-left:auto;background:var(--da-grad);color:#fff}
.da-type{height:30px;width:90px;border-radius:16px;margin-top:10px}
.da-wait{display:flex;gap:8px;flex-wrap:wrap}
.da-wait input[type=email]{flex:1 1 220px;border:1px solid #e5e7eb;border-radius:50px;padding:12px 18px}
.da-btn{display:inline-block;border:0;border-radius:50px;padding:12px 26px;font-weight:700;background:var(--da-grad);color:#fff}
.da-btn:hover{color:#fff;filter:brightness(1.08)}
.da-float{position:fixed;left:16px;bottom:18px;z-index:1030;background:var(--ink);color:#fff;border-radius:50px;padding:11px 18px;font-size:13px;font-weight:700;box-shadow:0 10px 24px rgba(0,0,0,.25)}
.da-float:hover{color:#fff}
.da-float em{font-style:normal;background:var(--da);border-radius:50px;padding:2px 8px;font-size:10px;margin-left:6px}

/* CITY + BLOG */
.da-city-input{max-width:280px;border-radius:50px;padding:10px 18px}
.da-cities{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:10px}
.da-city{display:flex;justify-content:space-between;gap:8px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:50px;padding:10px 10px 10px 18px;color:var(--ink);font-size:14px;font-weight:600}
.da-city:hover{border-color:var(--da);color:var(--da)}
.da-city small{background:var(--soft);color:var(--da);border-radius:50px;padding:3px 10px;font-weight:700}
.da-blog .da-media{aspect-ratio:16/9}
.da-empty{border:1px dashed #d1d5db;border-radius:18px;padding:34px;text-align:center;color:var(--muted)}

@media (max-width:768px){
    .da-hero{grid-template-columns:1fr;padding:28px 18px;border-radius:20px;text-align:center;gap:18px}
    .da-cta,.da-trust{justify-content:center}
    .da-hero p{margin-left:auto;margin-right:auto}
    .da-hero-art{max-width:340px;margin:0 auto}
    .da-cats{grid-template-columns:repeat(4,1fr);gap:8px}
    .da-cat{padding:12px 4px;border-radius:14px}
    .da-cat i{font-size:22px}
    .da-cat span{font-size:11px}
    .da-grid.da-ads{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .da-ads .da-body{padding:10px}
    .da-ads .da-title{font-size:13.5px}
    .da-ads .da-desc{display:none}
    .da-actions a span{display:none}
    .da-grid.da-ads#rGrid{grid-template-columns:1fr}
    .da-ads .da-free .da-desc{display:-webkit-box}
    .da-chat{grid-template-columns:1fr;padding:24px 18px}
    .da-city-input{max-width:none;width:100%}
}
</style>

<div class="da-home container">

    {{-- HERO --}}
    <header class="da-hero">
        <div class="da-hero-text">
            <span class="da-pill">India's local classifieds</span>
            <h1>Your city's ads, <em>all in one adda</em></h1>
            <p>Jobs, property, vehicles and local services. Find them and talk directly to the advertiser.</p>
            <div class="da-cta">
                @auth
                    <a class="da-btn" href="{{ url('dashboard') }}">+ Post an Ad</a>
                @else
                    <a class="da-btn" href="{{ url('register') }}">+ Post Free Ad</a>
                @endauth
                <a class="da-btn da-btn-ghost" href="#premium">Browse Ads</a>
            </div>
            <div class="da-trust">
                <span><i class="fa-solid fa-layer-group"></i> {{ number_format($totalAds) }} listings</span>
                <span><i class="fa-solid fa-shield-halved"></i> Never pay in advance</span>
            </div>
        </div>
        <div class="da-hero-art">
            <img src="{{ asset('img/hero-adda.svg') }}" alt="Jobs, homes and vehicles listed across a city" width="520" height="400" fetchpriority="high">
        </div>
    </header>

    {{-- CATEGORIES --}}
    <nav class="da-sec" aria-label="Categories">
        <div class="da-head">
            <h2>Browse by category</h2>
            <a class="da-more" href="{{ url('all-categories') }}">View all &rarr;</a>
        </div>
        <div class="da-cats">
            @foreach($categories as $cat)
                <a class="da-cat" href="{{ url('category/'.$cat->slug) }}">
                    <i class="{{ $cat->icon }}" style="color:{{ $cat->icon_color ?? '#4e67c8' }}" aria-hidden="true"></i>
                    <span>{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    {{-- PREMIUM + RECENT ADS --}}
    @foreach([
        ['Premium Ads', 'High-priority listings, updated daily', $featuredAds, url('premium-ads'), 'p'],
        ['Recent Ads', 'Freshly posted', $recentAds, null, 'r'],
    ] as [$heading, $sub, $ads, $moreUrl, $prefix])
        <section class="da-sec" id="{{ $prefix === 'p' ? 'premium' : 'recent' }}">
            <div class="da-head">
                <div>
                    <h2>{{ $heading }}</h2>
                    <p>{{ $sub }}</p>
                </div>
                @if($moreUrl)
                    <a class="da-more" href="{{ $moreUrl }}">View all &rarr;</a>
                @endif
            </div>

            @if($ads->isEmpty())
                <div class="da-empty">
                    {{ $prefix === 'p' ? 'No premium ads are live right now.' : 'No recent ads yet.' }}
                    <a class="da-more" href="{{ url(auth()->check() ? 'dashboard' : 'register') }}">Post yours &rarr;</a>
                </div>
            @endif

            <div class="da-grid da-ads" id="{{ $prefix }}Grid">
                @foreach($ads as $item)
                    @php
                        $images  = array_values(array_filter($item->images ?? []));
                        // Recent = free ads, so an expired paid keyword is ignored
                        $keyword = $prefix === 'r' ? '' : strtolower($item->keyword ?? '');
                        $rich    = in_array($keyword, ['vvip', 'premium']);
                        $paid    = in_array($keyword, ['vvip', 'premium', 'top']);
                        $wa      = preg_replace('/\D/', '', (string) $item->whatsapp_number);
                        $wa      = strlen($wa) === 10 ? '91'.$wa : $wa;
                        $slider  = 'da-'.$prefix.$item->id;
                        $eager   = $prefix === 'p' && $loop->index < 2;
                    @endphp
                    <article class="da-card {{ $rich ? 'is-'.$keyword : '' }} {{ $paid ? '' : 'da-free' }}">
                        <span class="da-tag">
                            @if($rich)<i class="fa-solid fa-crown"></i>@endif
                            {{ $paid ? $item->keyword : 'Free' }}
                        </span>

                        @if($paid)
                        <div class="da-media da-skel">
                            @if($rich && count($images) > 1)
                                <div id="{{ $slider }}" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach($images as $img)
                                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                                <img src="{{ asset('uploads/ads/'.$img) }}" alt="{{ $item->title }} - photo {{ $loop->iteration }}" loading="{{ $loop->first && $eager ? 'eager' : 'lazy' }}">
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#{{ $slider }}" data-bs-slide="prev" aria-label="Previous photo">
                                        <span class="carousel-control-prev-icon"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#{{ $slider }}" data-bs-slide="next" aria-label="Next photo">
                                        <span class="carousel-control-next-icon"></span>
                                    </button>
                                </div>
                            @else
                                <img src="{{ !empty($images) ? asset('uploads/ads/'.$images[0]) : 'https://placehold.co/600x450?text=Dalal+Adda' }}"
                                     alt="{{ $item->title }}" loading="{{ $eager ? 'eager' : 'lazy' }}">
                            @endif
                        </div>
                        @endif

                        <div class="da-body">
                            <h3 class="da-title">
                                <a href="{{ url('ad/'.$item->slug) }}" class="stretched-link trackClick" data-id="{{ $item->id }}" data-type="connect">{{ Str::limit($item->title, 60) }}</a>
                            </h3>
                            <p class="da-desc">{{ Str::words(html_entity_decode(strip_tags($item->description)), 20) }}</p>
                            <div class="da-loc"><i class="fa-solid fa-location-dot"></i> {{ $item->locations[0] ?? 'India' }}</div>

                            @if($paid)
                                <div class="da-actions">
                                    <a href="tel:{{ $item->phone_number }}" class="da-call trackClick" data-id="{{ $item->id }}" data-type="call" aria-label="Call">
                                        <i class="fa-solid fa-phone"></i> <span>Call</span>
                                    </a>
                                    @if($rich && $wa)
                                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener nofollow" class="da-wa trackClick" data-id="{{ $item->id }}" data-type="whatsapp" aria-label="WhatsApp">
                                            <i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach

    {{-- LIVE CHAT: LAUNCHING SOON --}}
    <section class="da-sec" id="live-chat">
        <div class="da-chat">
            <div>
                <span class="da-soon"><b></b> LAUNCHING SOON &middot; 18+</span>
                <h2>Dalal Adda Live Chat</h2>
                <p>Meet new people and chat only when you both agree.</p>
                <ul class="da-points">
                    <li><i class="fa-solid fa-handshake"></i> A chat starts only after the request is accepted</li>
                    <li><i class="fa-solid fa-user-shield"></i> Verified members, 18+ only</li>
                    <li><i class="fa-solid fa-eye-slash"></i> Your phone number stays private</li>
                    <li><i class="fa-solid fa-ban"></i> Block and report in one tap</li>
                </ul>

                @if(session('waitlist'))
                    <p class="fw-bold" role="status">{{ session('waitlist') }}</p>
                @elseif(Route::has('chat.waitlist'))
                    <form method="POST" action="{{ route('chat.waitlist') }}">
                        @csrf
                        <div class="da-wait">
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Your email" aria-label="Email" required>
                            <button type="submit" class="da-btn">Notify me</button>
                        </div>
                        <label class="small mt-2 d-block">
                            <input type="checkbox" name="adult" value="1" required> I am 18 years old or above
                        </label>
                        @if($errors->has('email') || $errors->has('adult'))
                            <div class="text-danger small mt-1">{{ $errors->first('email') ?: $errors->first('adult') }}</div>
                        @endif
                    </form>
                @else
                    <span class="da-btn">Coming Soon</span>
                @endif
            </div>

            <div class="da-phone" aria-hidden="true">
                <div class="fw-bold small"><i class="fa-solid fa-circle" style="color:#22c55e;font-size:8px"></i> Live Chat preview</div>
                <div class="da-bubble">Hi! Are you from Mumbai too?</div>
                <div class="da-bubble me">Yes, from Thane. You?</div>
                <div class="da-bubble">I'm from Panvel 🙂</div>
                <div class="da-type da-skel"></div>
            </div>
        </div>
    </section>

    {{-- CITIES --}}
    <section class="da-sec" id="cities">
        <div class="da-head">
            <h2>Browse by city</h2>
            <input type="search" id="citySearch" class="form-control da-city-input" placeholder="Search city..." aria-label="Search city">
        </div>
        <div class="da-cities">
            @foreach($cities as $city)
                <a class="da-city city-item" href="{{ url('locations/'.$city['slug']) }}" data-name="{{ Str::lower($city['name']) }}">
                    <span>{{ $city['name'] }}</span>
                    <small>{{ $city['count'] }}</small>
                </a>
            @endforeach
        </div>
        <p id="cityNone" class="da-empty mt-3" hidden>No city found with that name.</p>
        <div class="text-center mt-4"><a class="da-btn" href="{{ url('locations') }}">View all cities</a></div>
    </section>

    {{-- BLOG --}}
    <section class="da-sec">
        <div class="da-head">
            <div>
                <h2>From the Blog</h2>
                <p>Guides, tips and updates</p>
            </div>
            <a class="da-more" href="{{ url('blog') }}">View all &rarr;</a>
        </div>

        @if($blogPosts->count())
            <div class="da-grid">
                @foreach($blogPosts as $post)
                    <article class="da-card da-blog">
                        <div class="da-media da-skel">
                            @if($post->featured_image)
                                <img src="{{ $post->featured_image }}" alt="{{ $post->featured_image_alt ?: $post->title }}" loading="lazy"
                                     width="{{ $post->featured_image_width }}" height="{{ $post->featured_image_height }}">
                            @endif
                        </div>
                        <div class="da-body">
                            @if($post->category)
                                <span class="small fw-bold text-uppercase" style="color:var(--da)">{{ $post->category->name }}</span>
                            @endif
                            <h3 class="da-title"><a class="stretched-link" href="{{ url('blog/'.$post->slug) }}">{{ Str::limit($post->title, 70) }}</a></h3>
                            <p class="da-desc">{{ Str::limit($post->excerpt ?: strip_tags($post->content), 120) }}</p>
                            <div class="da-loc">{{ optional($post->published_at)->format('d M Y') }} &middot; {{ $post->reading_time_minutes }} min read</div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="da-empty">No blog posts published yet.</div>
        @endif
    </section>

    <a href="#live-chat" class="da-float"><i class="fa-solid fa-comments"></i> Live Chat <em>SOON</em></a>
</div>

{{-- IMPORTANT NOTICE MODAL --}}
<div class="modal fade" id="importantNoticeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-label="Important notice">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-body text-center p-4">
                <div style="font-size:42px;color:var(--maincolor,#ff2e88)"><i class="fa-solid fa-triangle-exclamation"></i></div>

                <div id="noticeEnglish">
                    <p class="h4 fw-bold">Important Notice</p>
                    <p class="small text-start">As per <strong>dalaladda.com's</strong> policy, please do not make any <strong>advance payment</strong> to anyone while viewing or contacting any Ad.</p>
                    <p class="small text-start">If you make a payment against this policy, you will be solely responsible for it.</p>
                </div>

                <div id="noticeHindi" lang="hi" hidden>
                    <p class="h4 fw-bold">महत्वपूर्ण सूचना</p>
                    <p class="small text-start"><strong>dalaladda.com</strong> की नीति के अनुसार, किसी भी विज्ञापन (Ads) को देखने या संपर्क करने पर किसी को भी <strong>अग्रिम भुगतान (Advance Payment)</strong> न करें।</p>
                    <p class="small text-start">यदि आप नीति के खिलाफ जाकर कोई भुगतान करते हैं, तो इसके लिए आप स्वयं जिम्मेदार होंगे।</p>
                </div>

                <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm mb-3" id="noticeLangToggle">हिंदी में पढ़ें</button>
                <button type="button" class="btn w-100 rounded-pill fw-bold text-white" id="noticeOkBtn"
                        style="background:var(--pink-gradient,#ff2e88)">I Agree</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Stop the skeleton once the image loads or fails
    document.querySelectorAll('.da-media img').forEach(function (img) {
        function done() { img.closest('.da-media').classList.add('is-loaded'); }
        if (img.complete) return done();
        img.addEventListener('load', done);
        img.addEventListener('error', done);
    });
    document.querySelectorAll('.da-media').forEach(function (box) {
        if (!box.querySelector('img')) box.classList.add('is-loaded');
    });

    // City search
    document.getElementById('citySearch').addEventListener('input', function () {
        var value = this.value.trim().toLowerCase(), found = 0;
        document.querySelectorAll('.city-item').forEach(function (item) {
            var match = item.dataset.name.indexOf(value) !== -1;
            item.style.display = match ? '' : 'none';
            if (match) found++;
        });
        document.getElementById('cityNone').hidden = found > 0;
    });

    // Notice modal (first visit)
    var modalEl = document.getElementById('importantNoticeModal');
    var seen = false;
    try { seen = !!localStorage.getItem('dalaladda_notice_seen'); } catch (e) {}
    if (!seen) new bootstrap.Modal(modalEl).show();

    document.getElementById('noticeLangToggle').addEventListener('click', function () {
        var eng = document.getElementById('noticeEnglish');
        var hin = document.getElementById('noticeHindi');
        eng.hidden = !eng.hidden;
        hin.hidden = !hin.hidden;
        this.textContent = eng.hidden ? 'Read in English' : 'हिंदी में पढ़ें';
    });

    document.getElementById('noticeOkBtn').addEventListener('click', function () {
        try { localStorage.setItem('dalaladda_notice_seen', '1'); } catch (e) {}
        bootstrap.Modal.getInstance(modalEl).hide();
    });
});
</script>
@endsection
