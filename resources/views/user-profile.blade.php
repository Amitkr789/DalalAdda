@extends('layouts.app')

@section('title', $user->name)

@section(
    'meta_keywords',
    $user->name.','.$user->location
)

@section('content')

@php

function safe_json($data){

    if(is_string($data)){

        $data = json_decode(
            $data,
            true
        );

    }

    return is_array($data)
        ? $data
        : [];
}

$locations = safe_json(
    $user->locations
);

$social = safe_json(
    $user->social_links
);

// Flatten every image across every ad into one gallery feed,
// so photos can be browsed on their own — separate from the ad text.
$galleryItems = collect();

foreach ($ads as $ad) {
    foreach (($ad->images ?? []) as $img) {
        if (!empty($img)) {
            $galleryItems->push(['ad' => $ad, 'img' => $img]);
        }
    }
}

@endphp

<style>

/* @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap'); */

:root{
    --primary:#ff2e88;
    --primary-dark:rgb(207, 27, 90);
    --gold:#ffa920;
    --bg:#f7f3ef;
    --ink:#ff2e88;
    --muted:#f862a3;
    --card:#ffffff;
    --tint:#f6eef0;
    --border:#e8e0e3;
    --blue:#9a64ff;
    --r-xl:20px;
    --r-lg:14px;
    --r-md:12px;
    --r-sm:8px;
    --shadow-1:0 6px 20px rgba(36,28,44,.06);
    --shadow-2:0 12px 32px rgba(36,28,44,.10);
}

body{
    background:var(--bg);
    font-family:'Montserrat',sans-serif;
    color:var(--ink);
}

.profile-wrap{
    max-width:1000px;
    margin:0 auto;
    padding-top:36px;
}

/*
=====================================
PROFILE CARD
=====================================
*/

.profile-card{
    background:var(--card);
    border-radius:var(--r-xl);
    padding:32px;
    box-shadow:var(--shadow-2);
    position:relative;
    z-index:2;
    display:flex;
    gap:28px;
    align-items:flex-start;
    flex-wrap:wrap;
}

.profile-avatar{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    border:6px solid #fff;
    box-shadow:0 8px 24px rgba(0,0,0,.14);
    display:block;
}

.profile-main{
    flex:1 1 280px;
    min-width:0;
}

.profile-name{
    font-family:'Playfair Display',serif;
    font-size:30px;
    font-weight:700;
    margin:0;
    display:flex;
    align-items:center;
    gap:10px;
}

.verified-tick{
    color:var(--primary);
    font-size:18px;
}

.profile-username{
    color:var(--muted);
    font-weight:600;
    margin-top:2px;
}

.profile-bio{
    color:#665f70;
    line-height:1.75;
    font-size:14.5px;
    margin-top:14px;
    max-width:56ch;
}

.badge-wrap{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:16px;
}

.profile-badge{
    background:var(--tint);
    color:var(--primary);
    padding:7px 14px;
    border-radius:var(--r-sm);
    font-size:12.5px;
    font-weight:600;
    border:1px solid var(--border);
    display:inline-flex;
    align-items:center;
    gap:6px;
}

.profile-stats{
    display:flex;
    gap:26px;
    margin-top:20px;
    flex-wrap:wrap;
}

.stat{
    display:flex;
    flex-direction:column;
}

.stat-num{
    font-weight:800;
    font-size:16px;
}

.stat-label{
    font-size:11px;
    color:var(--muted);
    text-transform:uppercase;
    letter-spacing:.04em;
}

.profile-side{
    flex:0 0 auto;
    margin-left:auto;
}

.social-row{
    display:flex;
    gap:8px;
}

.social-btn{
    width:40px;
    height:40px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:var(--tint);
    color:var(--primary);
    text-decoration:none;
    transition:.25s;
    border:none;
    cursor:pointer;
}

.social-btn:hover{
    background:var(--primary);
    color:#fff;
    transform:translateY(-2px);
}

.social-btn:focus-visible{
    outline:2px solid var(--primary);
    outline-offset:2px;
}

/*
=====================================
TABS
=====================================
*/

