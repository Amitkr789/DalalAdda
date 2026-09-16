@extends('layouts.app')
@section('title', 'World Largest Marketplace - List Here ')

@section('content')
<!-- ======================= -->
<!-- CATEGORY -->
<!-- ======================= -->
<style>
    
.menubar{
    background:#fff;
    padding:15px 40px;
    border-bottom:1px solid #eee;
    position:sticky !important;
    top:0;
    z-index:999;
    height: 80px;

}

.logo{
    position: relative;
    width:150px;
    top:2px;
}

.nav-right{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:20px;
    height:100%;
}



.search-boxnor{
    width:100%;
    max-width:550px;
    position:relative;
    display:flex;
    align-items:center;
}

.search-boxnor input{
    width:100%;
    height:55px;
    border-radius:50px;
    border:1px solid #eee;
    padding-left:55px;
    padding-right:112px; /* advance button ki jagah */
    font-size:15px;
    background:#fafafa;
}

.search-boxnor input:focus{
    outline:none;
    border-color:var(--maincolor);
}

.search-icon-btn{
    position:absolute;
    left:22px;
    top:50%;
    transform:translateY(-50%);
    color:#999;
    cursor:pointer;
    z-index:2;
}

.search-icon-btn:hover{
    color:var(--maincolor);
}

.advance-search-btn{
    position:absolute;
    right:6px;
    top:50%;
    transform:translateY(-50%);
    display:flex;
    align-items:center;
    gap:6px;
    background:#fff0f7;
    color:var(--maincolor);
    border:none;
    border-radius:50px;
    padding:9px 16px;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    z-index:2;
}

.advance-search-btn:hover{
    background:var(--maincolor);
    color:#fff;
}

@media(max-width:768px){
    .search-boxnor input{
        height:48px;
        padding-right:50px;
    }
    .advance-search-btn span{
        display:none;
    }
    .advance-search-btn{
        padding:9px 12px;
    }
}

/* ======================= */
/* CATEGORY */
/* ======================= */

.category-bar{
    background:white;
    border-bottom:1px solid #f1f1f1;
    padding:15px 0;
}

.category-scroll{
    display:flex;
    gap:15px;
    overflow:auto;
    scrollbar-width:none;
}


.category-scroll{
    display:flex;
    gap:12px;
    overflow-x:auto;
    padding-bottom:10px;
}

.category-item{
    min-width:max-content;
    background:var(--pink-light);
    padding:12px 20px;
    border-radius:50px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    color:#222;
}

.category-item:hover{
    background:var(--maincolor);
    color:white !important;
}

/* ACTIVE CITY */

.active-category{
    background:var(--maincolor) !important;
    color:white !important;
    box-shadow:var(--pink-shadow) ;
}

/* ======================= */
/* HERO */
/* ======================= */

.hero{
    background:
    linear-gradient(rgba(255,255,255,0.85),rgba(255,255,255,0.85)),
    url('#');
    background-size:cover;
    background-position:center;
    padding:70px 0;
}

.hero h1{
    font-family:'Playfair Display',serif;
    font-size:55px;
    font-weight:700;
}

.hero p{
    color:#666;
    font-size:18px;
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
/* ======================= */
/* PRODUCT CARD */
/* ======================= */

.product-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.06);
    transition:0.3s;
    cursor:pointer;
    margin-bottom:25px;
height:280px;
}

.product-card:hover{
    transform:translateY(-5px);
}

.product-img{
    position:relative;
 height: 100%;
}


