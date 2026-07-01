@extends('layouts.app')

@section('title', $ad->title)
@section('meta_description', Str::limit(strip_tags($ad->description), 160))
@section('meta_keywords', is_array($ad->meta_keywords) 
    ? implode(',', $ad->meta_keywords) 
    : $ad->meta_keywords)
@section('content')

@php

function safe_json($data){
    if(is_string($data)){
        $data = json_decode($data, true);
    }
    return is_array($data) ? $data : [];
}

$images = safe_json($ad->images);
$locations = safe_json($ad->locations);
$services = safe_json($ad->services);
$attention = safe_json($ad->attention_to);
$places = safe_json($ad->places);

@endphp

<style>

body{
    font-family:'Montserrat',sans-serif;
    /*background:linear-gradient(135deg,#fff0f5,#ffe6f0);*/
}

.mobile-action-row{
position:relative;
top:20px;
}
.wh_btn{
    background:#25D366 !important;
    border-color:#25D366 !important;
    color:#fff !important;
    border-radius:30px;
    padding:8px 16px;
    font-size:14px;
    font-weight:600;
    transition:.3s;
}

.wh_btn:hover{
    background:#1ebe5d !important;
    border-color:#1ebe5d !important;
    color:#fff !important;
    transform:translateY(-2px);
}