.profile-tabs{
    position:relative;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    background:var(--card);
    border-radius:var(--r-md);
    /* border:1px solid var(--border); */
    padding:0;
    margin:28px 0 22px;
}

.tab-indicator{
    position:absolute;
    bottom:-1px;
    left:0;
    height:2px;
    width:33.333%;
    background:var(--primary);
    transition:transform .35s cubic-bezier(.4,0,.2,1);
    z-index:0;
}

.tab-btn{
    position:relative;
    z-index:1;
    border:none;
    background:transparent;
    padding:14px 10px;
    font-weight:700;
    font-size:13.5px;
    color:var(--muted);
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    transition:color .25s;
}

.tab-btn.active{
    color:var(--primary);
}

.tab-btn:focus-visible{
    outline:2px solid var(--primary);
    outline-offset:-2px;
}

.tab-panel{
    animation:fadeUp .35s ease;
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(8px);}
    to{opacity:1;transform:translateY(0);}
}

@media(prefers-reduced-motion:reduce){
    .tab-panel{animation:none;}
    .tab-indicator{transition:none;}
    .post-card, .gallery-item img{transition:none;}
}

/*
=====================================
FEED / AD CARD
=====================================
*/

.feed{
    display:flex;
    flex-direction:column;
    gap:20px;
    max-width:760px;
    margin:0 auto;
}

.post-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:var(--r-lg);
    overflow:hidden;
    cursor:pointer;
    transition:border-color .2s, box-shadow .2s;
    position:relative;
    display:flex;
    flex-direction:row;
}

.post-card:hover{
    border-color:var(--primary);
    box-shadow:var(--shadow-1);
}

.post-media{
    position:relative;
    flex-shrink:0;
    width:120px;
    aspect-ratio:1/1;
    background:#f2eeec;
}

.post-media img,
.post-media .carousel,
.post-media .carousel-item,
.post-media .carousel-item img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

@media(min-width:700px){
    .post-media{width:150px;}
}

.tier-flag{
    position:absolute;
    top:12px;
    left:12px;
    z-index:2;
    padding:6px 12px;
    border-radius:var(--r-sm);
    font-size:11px;
    font-weight:800;
    letter-spacing:.03em;
    color:#fff;
    display:flex;
    align-items:center;
    gap:5px;
    text-transform:uppercase;
}

.tier-vvip{background:var(--gold);}
.tier-premium{background:var(--primary);}
.tier-top{background:#ff2e88;}

.post-body{
    padding:20px;
    flex:1;
    display:flex;
    flex-direction:column;
    gap:8px;
    min-width:0;
}

.tier-chip{
    align-self:flex-start;
    font-size:11px;
    font-weight:700;
    color:var(--muted);
    background:var(--tint);
    padding:4px 12px;
    border-radius:var(--r-sm);
    text-transform:uppercase;
    letter-spacing:.03em;
}

.post-title{
    font-family:'Playfair Display',serif;
    font-size:17px;
    font-weight:700;
    margin:0;
}

.post-title a{
    color:var(--ink);
    text-decoration:none;
}

.post-title a:hover{
    color:var(--primary);
}

.post-desc{
    color:#7a7386;
    font-size:13.5px;
    line-height:1.6;
    margin:0;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}

.post-location{
    color:var(--blue);
    font-size:12.5px;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:6px;
}

.post-actions{
    display:flex;
    gap:10px;
    margin-top:8px;
}

.btn-call, .btn-wa{
    flex:1;
    border:none;
    border-radius:var(--r-sm);
    padding:10px 16px;
    font-weight:700;
    font-size:13px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    text-decoration:none;
    transition:.2s;
}

.btn-call{
    background:var(--primary);
    color:#fff;
}

.btn-wa{
    background:#e9fbf1;
    color:#1fa855;
}

.btn-call:hover{
    background:var(--primary-dark);
}

.btn-wa:hover{
    filter:brightness(.97);
}

/*
=====================================
GALLERY
=====================================
*/

.gallery-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:6px;
}

@media(min-width:700px){
    .gallery-grid{
        grid-template-columns:repeat(4,1fr);
        gap:10px;
    }
}