.product-img img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.wishlist{
    position:absolute;
    top:15px;
    right:15px;
    background:white;
    width:40px;
    height:40px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.product-body{
    padding:18px;
}

.price{
    color:var(--maincolor);
    font-size:24px;
    font-weight:700;
}

.title{
    font-weight:600;
    margin:10px 0;
}

.location{
    color:#888;
    font-size:14px;
}

.badge-premium{
    background:#fff0f7;
    color:var(--maincolor);
    padding:8px 15px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

/* ======================= */
/* MOBILE */
/* ======================= */

@media(max-width:768px){

    .menubar{
        padding:15px;
    }

    .logo{
        width:110px;
    }

    .hero{
        padding:50px 15px;
        text-align:center;
    }

    .hero h1{
        font-size:34px;
    }

    .nav-right{
        gap:10px;
    }

    .search-boxnor input{
        height:48px;
    }

}
.mobile-action-row{
position:relative;
top:20px;
}
/* PREMIUM BORDER */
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
        margin-top:-10px !important;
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
</style>
<div class="container-fluid category-bar">
    <div class="container">
        <div class="category-scroll">

            <a href="{{ url('locations') }}"
               class="category-item text-decoration-none {{ request()->segment(2) ? '' : 'active-category' }}">
                <i class="bi bi-globe-central-south-asia"></i> All Cities
            </a>

            @foreach($cities as $city)
            <a href="{{ url('locations/' . $city['slug']) }}"
               class="category-item text-decoration-none">
                {{ $city['name'] }}
                <span style="background:var(--brand-accent);color:white;padding:2px 8px;border-radius:20px;font-size:11px;margin-left:4px;">
                    {{ $city['count'] }}
                </span>
            </a>
            @endforeach

        </div>
    </div>
</div>
<!-- ======================= -->
<!-- HERO -->
<!-- ======================= -->

<!-- <section class="category-hero">

<div class="container text-center">

<h1 class="hero-title">

Explore All Categories

</h1>

<p class="hero-subtitle mt-3">

Find premium listings across top categories and cities

</p>

</div>

</section> -->

<!-- ======================= -->
<!-- LISTING -->
<!-- ======================= -->
<div class="container mt-4">
<!-- ======================= -->
<!-- LISTING -->
<!-- ======================= -->

<div class="container-fluid mt-5 p-1">

@if($ads->count())

<h3 class="mb-4 fw-bold">
    Sponsored Listings
</h3>

<div class="row">

@foreach($ads as $ad)

@php
    $images = $ad->images ?? [];

    $firstImage = !empty($images[0])
        ? asset('uploads/ads/'.$images[0])
        : 'https://placehold.co/600x800';

    $isPremiumSlider = in_array(
        strtolower($ad->keyword),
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
         onclick="window.location.href='{{ url('ad/'.$ad->slug) }}'">

        <!-- PREMIUM ICON -->
        @if(in_array(strtolower($ad->keyword), ['vvip','premium']))

        <div class="premium-badge">

            <i class="fa-solid fa-crown"></i>

            {{($ad->keyword)}}

        </div>

        @endif
        <div class="row g-0 h-100">
                    @if(in_array(strtolower($ad->keyword), ['vvip','premium','top']))

            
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
                             alt="{{ $ad->title }}">

                    </div>

                @endforeach

            </div>

            <button class="carousel-control-prev"
                    type="button"
                    data-bs-target="#adSlider{{ $ad->id }}"
                    data-bs-slide="prev">

                <span class="carousel-control-prev-icon"></span>

            </button>

            <button class="carousel-control-next"
                    type="button"
                    data-bs-target="#adSlider{{ $ad->id }}"
                    data-bs-slide="next">

                <span class="carousel-control-next-icon"></span>

            </button>

        </div>

    @else


            <img src="{{ $firstImage }}"
                 alt="{{ $ad->title }}">



    @endif
        </div>
</div>
@endif
            @php
$isPremium = in_array(strtolower($ad->keyword), ['vvip','premium','top']);
@endphp

<div class="{{ $isPremium ? 'col-8 col-md-9' : 'col-12' }} p-0"><div class="product-body">

    
                <div class="badge-premium">

                    {{ $ad->keyword ?? 'Free' }}

                </div>

            <div class="title phone_desc">

                <a href="{{ url('ad/'.$ad->slug) }}" style="color:var(--maincolor);text-decoration: none;">{{ Str::limit($ad->title, 40) }}</a>


            </div>
            <div class="title deskto_desc">

                <a href="{{ url('ad/'.$ad->slug) }}" style="color:var(--maincolor);text-decoration: none;">{{ Str::limit($ad->title, 60) }}</a>


            </div>
            <div class="description phone_desc" style="font-size:13px;">
               {!! \Illuminate\Support\Str::words(strip_tags($ad->description), 12) !!}
            </div>
            <div class="description deskto_desc" style="font-size:13px;">
               {!! \Illuminate\Support\Str::words(strip_tags($ad->description), 40) !!}
            </div>

            <div class="location mt-2 fw-bold">

                <i class="fa-solid fa-location-dot"></i>

                {{ $ad->locations[0] ?? 'Location' }}

            </div>

        </div>
  @php
    $keyword = strtolower($ad->keyword);
@endphp

@if(in_array($keyword, ['top','vvip','premium','vvip']))

<div class="row mobile-action-row mx-2">
    <div class="d-flex">

        {{-- Call Button --}}
        <a href="tel:{{ $ad->phone_number }}"
           class="btn-call trackClick"
           data-id="{{ $ad->id }}"
           data-type="call"
           style="position:relative;top:-30px;text-decoration:none;">

            <button class="btn phone_btn">
                <i class="fa-solid fa-phone"></i>
                <span class="mobile_v">Call</span>
            </button>

        </a>

        {{-- WhatsApp only for Combo, Premium, VVIP --}}
        @if(in_array($keyword, ['premium','vvip']))

        <a href="https://wa.me/{{ $ad->whatsapp_number }}"
           target="_blank"
           class="btn-whatsapp trackClick mx-2"
           data-id="{{ $ad->id }}"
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

<!-- PAGINATION -->

<div class="d-flex justify-content-center mt-4 mb-5">

    {{ $ads->links() }}

</div>

@endif

</div>
</div>

@endsection