.wh_btn i{
    margin-right:5px;
}
.phone_btn{
    background:#111827 !important;
    color:#fff !important;
    border-radius:30px;
    padding:8px 16px;
    border:none;
}
@media (max-width: 768px){
.mobile_v{
display:none;
}
 .wh_btn{
        width:42px;
        height:42px;
        padding:0;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .wh_btn span{
        display:none;
    }

    .wh_btn i{
        margin:0;
        font-size:20px;
    }
.phone_btn{
        width:42px;
        height:42px;
        padding:0;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .phone_btnspan{
        display:none;
    }

    .phone_btni{
        margin:0;
        font-size:18px;
    }
    .product-card{
        border-radius:15px;
        overflow:hidden;
    }

    .product-img img{
        height:100%;
        width:100%;
        object-fit:cover;
    }

    .product-body{
        padding:10px;
    }

    .badge-premium{
        padding:5px 10px;
        font-size:11px;
    }

    .title{
        font-size:14px;
        line-height:1.4;
        margin:5px 0;
    }

    .description{
        font-size:12px !important;
        line-height:1.4;
    }

    .location{
        font-size:12px;
        margin-top:5px !important;
    }

    /* buttons row */

    .mobile-action-row{
        position: relative;
        display: none;
        top:-10px !important;
        display:flex;
        float: right;
    }

    .mobile-action-row .btn{
        padding:4px 8px;
        font-size:13px;
    }

    .btn-call,
    .btn-whatsapp{
        position:static !important;
        top:auto !important;
    }

}
/* PROFILE IMAGE */
.profile-img{
    width:140px;
    height:140px;
    object-fit:cover;
    border:5px solid #ff2e88;
    margin-top:-70px;
}

/* TITLE FONT */
.profile-name{
    font-family:'Playfair Display', serif;
}
.badge-wrap{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:10px;
}

/* BADGES */
.badge-chip{
    background: linear-gradient(45deg,#fff0f7,#ffe6f0);
    color:#ff2e88;
    padding:8px 14px;
    border-radius:50px;
    font-size:13px;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    gap:5px;
    border:1px solid #ffd1e6;
    transition:0.3s;
    white-space:nowrap;
}

.badge-chip:hover{
    background:#ff2e88;
    color:#fff;
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(255,46,136,0.2);
}

.section-title{
    font-size:18px;
    font-weight:700;
    margin-top:25px;
    margin-bottom:10px;
    color:#333;
}
/* BUTTONS */
.top_type .btn-call{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:#fff;
    border-radius:50px;
    padding:10px 20px;
    text-decoration:none;
    font-weight:600;
}

.top_type .btn-whatsapp{
    background:#25D366;
    color:#fff;
    border-radius:50px;
    padding:10px 20px;
    text-decoration:none;
    font-weight:600;
}

/* GALLERY */
.gallery img{
    height:280px;
    width:100%;
    object-fit:cover;
    border-radius:15px;
    cursor:pointer;
     object-position: center center;

}

/* MODAL */
.modal-img{
    max-height:80vh;
}
@media screen and (max-width:776px){

.cover{
    
    background-size:cover;
}
..profile-img{
    margin-top: 60px !important;
}
}
</style>

<!-- MAIN -->
<div class="container mb-5">

    <div class="card border-0 rounded-4 p-4 ">

        <!-- HEADER -->
        <div class="row align-items-center g-4 border py-4 rounded">

    <!-- PROFILE IMAGE -->
    <div class="col-md-3 text-center ">

        <div class="position-relative d-inline-block">

            <img src="{{ $ad->user->profile_photo
        ? asset('uploads/profile/' . $ad->user->profile_photo) 
        : 'https://placehold.co/300x300' }}"
                 class="rounded-circle profile-img shadow">

            @if($ad->is_featured == 1)
            <span style="
                position:absolute;
                bottom:10px;
                right:5px;
                background:linear-gradient(45deg,#ff2e88,#ff66b2);
                color:#fff;
                width:35px;
                height:35px;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                border:3px solid #fff;
                font-size:14px;
            ">
                <i class="fa-solid fa-crown"></i>
            </span>
            @endif

        </div>

    </div>

    <!-- CONTENT -->
    <div class="col-md-9 ">

        <!-- TITLE -->
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

            <div>

                <h2 class="profile-name mb-2">
                    {{ $ad->title }}
                </h2>

                <div class="d-flex align-items-center gap-2 flex-wrap mb-3">

                    <span class="badge-chip">

                        <i class="fa-solid fa-bolt"></i>

                        {{ $ad->keyword ?? 'Free' }}

                    </span>
                    <a href="{{ url('category/'.$ad->category->slug) }}">
                    <span class="badge-chip">

                        <i class="fa-solid fa-layer-group"></i>

                        {{ $ad->category->name ?? 'Category' }}

                    </span>
                </a>

                    @if($ad->subcategory)
                    <a href="{{ url('category/'.$ad->category->slug.'/'.$ad->subcategory->slug) }}">
                    <span class="badge-chip">

                        <i class="fa-solid fa-tag"></i>

                        {{ $ad->subcategory->name }}

                    </span>
                </a>
                    @endif

                </div>

            </div>

            <!-- SHARE -->
        

        </div>

        <!-- LOCATION -->
        <div class="d-flex align-items-center gap-2 mb-3">

            <div style="
                width:42px;
                height:42px;
                border-radius:50%;
                background:#fff0f7;
                display:flex;
                align-items:center;
                justify-content:center;
                color:#ff2e88;
            ">

                <i class="fa-solid fa-location-dot"></i>

            </div>

            <div>

                <div class="fw-semibold text-dark">

                    {{ $locations[0] ?? 'Location Not Available' }}

                </div>

                <small class="text-muted">

                    Available for connection

                </small>

            </div>

        </div>
@php

$socials = $ad->social_links ?? [];

if(is_string($socials)){

    $socials = json_decode(
        $socials,
        true
    );

}

if(!is_array($socials)){

    $socials = [];

}

@endphp


@if(!empty($socials))

<div class="d-flex align-items-center flex-wrap gap-2 mb-4">

    @foreach($socials as $social)

        @php

            $platform =
                strtolower(
                    $social['platform'] ?? ''
                );

            $link =
                $social['link'] ?? '';

            if(empty($link)){

                continue;

            }

            /*
            ==========================
            ICONS
            ==========================
            */

            $icon = 'fa-globe';

            if($platform == 'instagram'){
                $icon = 'fa-instagram';
            }

            if($platform == 'facebook'){
                $icon = 'fa-facebook';
            }

            if($platform == 'telegram'){
                $icon = 'fa-telegram';
            }

            if($platform == 'website'){
                $icon = 'fa-globe';
            }

            if($platform == 'youtube'){
                $icon = 'fa-youtube';
            }

            if($platform == 'twitter'){
                $icon = 'fa-x-twitter';
            }

            if($platform == 'linkedin'){
                $icon = 'fa-linkedin';
            }

            if($platform == 'discord'){
                $icon = 'fa-discord';
            }

        @endphp

        <a href="{{ $link }}"
           target="_blank"
           class="badge-chip text-decoration-none">

            <i class="fa-brands {{ $icon }}"></i>

            {{ ucfirst($platform) }}

        </a>

    @endforeach

</div>

@endif
        <!-- ACTION BUTTONS -->
        <div class="d-flex gap-2 flex-wrap top_type">

            <a href="tel:{{ $ad->phone_number }}"
               class="btn-call trackClick"
               data-id="{{ $ad->id }}"
               data-type="call">

                <i class="fa-solid fa-phone"></i>

                Call

            </a>

            <a href="https://wa.me/{{ $ad->whatsapp_number }}"
               target="_blank"
               class="btn-whatsapp trackClick"
               data-id="{{ $ad->id }}"
               data-type="whatsapp">

                <i class="fa-brands fa-whatsapp"></i>

                WhatsApp

            </a>


            <a
               class="btn-call border-0"  onclick="shareProfile()" style="cursor: pointer;">

                <i class="fa-solid fa-share-nodes"></i>

                Share

            </a>

            @if($ad->user && $ad->user->slug)

            <a href="{{ url('/my-profile/'.$ad->user->slug) }}" target="_blank"
               class="btn-call">

                <i class="fa-solid fa-user"></i>

                My Profile

            </a>

            @endif

        </div>

    </div>

</div>

<script>

function shareProfile(){

    if(navigator.share){

        navigator.share({

            title: "{{ $ad->title }}",

            text: "Check this profile",

            url: window.location.href

        });

    }else{

        navigator.clipboard.writeText(
            window.location.href
        );

        Swal.fire({

            icon:'success',

            title:'Profile link copied'

        });

    }

}

</script>
      
      <!-- GALLERY -->
        <div class="mt-5">

            <!-- <h2 class="section-title">Gallery</h2> -->

            <div class="row g-3 gallery">

                @foreach($images as $img)

                <div class="col-md-4 col-6">
                    <img src="{{ asset('uploads/ads/'.$img) }}"
                         onclick="openModal(this)">
                </div>

                @endforeach

            </div>

        </div>

<h3 class="section-title">Locations</h3>
@if(count($mappedLocations))
<div class="badge-wrap">
    @foreach($mappedLocations as $loc)
    <a href="{{ url('locations/' . $loc['slug']) }}">
        <span class="badge-chip">
            <i class="fa-solid fa-location-dot"></i>
            {{ $loc['name'] }}
        </span>
    </a>
    @endforeach
</div>
@else
<p class="text-muted">No locations added</p>
@endif
        

        
         <!-- ABOUT -->
        <div class="mt-5">
            <h3 class="section-title">About</h3>
           <div class="ad-description">
    {!! $ad->description !!}
</div>
        </div>
        <!-- RELATED ADS -->
<hr>
@if($relatedAds->count())

<div class="mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="section-title mb-0">

            Related Ads

        </h2>
        <a href="{{ url('category/'.$ad->category->slug) }}">
        <span class="badge-chip">
            
            {{ $ad->category->name ?? '' }}
     
        </span>
           </a>
    </div>

    <div class="row">

        @foreach($relatedAds as $item)
        @php
    $images = $item->images ?? [];

    $firstImage = !empty($images[0])
        ? asset('uploads/ads/'.$images[0])
        : 'https://placehold.co/600x800';

    $isPremiumSlider = in_array(
        strtolower($item->keyword),
        ['vvip','premium']
    );
@endphp
        <div class="col-md-12 col-12 mb-4">

             <div class="product-card trackClick 
        {{ strtolower($ad->keyword) == 'vvip' 
        ? 'vvip-border' 
        : (strtolower($ad->keyword) == 'premium' 
            ? 'premium-border' 
            : '') }}"
        data-id="{{ $ad->id }}"
        data-type="connect"
         onclick="window.location.href='{{ url('ad/'.$item->slug) }}'">

        <!-- PREMIUM ICON -->
        @if(in_array(strtolower($item->keyword), ['vvip','premium']))

        <div class="premium-badge">

            <i class="fa-solid fa-crown"></i>

            {{($item->keyword)}}

        </div>

        @endif
        <div class="row g-0 h-100">
                    @if(in_array(strtolower($item->keyword), ['vvip','premium','top']))

            
<div class="col-4 col-md-3 d-flex p-0">
    <div class="product-img w-100">
    @if($isPremiumSlider && count($images) > 1)

        <div id="adSlider{{ $ad->id }}"
             class="carousel slide w-100"
             data-bs-ride="carousel">

            <div class="carousel-inner">

                @foreach($images as $key => $img)

                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                        <img src="{{ asset('uploads/ads/'.$img) }}"
                             class="d-block w-100 ad-slider-img"
                             alt="{{ $item->title }}">

                    </div>

                @endforeach

            </div>

            <button class="carousel-control-prev"
                    type="button"
                    data-bs-target="#adSlider{{ $item->id }}"
                    data-bs-slide="prev">

                <span class="carousel-control-prev-icon"></span>

            </button>

            <button class="carousel-control-next"
                    type="button"
                    data-bs-target="#adSlider{{ $item->id }}"
                    data-bs-slide="next">

                <span class="carousel-control-next-icon"></span>

            </button>

        </div>

    @else


            <img src="{{ $firstImage }}"
                 alt="{{ $item->title }}">



    @endif
        </div>
</div>
@endif
            @php
$isPremium = in_array(strtolower($item->keyword), ['vvip','premium','top']);
@endphp

<div class="{{ $isPremium ? 'col-8 col-md-9' : 'col-12' }} p-0"><div class="product-body">

    
                <div class="badge-premium">

                    {{ $item->keyword ?? 'Free' }}

                </div>

            <div class="title phone_desc">

                <a href="{{ url('ad/'.$item->slug) }}" style="color:var(--maincolor);text-decoration: none;">{{ Str::limit($item->title, 20) }}</a>


            </div>
            <div class="title deskto_desc">

                <a href="{{ url('ad/'.$item->slug) }}" style="color:var(--maincolor);text-decoration: none;">{{ Str::limit($item->title, 60) }}</a>


            </div>
            <div class="description phone_desc" style="font-size:13px;">
               {!! \Illuminate\Support\Str::words(strip_tags($item->description), 10) !!}
            </div>
            <div class="description deskto_desc" style="font-size:13px;">
               {!! \Illuminate\Support\Str::words(strip_tags($item->description), 40) !!}
            </div>

            <div class="location mt-2 fw-bold">

                <i class="fa-solid fa-location-dot"></i>

                {{ $item->locations[0] ?? 'Location' }}

            </div>

        </div>
  @php
    $keyword = strtolower($item->keyword);
@endphp

@if(in_array($keyword, ['top','vvip','premium','vvip']))

<div class="row mobile-action-row mx-2">
    <div class="d-flex">

        {{-- Call Button --}}
        <a href="tel:{{ $item->phone_number }}"
           class="btn-call trackClick"
           data-id="{{ $item->id }}"
           data-type="call"
           style="position:relative;top:-30px;text-decoration:none;">

            <button class="btn phone_btn">
                <i class="fa-solid fa-phone"></i>
                <span class="mobile_v">Call</span>
            </button>

        </a>

        {{-- WhatsApp only for Combo, Premium, VVIP --}}
        @if(in_array($keyword, ['premium','vvip']))

        <a href="https://wa.me/{{ $item->whatsapp_number }}"
           target="_blank"
           class="btn-whatsapp trackClick mx-2"
           data-id="{{ $item->id }}"
           data-type="whatsapp"
           style="position:relative;top:-30px;text-decoration:none;">

            <button class="btn wh_btn">
                <i class="fa-brands fa-whatsapp"></i>
                <span class="mobile_v">WhatsApp</span>
            </button>

        </a>

        @endif

    </div>
</div>

@endif



    </div>
        </div>
       
     

    </div>

        </div>

        @endforeach

    </div>

</div>

@endif
    </div>
<h5 class="text-center" style="font-family:var(--headfont);">All ads from <a href="{{ url('category/'.$ad->category->slug) }}" class="fw-bold" style="font-family:var(--headfont);color: var(--maincolor);">{{ $ad->category->name ?? 'Category' }} catgories ></a>
</h5>
</div>

<!-- MODAL -->
<div class="modal fade" id="imgModal">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content bg-dark border-0">

            <div class="modal-body text-center">

                <img id="modalImg" class="img-fluid modal-img rounded">

            </div>

        </div>

    </div>

</div>

<script>

function openModal(img){
    $("#modalImg").attr("src", $(img).attr("src"));
    $("#imgModal").modal("show");
}

</script>

@endsection