.gallery-item{
    position:relative;
    aspect-ratio:1/1;
    border-radius:var(--r-sm);
    overflow:hidden;
    display:block;
    background:#f2eeec;
}

.gallery-item img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .4s;
}

.gallery-item:hover img{
    transform:scale(1.06);
}

.gallery-tier{
    position:absolute;
    top:8px;
    right:8px;
    width:26px;
    height:26px;
    border-radius:50%;
    background:var(--gold);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
}

.gallery-overlay{
    position:absolute;
    inset:auto 0 0 0;
    padding:10px 10px 8px;
    background:linear-gradient(to top, rgba(0,0,0,.75), transparent);
    opacity:0;
    transition:opacity .25s;
    color:#fff;
}

.gallery-item:hover .gallery-overlay,
.gallery-item:focus-visible .gallery-overlay{
    opacity:1;
}

.gallery-title{
    display:block;
    font-size:12px;
    font-weight:700;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.gallery-loc{
    display:flex;
    align-items:center;
    gap:4px;
    font-size:10.5px;
    opacity:.85;
    margin-top:2px;
}

/*
=====================================
ABOUT
=====================================
*/

.about-grid{
    max-width:520px;
    margin:0 auto;
}

.info-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:var(--r-lg);
    padding:26px;
}

.info-list{
    list-style:none;
    padding:0;
    margin:0;
    display:flex;
    flex-direction:column;
    gap:14px;
}

.info-list li{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:14px;
    color:#4d4657;
}

