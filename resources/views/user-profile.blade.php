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

@endphp

<style>

body{
    background:#fff7fb;
    font-family:'Montserrat',sans-serif;
}

/*
=====================================
PROFILE HERO
=====================================
*/

.profile-cover{

    height:320px;

    background:
    linear-gradient(
        135deg,
        rgba(255,77,141,.85),
        rgba(124,77,255,.85)
    ),

    url('{{ $user->profile_photo? asset("uploads/profile/".$user->profile_photo)
        : "https://placehold.co/1600x600"
    }}');

    background-size:cover;
    background-position:center;

    border-radius:0 0 40px 40px;

    position:relative;
}

/*
=====================================
PROFILE CARD
=====================================
*/

.profile-card{

    margin-top:-90px;

    background:#fff;

    border-radius:35px;

    padding:35px;

    box-shadow:
    0 15px 40px rgba(0,0,0,.08);
}

.profile-avatar{

    width:160px;
    height:160px;

    border-radius:50%;

    object-fit:cover;

    border:6px solid #fff;

    box-shadow:
    0 10px 30px rgba(0,0,0,.15);
}

.profile-name{

    font-size:34px;
    font-weight:700;
    color:#222;
}

.profile-username{

    color:#ff4d8d;
    font-weight:600;
}

.profile-bio{

    color:#666;
    line-height:1.8;
    font-size:15px;
}

/*
=====================================
BADGES
=====================================
*/

.badge-wrap{

    display:flex;

    flex-wrap:wrap;

    gap:10px;

    margin-top:20px;
}

.profile-badge{

    background:#fff0f7;

    color:#ff4d8d;

    padding:10px 18px;

    border-radius:50px;

    font-size:13px;

    font-weight:600;

    border:1px solid #ffd4e5;
}

/*
=====================================
SOCIAL
=====================================
*/

.social-btn{

    width:45px;
    height:45px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#fff0f7;

    color:#ff4d8d;

    text-decoration:none;

    transition:.3s;
}

.social-btn:hover{

    background:#ff4d8d;
    color:#fff;

    transform:translateY(-3px);
}

/*
=====================================
SECTION
=====================================
*/

.section-title{

    font-size:22px;

    font-weight:700;

    margin-bottom:20px;

    color:#222;
}

/*
=====================================
ADS CARD
=====================================
*/

.ad-card{

    background:#fff;

    border-radius:25px;

    overflow:hidden;

    transition:.3s;

    height:100%;

    box-shadow:
    0 10px 30px rgba(0,0,0,.06);
}

.ad-card:hover{

    transform:translateY(-5px);
}

.ad-card img{

    width:100%;
    height:240px;
    object-fit:cover;
}

.ad-content{

    padding:20px;
}

.ad-title{

    font-size:18px;
    font-weight:700;
}

.ad-location{

    color:#888;
    font-size:14px;
}

.btn-view{

    background:
    linear-gradient(
        45deg,
        #ff4d8d,
        #7c4dff
    );

    color:#fff;

    border:none;

    border-radius:50px;

    padding:10px 20px;

    text-decoration:none;

    font-weight:600;
}

/*
=====================================
INFO CARD
=====================================
*/

.info-card{

    background:#fff;

    border-radius:25px;

    padding:25px;

    box-shadow:
    0 10px 30px rgba(0,0,0,.06);
}

</style>

<!-- HERO -->

<br><br><br><br>
<div class="container mb-5">

    <!-- PROFILE CARD -->

    <div class="profile-card">

        <div class="row align-items-center">

            <div class="col-lg-3 text-center">

                <img src="{{ $user->profile_photo
                    ? asset('uploads/profile/'.$user->profile_photo)
                    : 'https://placehold.co/300x300'
                }}"
                     class="profile-avatar">

            </div>

            <div class="col-lg-6">

                <h1 class="profile-name">

                    {{ $user->name }}

                </h1>

                <div class="profile-username">

                    @ {{ $user->slug }}

                </div>

                <div class="profile-bio mt-3">

                    {{ $user->bio
                        ?? 'No bio available'
                    }}

                </div>

                <!-- LOCATIONS -->

                <div class="badge-wrap">

                    @foreach($locations as $loc)

                        <span class="profile-badge">

                            <i class="fa-solid fa-location-dot"></i>

                            {{ $loc }}

                        </span>

                    @endforeach

                </div>

            </div>

            <div class="col-lg-3">

                <div class="d-flex gap-2 justify-content-lg-end mt-4 mt-lg-0">

                    @if(!empty($social['instagram']))
                    <a href="{{ $social['instagram'] }}"
                       target="_blank"
                       class="social-btn">

                        <i class="fab fa-instagram"></i>

                    </a>
                    @endif

                    @if(!empty($social['telegram']))
                    <a href="{{ $social['telegram'] }}"
                       target="_blank"
                       class="social-btn">

                        <i class="fab fa-telegram"></i>

                    </a>
                    @endif

                    @if(!empty($social['facebook']))
                    <a href="{{ $social['facebook'] }}"
                       target="_blank"
                       class="social-btn">

                        <i class="fab fa-facebook-f"></i>

                    </a>
                    @endif

                    @if(!empty($social['website']))
                    <a href="{{ $social['website'] }}"
                       target="_blank"
                       class="social-btn">

                        <i class="fa-solid fa-globe"></i>

                    </a>
                    @endif

                    <!-- SHARE -->

                    <button class="social-btn"
                            onclick="shareProfile()">

                        <i class="fa-solid fa-share-nodes"></i>

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- INFO -->

    <div class="row mt-4">

        <div class="col-lg-4 mb-4">

            <div class="info-card">

                <h4 class="section-title">

                    Contact Info

                </h4>

                <p>

                    <i class="fa-solid fa-phone text-danger"></i>

                    {{ $user->phone ?? 'N/A' }}

                </p>

                <p>

                    <i class="fa-brands fa-whatsapp text-success"></i>

                    {{ $user->whatsapp_number ?? 'N/A' }}

                </p>

                <p>

                    <i class="fa-solid fa-location-dot text-danger"></i>

                    {{ $user->address ?? 'N/A' }}

                </p>

            </div>

        </div>

        <div class="col-lg-8">

            <div class="info-card">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="section-title mb-0">

                        Active Ads

                    </h4>

                    <span class="badge bg-dark">

                        {{ $ads->count() }} Ads

                    </span>

                </div>

                <div class="row">

                    @forelse($ads as $ad)

                    @php
                        $imgs = safe_json($ad->images);
                        $locs = safe_json($ad->locations);
                    @endphp

                    <div class="col-md-6 mb-4">

    <div class="product-card trackClick" onclick="window.location.href='{{ url('ad/'.$ad->slug) }}'" 
   data-id="{{ $ad->id }}"
   data-type="connect">

                <div class="product-img">
                    
                    <img src="{{ asset('uploads/ads/'.$ad->images[0]) }}">

                  <!--   <div class="wishlist">

                        <i class="fa-regular fa-heart"></i>

                    </div> -->

                </div>

                <div class="product-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div class="badge-premium">
                            {{ $ad->keyword ?? 'Premium' }}
                        </div>

                    </div>

                    <div class="title">
                         {{ Str::limit($ad->title,25) }}
                    </div>

                    <div class="location">

                        <i class="fa-solid fa-location-dot"></i>

                        {{ $ad->locations[0] ?? '' }} • {{ $ad->keyword ?? 'Premium' }}

                    </div>

                </div>
        

            </div>

</div>

                    @empty

                    <div class="col-12">

                        <div class="text-muted">

                            No active ads available

                        </div>

                    </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

<script>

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