.info-list i{
    width:36px;
    height:36px;
    border-radius:50%;
    background:var(--tint);
    color:var(--primary);
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.section-title{
    font-family:'Playfair Display',serif;
    font-size:19px;
    font-weight:700;
    margin-bottom:16px;
}

/*
=====================================
EMPTY STATES
=====================================
*/

.empty-state{
    text-align:center;
    padding:60px 20px;
    color:var(--muted);
}

.empty-state i{
    font-size:34px;
    color:var(--border);
    margin-bottom:14px;
    display:block;
}

/*
=====================================
MOBILE
=====================================
*/

@media(max-width:576px){

    .profile-card{
        padding:22px;
        flex-direction:column;
        align-items:center;
        text-align:center;
    }

    .post-media{
        width:96px;
    }

    .profile-avatar{
        width:110px;
        height:110px;
    }

    .profile-main{
        text-align:center;
    }

    .badge-wrap, .profile-stats{
        justify-content:center;
    }

    .profile-side{
        margin-left:0;
        width:100%;
    }

    .social-row{
        justify-content:center;
    }

    .profile-name{
        font-size:24px;
        justify-content:center;
    }
}

</style>

<div class="container profile-wrap mb-5">

    <!-- PROFILE CARD -->

    <div class="profile-card">

        <img src="{{ $user->profile_photo ? asset('uploads/profile/'.$user->profile_photo) : 'https://placehold.co/300x300' }}"
             alt="{{ $user->name }}"
             class="profile-avatar">

        <div class="profile-main">

            <h1 class="profile-name">
                {{ $user->name }}
                @if($user->is_verified ?? false)
                    <i class="fa-solid fa-circle-check verified-tick" title="Verified profile"></i>
                @endif
            </h1>

            <div class="profile-username">{{ '@' }}{{ $user->slug }}</div>

            <p class="profile-bio">{{ $user->bio ?? 'No bio available' }}</p>

            @if(count($locations))
            <div class="badge-wrap">
                @foreach($locations as $loc)
                    <span class="profile-badge">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $loc }}
                    </span>
                @endforeach
            </div>
            @endif

            <div class="profile-stats">
                <div class="stat">
                    <span class="stat-num">{{ $ads->count() }}</span>
                    <span class="stat-label">Active Ads</span>
                </div>
                @if(!empty($user->created_at))
                <div class="stat">
                    <span class="stat-num">{{ optional($user->created_at)->format('M Y') }}</span>
                    <span class="stat-label">Member Since</span>
                </div>
                @endif
            </div>

        </div>

        <div class="profile-side">
            <div class="social-row">

                @if(!empty($social['instagram']))
                <a href="{{ $social['instagram'] }}" target="_blank" class="social-btn" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                @endif

                @if(!empty($social['telegram']))
                <a href="{{ $social['telegram'] }}" target="_blank" class="social-btn" aria-label="Telegram">
                    <i class="fab fa-telegram"></i>
                </a>
                @endif

                @if(!empty($social['facebook']))
                <a href="{{ $social['facebook'] }}" target="_blank" class="social-btn" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                @endif

                @if(!empty($social['website']))
                <a href="{{ $social['website'] }}" target="_blank" class="social-btn" aria-label="Website">
                    <i class="fa-solid fa-globe"></i>
                </a>
                @endif

                <button type="button" class="social-btn" onclick="shareProfile()" aria-label="Share profile">
                    <i class="fa-solid fa-share-nodes"></i>
                </button>

            </div>
        </div>

    </div>

    <!-- TABS -->

    <div class="profile-tabs" role="tablist">
        <span class="tab-indicator"></span>
        <button type="button" class="tab-btn active" data-tab="ads" role="tab" aria-selected="true">
            <i class="fa-solid fa-rectangle-list"></i> Ads
        </button>
        <button type="button" class="tab-btn" data-tab="gallery" role="tab" aria-selected="false">
            <i class="fa-solid fa-images"></i> Gallery
        </button>
        <button type="button" class="tab-btn" data-tab="about" role="tab" aria-selected="false">
            <i class="fa-solid fa-circle-info"></i> About
        </button>
    </div>

    <!-- ADS TAB -->

    <div id="tab-ads" class="tab-panel">
        <div class="feed">

            @forelse($ads as $ad)

                @php
                    $images = $ad->images ?? [];
                    $keyword = strtolower($ad->keyword ?? '');
                    $isPremiumTier = in_array($keyword, ['vvip','premium','top']);
                    $isPremiumSlider = in_array($keyword, ['vvip','premium']);
                    $firstImage = !empty($images[0])
                        ? asset('uploads/ads/'.$images[0])
                        : 'https://placehold.co/600x800';
                @endphp

                <div class="post-card trackClick {{ $isPremiumTier ? 'has-media' : '' }}"
                     data-id="{{ $ad->id }}"
                     data-type="connect"
                     onclick="window.location.href='{{ url('ad/'.$ad->slug) }}'">

                    @if($keyword === 'vvip')
                        <div class="tier-flag tier-vvip"><i class="fa-solid fa-crown"></i> VVIP</div>
                    @elseif($keyword === 'premium')
                        <div class="tier-flag tier-premium"><i class="fa-solid fa-crown"></i> Premium</div>
                    @elseif($keyword === 'top')
                        <div class="tier-flag tier-top"><i class="fa-solid fa-star"></i> Top</div>
                    @endif

                    @if($isPremiumTier)
                    <div class="post-media">
                        @if($isPremiumSlider && count($images) > 1)

                            <div id="adSlider{{ $ad->id }}"
                                 class="carousel slide"
                                 data-bs-ride="carousel"
                                 onclick="event.stopPropagation()">

                                <div class="carousel-inner">
                                    @foreach($images as $key => $img)
                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                            <img src="{{ asset('uploads/ads/'.$img) }}" alt="{{ $ad->title }}">
                                        </div>
                                    @endforeach
                                </div>

                                <button class="carousel-control-prev" type="button"
                                        data-bs-target="#adSlider{{ $ad->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                        data-bs-target="#adSlider{{ $ad->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>

                            </div>

                        @else
                            <img src="{{ $firstImage }}" alt="{{ $ad->title }}">
                        @endif
                    </div>
                    @endif

                    <div class="post-body">

                        <span class="tier-chip">{{ $ad->keyword ?? 'Free' }}</span>

                        <h3 class="post-title">
                            <a href="{{ url('ad/'.$ad->slug) }}" onclick="event.stopPropagation()">
                                {{ Str::limit($ad->title, 55) }}
                            </a>
                        </h3>

                        <p class="post-desc">
                            {{ Str::words(strip_tags($ad->description ?? ''), 26) }}
                        </p>

                        <div class="post-location">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $ad->locations[0] ?? 'Location' }}
                        </div>

                        @if(in_array($keyword, ['top','vvip','premium']))
                        <div class="post-actions">

                            <a href="tel:{{ $ad->phone_number }}"
                               class="btn-call trackClick"
                               data-id="{{ $ad->id }}"
                               data-type="call"
                               onclick="event.stopPropagation()">
                                <i class="fa-solid fa-phone"></i> Call
                            </a>

                            @if(in_array($keyword, ['premium','vvip']))
                            <a href="https://wa.me/{{ $ad->whatsapp_number }}"
                               target="_blank"
                               class="btn-wa trackClick"
                               data-id="{{ $ad->id }}"
                               data-type="whatsapp"
                               onclick="event.stopPropagation()">
                                <i class="fa-brands fa-whatsapp"></i> WhatsApp
                            </a>
                            @endif

                        </div>
                        @endif

                    </div>

                </div>

            @empty

                <div class="empty-state">
                    <i class="fa-regular fa-rectangle-list"></i>
                    <p>No active ads right now — new listings will show up here.</p>
                </div>

            @endforelse

        </div>
    </div>

    <!-- GALLERY TAB -->

    <div id="tab-gallery" class="tab-panel" hidden>

        @if($galleryItems->isEmpty())

            <div class="empty-state">
                <i class="fa-regular fa-images"></i>
                <p>No photos yet — photos from active ads will show up here.</p>
            </div>

        @else

            <div class="gallery-grid">
                @foreach($galleryItems as $item)

                    @php
                        $gKeyword = strtolower($item['ad']->keyword ?? '');
                    @endphp

                    <a href="{{ url('ad/'.$item['ad']->slug) }}" class="gallery-item">

                        <img src="{{ asset('uploads/ads/'.$item['img']) }}"
                             alt="{{ $item['ad']->title }}"
                             loading="lazy">

                        @if(in_array($gKeyword, ['vvip','premium']))
                            <span class="gallery-tier"><i class="fa-solid fa-crown"></i></span>
                        @endif

                        <div class="gallery-overlay">
                            <span class="gallery-title">{{ Str::limit($item['ad']->title, 30) }}</span>
                            <span class="gallery-loc">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $item['ad']->locations[0] ?? '' }}
                            </span>
                        </div>

                    </a>

                @endforeach
            </div>

        @endif

    </div>

    <!-- ABOUT TAB -->

    <div id="tab-about" class="tab-panel" hidden>
        <div class="about-grid">
            <div class="info-card">

                <h4 class="section-title">Contact Info</h4>

                <ul class="info-list">
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <span>{{ $user->phone ?? 'N/A' }}</span>
                    </li>
                    <li>
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>{{ $user->whatsapp_number ?? 'N/A' }}</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span>{{ $user->address ?? 'N/A' }}</span>
                    </li>
                </ul>

            </div>
        </div>
    </div>

</div>

<script>

(function(){

    var tabButtons = document.querySelectorAll('.tab-btn');
    var panels = {
        ads: document.getElementById('tab-ads'),
        gallery: document.getElementById('tab-gallery'),
        about: document.getElementById('tab-about')
    };
    var indicator = document.querySelector('.tab-indicator');

    tabButtons.forEach(function(btn, index){
        btn.addEventListener('click', function(){

            tabButtons.forEach(function(b){
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });

            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            Object.keys(panels).forEach(function(key){
                if(panels[key]){
                    panels[key].hidden = true;
                }
            });

            var target = panels[btn.dataset.tab];
            if(target){
                target.hidden = false;
            }

            indicator.style.transform = 'translateX(' + (index * 100) + '%)';

        });
    });

})();

function shareProfile(){

    let url =
        window.location.href;

    if(navigator.share){

        navigator.share({

            title:
                "{{ $user->name }}",

            text:
                "Check out this profile",

            url:url

        });

    }else{

        navigator.clipboard
            .writeText(url);

        Swal.fire({

            icon:'success',

            title:'Profile link copied'

        });

    }

}

</script>

@endsection
