<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('css/main.css') }}">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<link rel="icon" type="image/png" href="{{ asset('img/favicon.jpeg') }}">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@include('partials.site-theme')
<style>
    :root{
    --bg:#f4f2ee;
    --card:#ffffff;
    --text:#1d2226;
    --muted:#666;
    --border:#e0e0e0;
}

    .btn_p{
        padding: 5px 10px 5px 10px !important;
        font-size: 13px;
        font-weight: normal;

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
.profile-btn{
    width:50px;
    height:50px;
    border-radius:50% !important;
    border:2px solid var(--maincolor) !important;
    padding:0 !important;
    overflow:hidden;
    background:#fff;
    align-items:center;
    justify-content:center;
    transition:0.3s;
    box-shadow:var(--pink-shadow);
}

/* HOVER */
.profile-btn:hover{
    transform:translateY(-2px);
    box-shadow:var(--pink-shadow);
}

/* IMAGE */
.profile-btn img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    display:block;
}

/* INITIAL TEXT */
.profile-initial{
    width:100%;
    height:100%;
    border-radius:50%;
    background:var(--pink-gradient);
    color:#fff;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:15px;
    letter-spacing:1px;
    text-transform:uppercase;
}
/* SLOT STRIP — Published Ads */
.slot-strip {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 18px;
    font-size: 11px;
    color: #6b7280;
    font-weight: 600;
    flex-wrap: wrap;
    background: var(--pink-light);
    border-radius: 16px 16px 0 0;
    margin-top: 20px;
}
.slot-strip i { color: var(--maincolor); }
.slot-strip .slot-pill {
    background: #fff;
    color: var(--maincolor);
    border-radius: 50px;
    padding: 2px 10px;
    font-size: 11px;
    font-weight: 700;
}
.slot-strip.slot-strip-active { background: #ecfdf5; }
.slot-strip.slot-strip-active i { color: #059669; }
.slot-strip.slot-strip-active .slot-pill { color: #059669; }

/* DROPDOWN */
.dropdown-menu{
    min-width:220px;
    margin-top:12px !important;
    border:none !important;
    border-radius:18px !important;
    overflow:hidden;
}

.dropdown-item{
    font-weight:500;
    padding:12px 16px !important;
    transition:0.3s;
}

.dropdown-item:hover{
    background:#fff0f7;
    color:var(--maincolor);
    transform:translateX(4px);
}
body{
    font-family:'Montserrat', sans-serif;
    background:#fff5f9;
}

/* NAVBAR */
.custom-navbar{
    background:white;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}
.slot-card{

    border:1px solid #eee;

    border-radius:15px;

    padding:20px;

    cursor:pointer;

    transition:.3s;

    background:#fff;

}

.slot-card:hover{

    border-color:#ff4d6d;

    transform:translateY(-3px);

}

.slot-card.active{

    background:#ff4d6d;

    color:#fff;

    border-color:#ff4d6d;

}

.slot-card.active small,
.slot-card.active .text-muted{

    color:#fff !important;

}

.slot-full{

    opacity:.5;

    pointer-events:none;

    cursor:not-allowed;

    background:#f5f5f5;

}
.logo{
    font-family:'Playfair Display', serif;
    font-size:28px;
    color:var(--maincolor);
    font-weight:bold;
    position: relative;
    top: 5px;
}

/* PROFILE */

/* CARD */
.dashboard-card{
    background:white;
    border-radius:25px;
    padding:25px;
   box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px 0px, rgba(27, 31, 35, 0.15) 0px 0px 0px 1px;
    transition:0.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

/* TITLE */
.card-title{
    color:#777;
    font-size:15px;
}

.card-value{
    font-size:34px;
    font-weight:700;
    color:var(--maincolor);
}

/* PREMIUM CARD */
.premium-card{
    background:linear-gradient(45deg,var(--maincolor),#ff66b2);
    color:white;
}

/* BUTTON */
.btn-pink{
    background:linear-gradient(45deg,var(--maincolor),#ff66b2);
    color:white;
    border:none;
    border-radius:50px;
    padding:10px 25px;
}

.btn-pink:hover{
    box-shadow:0 0 15px rgba(255,46,136,0.5);
}

/* ACTIVE AD */
.ad-box img{
    height:250px;
    object-fit:cover;
}

/* MODAL PROFILE */
.profile-image{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid var(--maincolor);
}

/* MOBILE */
@media(max-width:768px){

    .card-value{
        font-size:26px;
    }

    .dashboard-card{
        padding:20px;
    }

}
/* SERVICE BUTTONS */
.service-btn{
    border:2px solid #eee;
    border-radius:50px;
    padding:10px 18px;
    background:#fff;
    color:#444;
    font-size:14px;
    transition:0.3s;
}

.small_bedges{
    border:2px solid #eee;
    border-radius:50px;
    padding:10px 18px;
    background:#fff;
    color:#444;
    font-size:14px;
    transition:0.3s;
}
.small_bedges:hover{
    border-color:var(--maincolor);
    color:var(--maincolor);
}
.service-btn:hover{
    border-color:var(--maincolor);
    color:var(--maincolor);
}

.btn-check:checked + .service-btn{
    background:linear-gradient(45deg,var(--maincolor),#ff66b2);
    border-color:var(--maincolor);
    color:#fff;
    box-shadow:0 5px 15px rgba(255,46,136,0.3);
}


/* LOCATION WRAPPER */
.location-box{
    background:#fff;
    padding:20px;
    border-radius:25px;
    border:1px solid #ffe2ee;
    box-shadow:0 5px 20px rgba(0,0,0,0.03);
}

/* SELECT */
.fancy-select{
    border-radius:18px;
    border:2px solid #f3f3f3;
    padding:13px 15px;
    transition:0.3s;
    font-size:15px;
}

.fancy-select:focus{
    border-color:var(--maincolor);
    box-shadow:none;
}

/* BUTTON */
.add-location-btn{
    height:50px;
    border-radius:18px;
    font-size:18px;
}

/* SELECTED AREA */
.selected-location-area{
    background:#fff;
    border-radius:22px;
    padding:20px;
    border:1px dashed #ffc6dd;
}

/* TAG */
.location-tag{
    background:linear-gradient(45deg,var(--maincolor),#ff66b2);
    color:#fff;
    padding:10px 18px;
    border-radius:50px;
    display:flex;
    align-items:center;
    gap:12px;
    font-size:14px;
    font-weight:600;
    animation:fadeIn 0.3s ease;
}

.location-tag i{
    cursor:pointer;
    transition:0.3s;
}

.location-tag i:hover{
    transform:rotate(90deg);
}

/* ANIMATION */
@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(5px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}
.keyword-card{

    border:2px solid #eee;

    border-radius:20px;

    padding:18px;

    cursor:pointer;

    transition:0.3s;

    background:white;

    height:100%;
}

.keyword-card:hover{

    border-color:var(--maincolor);

    transform:translateY(-3px);

    box-shadow:0 10px 25px rgba(255,46,136,0.12);

}

.keyword-card.active{

    border-color:var(--maincolor);

    background:#fff0f7;

    box-shadow:0 10px 25px rgba(255,46,136,0.15);

}

.text-pink{
    color:var(--maincolor);
}
#imageUploadWrapper img{
    width: 100px !important;
}/* =========================================
IMAGE UPLOAD SECTION
========================================= */

#imageUploadWrapper{
    display:flex;
    flex-wrap:wrap;
    gap:18px;
    align-items:flex-start;
}

/* ADD BUTTON */

#addImageBtn{
    height:140px;
    width:140px;
    border-radius:28px;
    border:2px dashed var(--maincolor);
    background:linear-gradient(
        135deg,
        rgba(255,46,136,0.08),
        rgba(255,46,136,0.15)
    );
    color:var(--maincolor);
    font-size:16px;
    font-weight:700;
    transition:0.3s ease;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    gap:10px;
    box-shadow:
        0 10px 30px rgba(255,46,136,0.08);
}

#addImageBtn::before{
    content:"+";
    font-size:38px;
    font-weight:300;
    line-height:1;
}

#addImageBtn:hover{
    transform:translateY(-4px);
    background:var(--maincolor);
    color:#fff;
    border-color:var(--maincolor);
    box-shadow:
        0 15px 35px rgba(255,46,136,0.25);
}

/* IMAGE CARD */

.image-preview-card{
    width:140px;
    height:140px;
    border-radius:28px;
    overflow:hidden;
    position:relative;
    background:#f8f9fb;
    box-shadow:
        0 12px 35px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.image-preview-card:hover{
    transform:translateY(-4px);
}

/* IMAGE */

.image-preview-card img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* OVERLAY */

.image-preview-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to top,
        rgba(0,0,0,0.65),
        rgba(0,0,0,0.05)
    );
    opacity:0;
    transition:0.3s ease;
    display:flex;
    align-items:flex-end;
    justify-content:center;
    padding:12px;
}

.image-preview-card:hover
.image-preview-overlay{
    opacity:1;
}

/* REMOVE BUTTON */

.remove-image-btn{
    width:38px;
    height:38px;
    border:none;
    border-radius:50%;
    background:#fff;
    color:var(--maincolor);
    font-size:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:0.3s ease;
    box-shadow:
        0 5px 15px rgba(0,0,0,0.15);
}

.remove-image-btn:hover{
    background:var(--maincolor);
    color:#fff;
    transform:scale(1.08);
}
.preview-box{
    width:120px;
    height:120px;
    border-radius:18px;
    overflow:hidden;
    border:2px solid #f3f3f3;
    position:relative;
    background:#fafafa;
}

.preview-img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.preview-remove{
    position:absolute;
    top:8px;
    right:8px;
    width:26px;
    height:26px;
    border-radius:50%;
    background:var(--maincolor);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    font-size:12px;
}
/* LABEL */

.form-label{
    font-size:15px;
    font-weight:700;
    color:#111827;
    margin-bottom:14px;
}

/* MOBILE */

@media(max-width:768px){

    #addImageBtn,
    .image-preview-card{
        width:110px;
        height:110px;
        border-radius:22px;
    }

    #addImageBtn{
        font-size:13px;
    }

    #addImageBtn::before{
        font-size:28px;
    }

}

.ad_load{
    border-radius: 5px;
}
@media (max-width: 768px){
    .view_all{
        display: none;
    }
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
.card_sus{
    color: var(--primary);
    cursor: pointer;

}.card_sus label{
    font-size: 13px;
    font-weight: bold;
    text-transform: uppercase;cursor: pointer;
}.card_sus i{
    font-size: 18px;
}.card_sus button{
    background: var(--primary);

}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg custom-navbar py-3">
  <div class="container">
<a href="/"><img src="{{ $globalSiteSetting->logo_url ?? asset('img/logoss.png') }}" alt="{{ $globalSiteSetting->site_name }}" class="logo" style="width:160px;"></a>


    <div class="dropdown ms-auto">

    <button class="btn profile-btn dropdown-toggle"
            data-bs-toggle="dropdown">

        @if(auth()->user()->profile_photo)

            <img src="{{ asset('uploads/profile/'.auth()->user()->profile_photo) }}"
                 alt="{{ auth()->user()->name }}">

        @else

            <div class="profile-initial">

                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                {{ strtoupper(substr(explode(' ',auth()->user()->name)[1] ?? '',0,1)) }}

            </div>

        @endif

    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow">

        <li>

            <a class="dropdown-item"
               href="/dashboard">

                <i class="fa-solid fa-table-columns me-2"></i>
                Dashboard

            </a>

        </li>
         <li>

            <a class="dropdown-item rounded-3 py-2"
                href="/my-ads"
             >

                <i class="bi bi-badge-ad-fill me-2"></i>
                Ads

            </a>


        </li>
        <li>

            <a class="dropdown-item rounded-3 py-2 openProfileModal"
                href="#"
             data-bs-toggle="modal"
             data-bs-target="#profileModal">

                <i class="fa-solid fa-user me-2"></i>
                My Profile

            </a>


        </li>

        <li>

            <a class="dropdown-item text-danger"
               href="/logout">

                <i class="fa-solid fa-right-from-bracket me-2"></i>
                Logout

            </a>

        </li>

    </ul>

</div>

  </div>
</nav>

<!-- DASHBOARD -->
<div class="container py-5">

    <div class="row g-4">
	<div class="col-md-3">
    <div class="dashboard-card">

        <div class="card-title">
            Total Ads
        </div>

        <div class="card-value">
            {{ $totalAds }}
        </div>

	<small>Showing total </small>
    </div>
</div>

<div class="col-md-3">
    <div class="dashboard-card">

        <div class="card-title">
            Active ads
        </div>

        <div class="card-value">
            {{ $activeAds }}
        </div>

	<small>Bosting Now </small>
    </div>
</div>

<div class="col-md-3">
    <div class="dashboard-card">

        <div class="card-title">
            Expired ads
        </div>

        <div class="card-value">
            {{ $expiredAds }}
        </div>

	<small>Bosting Completed</small>
    </div>
</div>
<div class="col-md-3">
    <div class="dashboard-card">

        <div class="card-title">
            Scheduled ads
        </div>

        <div class="card-value">
            {{ $scheduledAds }}
        </div>

	<small>Bosting Upcomming</small>
    </div>
</div>
        <!-- PROFILE VIEWS -->
        <!-- CONNECTIONS -->
<div class="col-md-3">
    <div class="dashboard-card">

        <div class="card-title">
            Connections
        </div>

        <div class="card-value">
            {{ $data['connect']['total'] }}
        </div>

        <small>

            @if($data['connect']['growth'] >= 0)

                <span class="text-success">
                    ↑ {{ number_format($data['connect']['growth'],1) }}%
                </span>

            @else

                <span class="text-danger">
                    ↓ {{ number_format(abs($data['connect']['growth']),1) }}%
                </span>

            @endif

            this week

        </small>

    </div>
</div>

<!-- WHATSAPP -->
<div class="col-md-3">
    <div class="dashboard-card">

        <div class="card-title">
            WhatsApp Clicks
        </div>

        <div class="card-value">
            {{ $data['whatsapp']['total'] }}
        </div>

        <small>

            @if($data['whatsapp']['growth'] >= 0)

                <span class="text-success">
                    ↑ {{ number_format($data['whatsapp']['growth'],1) }}%
                </span>

            @else

                <span class="text-danger">
                    ↓ {{ number_format(abs($data['whatsapp']['growth']),1) }}%
                </span>

            @endif

            this week

        </small>

    </div>
</div>

<!-- CALL -->
<div class="col-md-3">
    <div class="dashboard-card">

        <div class="card-title">
            Call Clicks
        </div>

        <div class="card-value">
            {{ $data['call']['total'] }}
        </div>

        <small>

            @if($data['call']['growth'] >= 0)

                <span class="text-success">
                    ↑ {{ number_format($data['call']['growth'],1) }}%
                </span>

            @else

                <span class="text-danger">
                    ↓ {{ number_format(abs($data['call']['growth']),1) }}%
                </span>

            @endif

            this week

        </small>

    </div>
</div>

        <!-- WALLET -->
        <div class="col-md-3">
            <div class="dashboard-card premium-card">

                <div class="card-title text-white">
                    Wallet Credit
                </div>

                <div class="card-value text-white">
                    {{ Auth::user()->wallet->credits ?? 0 }}
                </div>

                <button class="btn btn-light rounded-pill mt-2" data-bs-toggle="modal"
            data-bs-target="#walletModal">
                    Buy Credits
                </button>

            </div>
        </div>

    </div>

    <!-- ACTIVE AD -->
    <div class="row mt-5">

        <div class="col-lg-8">

            <div class="dashboard-card">

    <!-- TOP -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-0" style="font-family:'Playfair Display', serif;">
                Published Ads
            </h3>

            <small class="text-muted">
                Manage your Published advertisements
            </small>
        </div>
        <div><a href="/my-ads"><button class="btn btn-pink rounded-pill px-4 btn_p view_all">

           View All

        </button></a>
        <a href="/dashboard/create-ads"><button class="btn btn-pink rounded-pill px-4 btn_p">

            Add New Ad

        </button></a></div>

    </div>

    <div class="ad_load">
        <div class="row">
@if($activeAdsView->count() > 0)

@foreach($activeAdsView as $ad)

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
    {{-- SLOT TIME STRIP --}}
    @if($ad->activeSlot)
    <div class="slot-strip {{ ($ad->ad_status ?? '') === 'active' ? 'slot-strip-active' : '' }}">
        <i class="fa-solid fa-clock"></i>
        <span>Slot:</span>
        <span class="slot-pill">{{ $ad->activeSlot->slot_time }}</span>
        <span>{{ \Carbon\Carbon::parse($ad->activeSlot->start_time)->format('d M, h:i A') }}</span>
        <span>→</span>
        <span>{{ \Carbon\Carbon::parse($ad->activeSlot->end_time)->format('d M, h:i A') }}</span>
        @if($ad->activeSlot->boost > 1)
        <span class="slot-pill"><i class="fa-solid fa-rocket"></i> {{ $ad->activeSlot->boost }}× Boost</span>
        @endif
        @if($ad->activeSlot->duration > 1)
        <span class="slot-pill">{{ $ad->activeSlot->duration }} Days</span>
        @endif
    </div>
    @endif
    <div class="product-card trackClick
        {{ strtolower($ad->keyword) == 'vvip'
        ? 'vvip-border'
        : (strtolower($ad->keyword) == 'premium'
            ? 'premium-border'
            : '') }}"
        data-id="{{ $ad->id }}"
        data-type="connect"
         onclick="window.location.href='{{ url('/ad-details/'.$ad->pck) }}'">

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

 <input type="hidden" id="pck" value="{{$ad->pck}}">
        <input type="hidden" id="adId" value="{{$ad->id}}">

    </div>
        </div>



    </div>

</div>
<div class="row">
    <div class="col-3">
        <div class="card_sus text-center {{ $ad->status === 'suspended' ? 'ab-activate' : 'ab-suspend' }}" id="suspendBtn" data-pck="{{$ad->pck}}" data-suspended="{{ $ad->status === 'suspended' ? '1' : '0' }}">
            <span>
                <i class="bi {{ $ad->status === 'suspended' ? 'bi-play-btn-fill' : 'bi-pause-btn-fill' }}"></i><br>
                <label>{{ $ad->status === 'suspended' ? 'Activate' : 'Suspend' }}</label>
            </span>
        </div>
    </div>
    <div class="col-3">
        <a href="/dashboard/edit-ad/{{$ad->pck}}"><div class="card_sus text-center">
            <span>
                <i class="bi bi-pencil-fill"></i><br>
                <label>Edit</label>
            </span>
        </div>
    </a>
    </div>
    <div class="col-3">
        <div class="card_sus text-center delete_ad">
            <span>
              <i class="bi bi-archive-fill"></i><br>
                <label>Delete</label>
            </span>
        </div>
    </div>
    <div class="col-3">
        <a href="/promote/{{$ad->pck}}"><div class="card_sus text-center">
           <span>
             <i class="bi bi-award-fill"></i><br>
                <label>{{ $ad->activeSlot ? 'Re-promote' : 'Promote' }}</label>
            </span>
        </div>
    </a>
    </div>
</div>
@endforeach
@else

    <div class="text-center py-4">
        <h5>No Active Ads</h5>
        <p class="text-muted">You don't have any active ads right now.</p>
    </div>
@endif
</div>
    </div>

</div>

        </div>
<!-- ReScheduledaa -->
        <!-- QUICK INFO -->
        <div class="col-lg-4 mt-4 mt-lg-0">

            <div class="dashboard-card">

                <h5 class="mb-4">
                    Account Status
                </h5>

                <div class="mb-3">
                    <strong>Profile Status:</strong>
                    Verified
                </div>

                <button class="btn btn-pink w-100 mt-3">
                    Verified
                </button>

            </div>

        </div>

    </div>

</div>
<style>

/*
========================================
MODAL
========================================
*/

#profileModal .modal-content{
    background:var(--bg);
    border-radius:24px;
    overflow:hidden;
}

/*
========================================
LINKEDIN COVER
========================================
*/

.profile-cover{
    height:220px;
    background:#ff7aaa;
    position:relative;
}

/*
========================================
PROFILE IMAGE
========================================
*/

.profile-photo-wrapper{
    position:absolute;
    bottom:-55px;
    left:40px;
}

.profile-photo-wrapper img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #fff;
    background:#fff;
    box-shadow:0 10px 30px rgba(0,0,0,.12);
}

.edit-photo-btn{
    position:absolute;
    bottom:5px;
    right:5px;
    width:34px;
    height:34px;
    border-radius:50%;
    background:var(--primary);
    color:#fff;
    border:none;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    box-shadow:0 5px 15px rgba(255,77,141,.3);
}

/*
========================================
HEADER INFO
========================================
*/

.profile-top-info{
    padding-left:190px;
    padding-top:25px;
}

.profile-top-info h2{
    font-size:30px;
    font-weight:700;
    margin-bottom:6px;
    color:var(--text);
}

.profile-top-info p{
    margin:0;
    color:var(--muted);
    font-size:15px;
}

/*
========================================
CARDS
========================================
*/

.profile-card{
    background:var(--card);
    border-radius:18px;
    padding:24px;
    border:1px solid var(--border);
    margin-bottom:20px;
    transition:.3s;
}

.profile-card:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,0,0,.04);
}

.profile-card h5{
    font-weight:700;
    margin-bottom:20px;
    color:var(--text);
}

/*
========================================
INPUTS
========================================
*/

.form-control{
    border-radius:14px;
    border:1px solid #ddd;
    min-height:48px;
    padding-left:16px;
    font-size:14px;
    box-shadow:none !important;
}

.form-control:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px rgba(255,77,141,.12) !important;
}

/*
========================================
LOCATION TAGS
========================================
*/

.location-tag{
    background:rgba(255,77,141,.1);
    color:var(--primary);
    padding:10px 14px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:10px;
}

.location-tag span{
    cursor:pointer;
    font-size:15px;
}

/*
========================================
SOCIAL ICON INPUT
========================================
*/

.social-input{
    position:relative;
}

.social-input i{
    position:absolute;
    left:15px;
    top:15px;
    color:var(--primary);
}

.social-input input{
    padding-left:45px;
}

/*
========================================
BUTTONS
========================================
*/

.btn-pink{
    background:var(--primary);
    color:#fff;
    border:none;
    border-radius:50px;
    padding:12px 28px;
    font-weight:600;
    transition:.3s;
}

.btn-pink:hover{
    background:var(--primary-dark);
    transform:translateY(-1px);
}

.btn-delete{
    background:#fff0f3;
    color:#dc3545;
    border:none;
    border-radius:50px;
    padding:12px 24px;
    font-weight:600;
}

/*
========================================
RESPONSIVE
========================================
*/

@media(max-width:768px){

    .profile-photo-wrapper{
        left:50%;
        transform:translateX(-50%);
    }

    .profile-top-info{
        padding-left:0;
        text-align:center;
        padding-top:80px;
    }

}

</style>

<!-- PROFILE MODAL -->
<div class="modal fade"
     id="profileModal">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content border-0">

            <!-- COVER -->
            <div class="profile-cover z-3">

                <!-- PROFILE IMAGE -->
                <div class="profile-photo-wrapper">

                    <label for="profilePhotoInput"
                           class="position-relative">

                        <img id="profilePreview"
                             src="/img/default.png">

                        <div class="edit-photo-btn" style="cursor:pointer;">

                            <i class="bi bi-camera-fill"></i>

                        </div>

                    </label>

                    <input type="file"
                           id="profilePhotoInput"
                           hidden>

                </div>

            </div>

            <!-- BODY -->
            <div class="modal-body px-4 pb-4">

                <!-- TOP INFO -->
                <div class="profile-top-info mb-4">

                    <h2 id="profileNameText" style="font-family:'Playfair Display', serif;">
                        John Doe
                    </h2>

                   <br>

                </div>

                <form id="profileUpdateForm">

                    @csrf

                    <div class="row">

                        <!-- LEFT -->
                        <div class="col-lg-4">

                            <div class="profile-card">

                                <h5>
                                    Personal Information
                                </h5>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Full Name
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="profileName"
                                           name="name" readonly>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                           class="form-control"
                                           id="profileEmail"
                                           readonly>
                                    <p style="font-size: 10px;color: red;" class="mt-1">To change mail support</p>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Phone
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="profilePhone"
                                           name="phone" readonly>
                                           <p style="font-size: 10px;color: red;" class="mt-1">To change mail support</p>
                                <div class="form-check form-switch mt-2">
        <input class="form-check-input" type="checkbox" role="switch" id="hidePhoneToggle">
        <label class="form-check-label" for="hidePhoneToggle" style="font-size:13px;">
            Hide phone number from public profile
        </label>
    </div>

                                        </div>

                                <div class="mb-0">

                                    <label class="form-label">
                                        WhatsApp
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="profileWhatsapp"
                                           name="whatsapp_number">
                                           <p style="font-size: 10px;color: red;" class="mt-1">To change mail support</p>
                                            <div class="form-check form-switch mt-2">
        <input class="form-check-input" type="checkbox" role="switch" id="hideWhatsappToggle">
        <label class="form-check-label" for="hideWhatsappToggle" style="font-size:13px;">
            Hide WhatsApp number from public profile
        </label>
    </div>
                                        </div>

                            </div>
                            <span class="btn btn-dark rounded-pill px-4"
                                        id="openPasswordModal">

                                    Change Password

                                </span>

                                <!-- <span class="btn btn-dark rounded-pill px-4 mt-2"
                                    id="changePhoneBtn">

                            Change Number

                            </span> -->
                        </div>

                        <!-- RIGHT -->
                        <div class="col-lg-8">

                            <!-- BIO -->
                            <div class="profile-card">

                                <h5>
                                    About
                                </h5>

                                <textarea class="form-control"
                                          rows="5"
                                          id="profileBio"
                                          name="bio"
                                          placeholder="Write something about yourself"></textarea>

                            </div>

                            <!-- LOCATION -->
                            <div class="profile-card">

                                <h5>
                                    Locations
                                </h5>

                                <input type="text"
                                       class="form-control"
                                       id="locationInput"
                                       placeholder="Delhi, Mumbai, Kolkata">

                                <div id="locationTags"
                                     class="d-flex flex-wrap gap-2 mt-3">

                                </div>

                            </div>

                            <!-- ADDRESS -->
                            <div class="profile-card">

                                <h5>
                                    Address
                                </h5>

                                <textarea class="form-control"
                                          rows="3"
                                          id="profileAddress"
                                          name="address"></textarea>

                            </div>

                            <!-- SOCIAL -->
                            <div class="profile-card">

                                <h5>
                                    Social Media
                                </h5>

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <div class="social-input">

                                            <i class="bi bi-instagram"></i>

                                            <input type="text"
                                                   class="form-control"
                                                   id="instagram"
                                                   name="instagram"
                                                   placeholder="Instagram URL">

                                        </div>

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <div class="social-input">

                                            <i class="bi bi-telegram"></i>

                                            <input type="text"
                                                   class="form-control"
                                                   id="telegram"
                                                   name="telegram"
                                                   placeholder="Telegram URL">

                                        </div>

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <div class="social-input">

                                            <i class="bi bi-facebook"></i>

                                            <input type="text"
                                                   class="form-control"
                                                   id="facebook"
                                                   name="facebook"
                                                   placeholder="Facebook URL">

                                        </div>

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <div class="social-input">

                                            <i class="bi bi-globe"></i>

                                            <input type="text"
                                                   class="form-control"
                                                   id="website"
                                                   name="website"
                                                   placeholder="Website URL">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- ACTION -->
                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <button type="button"
                                class="btn-delete"
                                id="deleteProfileBtn">

                            Delete Profile

                        </button>

                        <div class="d-flex gap-2">

                            <button type="button"
                                    class="btn btn-light rounded-pill px-4"
                                    data-bs-dismiss="modal">

                                Close

                            </button>

                            <button type="submit"
                                    class="btn-pink">

                                Save Profile

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
<!-- ===================================== -->
<!-- WALLET MODAL -->
<!-- ===================================== -->
<div class="modal fade" id="walletModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-5">

            <div class="modal-body p-4">

                <!-- TITLE -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h3 class="mb-0" style="font-family:'Playfair Display', serif;">
                            Add Wallet Credits
                        </h3>

                        <small class="text-muted">
                            Become premium instantly
                        </small>

                    </div>

                    <button class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <!-- CURRENT BALANCE -->
                <div class="bg-light rounded-4 p-4 text-center mb-4">

                    <small class="text-muted">
                        Current Wallet Credit
                    </small>

                    <h1 class="fw-bold text-danger mt-2">
                        {{ Auth::user()->wallet->credits ?? 0 }}
                    </h1>

                </div>

                <!-- CREDIT PLANS -->
                <div class="row g-3">

                    @foreach($plans as $items)
                    <div class="col-6">

                        <div class="border rounded-4 p-3 text-center wallet-plan" data-id="{{ $items->id }}" data-amount="{{ $items->amount}}">

                            <h5>
                                {{ $items->title}}<br>
                               <span style="font-size: 13px;">₹ {{ $items->amount}}</span>
                            </h5>

                            <small class="text-muted">
                                {{$items->credits}} Credits
                            </small>

                        </div>

                    </div>
                    @endforeach


                </div>

                <!-- PAYMENT -->
             <!--    <div class="mt-4">

                    <label class="form-label fw-semibold">
                        Payment Method
                    </label>

                    <select class="form-select">

                        <option>
                            UPI
                        </option>

                        <option>
                            Credit Card
                        </option>

                        <option>
                            Debit Card
                        </option>

                        <option>
                            Net Banking
                        </option>

                    </select>

                </div> -->

                <!-- BUTTON -->
                <input type="hidden" id="productid">
                <input type="hidden" id="amount_ttransac">
                <button class="btn btn-pink w-100 mt-4 py-3 paymet_procced">

                    Proceed Payment

                </button>

            </div>

        </div>

    </div>

</div>
<!-- ===================================== -->

<div class="modal fade bg-light" id="changePhoneModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-5">

            <div class="modal-body p-4">

                <!-- TITLE -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h3 class="mb-0" style="font-family:'Playfair Display', serif;">
                            Change Phone Number
                        </h3>

                        <small class="text-muted">
                            Verify new number with OTP
                        </small>

                    </div>

                    <button class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <!-- PHONE -->
                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        New Phone Number
                    </label>

                    <input type="text"
                           class="form-control"
                           id="newPhoneNumber"
                           placeholder="Enter new phone number">

                </div>

                <!-- SEND OTP -->
                <button class="btn btn-pink w-100 mb-4"
                        id="sendOtpBtn">

                    Send OTP

                </button>

                <!-- OTP BOX -->
                <div id="otpSection" style="display:none;">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Enter OTP
                        </label>

                        <input type="text"
                               class="form-control"
                               id="otpInput"
                               placeholder="Enter OTP">

                    </div>

                    <button class="btn btn-success w-100"
                            id="verifyOtpBtn">

                        Verify OTP

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>



<!-- PASSWORD CHANGE MODAL -->
<div class="modal fade bg-light"
     id="changePasswordModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-5 overflow-hidden">

            <!-- HEADER -->
            <div style="
                background:#ff4d8d;
                padding:30px;
                color:#fff;
            ">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="mb-1 fw-bold" style="font-family:'Playfair Display', serif;">
                            Change Password
                        </h3>

                        <small class="opacity-75">
                            Keep your account secure
                        </small>

                    </div>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>

                </div>

            </div>

            <!-- BODY -->
            <div class="modal-body p-4">

                <form id="changePasswordForm">

                    @csrf

                    <!-- OLD PASSWORD -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Current Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                   class="form-control"
                                   id="oldPassword"
                                   name="old_password"
                                   placeholder="Enter current password">

                        </div>

                    </div>

                    <!-- NEW PASSWORD -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            New Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-shield-lock"></i>
                            </span>

                            <input type="password"
                                   class="form-control"
                                   id="newPassword"
                                   name="new_password"
                                   placeholder="Enter new password">

                        </div>

                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Confirm Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-check2-circle"></i>
                            </span>

                            <input type="password"
                                   class="form-control"
                                   id="confirmPassword"
                                   name="new_password_confirmation"
                                   placeholder="Confirm new password">

                        </div>

                    </div>

                    <!-- ACTION -->
                    <button type="submit"
                            class="btn btn-pink w-100 rounded-pill py-3 fw-semibold">

                        Update Password

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


<style>
.contact-icon{

    width:60px;
    height:60px;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:24px;

}

#adModalTitle{

    line-height:1.5;

}
/* FULL SCREEN MODAL */
#adDetailsModal .modal-dialog{

    max-width:100%;
    width:100%;
    height:100vh;

    margin:0;

}

/* FULL HEIGHT CONTENT */
#adDetailsModal .modal-content{

    height:100vh;
    border-radius:0 !important;

}

/* BODY SCROLL */
#adDetailsModal .modal-body{

    overflow-y:auto;

}

/* BIG IMAGE */
#adModalImage{

    width:100%;
    height:65vh !important;
    object-fit:cover;

}

/* MOBILE */
@media(max-width:768px){

    #adModalImage{

        height:40vh !important;

    }

    #adDetailsModal .modal-body{

        padding:20px !important;

    }

}
.stats-box{

    background:#fff5f9;

    border-radius:25px;

    padding:25px;

    text-align:center;

}

.stats-box h3{

    color:var(--maincolor);
    font-weight:700;

}
.preview-box{
    width:120px;
    height:120px;
    border-radius:20px;
    overflow:hidden;
    border:2px solid #eee;
}

.preview-img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.wallet-plan{
    cursor:pointer;
    transition:0.3s;
}

.wallet-plan:hover{
    transform:translateY(-5px);
    border-color:var(--maincolor) !important;
}

.wallet-plan.active{
    border:2px solid var(--maincolor) !important;
    background:#fff0f7;
}

.ad-slide-card{
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    cursor:pointer;
    transition:0.3s;
}

.ad-slide-card:hover{
    transform:translateY(-5px);
}

.ad-slide-card img{
    height:260px;
    width:100%;
    object-fit:cover;
}

/* STATS */
.stats-box{
    background:#fff5f9;
    padding:20px;
    border-radius:20px;
    text-align:center;
}

.stats-box h2{
    color:var(--maincolor);
    font-weight:700;
}
.gallery-thumb{

    width:200px;

    object-fit:cover;

    border-radius:15px;

    cursor:pointer;

    border:2px solid #eee;

    transition:0.3s;

}

.gallery-thumb:hover{

    transform:scale(1.05);

}
/* UPGRADE */
.upgrade-plan{
    border:2px solid #eee;
    border-radius:20px;
    padding:18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
    cursor:pointer;
    transition:0.3s;
}

.upgrade-plan:hover{
    border-color:var(--maincolor);
}

.upgrade-plan.active{
    border-color:var(--maincolor);
    background:#fff0f7;
}

/* SWIPER */
.swiper{
    padding-bottom:50px;
}

.swiper-button-next,
.swiper-button-prev{
    color:var(--maincolor);
}

.swiper-pagination-bullet-active{
    background:var(--maincolor) !important;
}
@media screen and (max-width: 720px)
{
    .gallery-thumb{
        width: 100px;
    }#adModalTitle{
        font-size: 16px !important;
    }
}
</style>

<!-- ===================================== -->
<!-- JQUERY -->
<!-- ===================================== -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
const slotMultipliers = {

    3: 1,
    6: 2,
    12: 4,
    24: 8

};
$(document).on('click', '.openProfileModal', function(){

    $.ajax({

        url:'/profile-data',

        type:'GET',

        success:function(res){

            if(res.status){

                let user = res.data;

                /*
                ===========================
                BASIC INFO
                ===========================
                */

                $("#profileName").val(
                    user.name ?? ''
                );

                $('#profileNameText').html(user.name ?? '')
                $("#profileEmail").val(
                    user.email ?? ''
                );

                $("#profilePhone").val(
                    user.phone ?? ''
                );

                $("#profileWhatsapp").val(
                    user.whatsapp_number ?? ''
                );
                $("#hidePhoneToggle").prop('checked', user.hide_phone == 1);
$("#hideWhatsappToggle").prop('checked', user.hide_whatsapp == 1);
                if(user.whatsapp_number && user.whatsapp_number.trim() !== ''){
                    $('#profileWhatsapp').prop('readonly', true);
                }else{
                    $('#profileWhatsapp').prop('readonly', false);
                }

                $("#profileBio").val(
                    user.bio ?? ''
                );

                $("#profileAddress").val(
                    user.address ?? ''
                );

                /*
                ===========================
                SOCIAL LINKS
                ===========================
                */

                $("#instagram").val(
                    user.instagram ?? ''
                );

                $("#telegram").val(
                    user.telegram ?? ''
                );

                $("#facebook").val(
                    user.facebook ?? ''
                );

                $("#website").val(
                    user.website ?? ''
                );

                /*
                ===========================
                PROFILE IMAGE
                ===========================
                */

                if(user.profile_photo){

                    $("#profilePreview").attr(
                        'src',
                        '/uploads/profile/' +
                        user.profile_photo
                    );

                }else{

                    $("#profilePreview").attr(
                        'src',
                        '/img/default.png'
                    );

                }

                /*
                ===========================
                LOCATION TAGS
                ===========================
                */

                $("#locationTags").html('');

                if(
                    user.locations &&
                    Array.isArray(user.locations)
                ){

                    user.locations.forEach(function(loc){

                        $("#locationTags").append(`

<div class="location-tag">

    ${loc}

    <span class="remove-location"
          data-location="${loc}">
        ×
    </span>

</div>

`);

                    });

                }

                /*
                ===========================
                MODAL SHOW
                ===========================
                */

                $("#profileModal").modal('show');

            }

        }

    });

});

function getInitials(name){
    return name
        .split(' ')
        .map(n => n[0])
        .join('')
        .toUpperCase()
        .substring(0,2);
}
/*
=========================================
OPEN MODAL
=========================================
*/
/*
========================================
OPEN RESCHEDULE MODAL
========================================
*/

$(document).on(
    'click',
    '.ReScheduledaa',
    function(e){

        e.preventDefault();

        $("#ReScheduled").modal('show');

        let today = new Date()
            .toISOString()
            .split('T')[0];

        $("#SlotDate").val(today);

        loadSlots();

});

/*
========================================
KEYWORD SELECT
========================================
*/

$(document).on(
    'click',
    '.resKeywordCard',
    function(){

        $(".resKeywordCard").removeClass(
            'active'
        );

        $(this).addClass(
            'active'
        );

        let keywordId =
            $(this).data('id');

        let keyword =
            $(this).data('keyword');

        let price =
            $(this).data('price');

        $("#reschedulePrice").text(
            price
        );

        /*
        ====================================
        SLOT SHOW FOR TOP/COMBO
        ====================================
        */

        if(
            keyword.toLowerCase() == 'top' ||
            keyword.toLowerCase() == 'combo' ||
            keyword.toLowerCase() == 'premium'
        ){

            $("#slotSection").slideDown();

            loadSlots();

        }else{

            $("#slotSection").slideUp();

        }

});

/*
========================================
LOAD SLOTS
========================================
*/
$("#slotDate").on(
    'change',
    function(){

        loadSlots();

});

/*
========================================
DATE CHANGE
========================================
*/

$(document).on(
    'change',
    '#slotDate',
    function(){

        loadSlots();

});
$(document).on(
    'click',
    '.keyword-card',
    function(){

        $('.keyword-card')
            .removeClass('active');

        $(this).addClass('active');

        let id =
            $(this).data('id');

        let price =
            $(this).data('price');

        $('#idof2').val(id)
        $("#totalCredits").html(price);

        $("#slotSection").show();

});
/*
========================================
SELECT SLOT
========================================
*/

$(document).on(
    'click',
    '.slot-card',
    function(){

        /*
        ============================
        FULL / EXPIRED
        ============================
        */

        if($(this).hasClass('slot-full')){

            return;

        }

        /*
        ============================
        ACTIVE
        ============================
        */

        $('.slot-card').removeClass('active');

        $(this).addClass('active');

        let time = $(this).data('time');

        let date = $(this).data('date');

        $("#selectedRescheduleSlot").remove();

        $("#selectedRescheduleDate").remove();

        $("body").append(`

            <input type="hidden"
                   id="selectedRescheduleSlot"
                   value="${time}">

        `);

        $("body").append(`

            <input type="hidden"
                   id="selectedRescheduleDate"
                   value="${date}">

        `);

});

/*
========================================
SAVE RESCHEDULE
========================================
*/

$(document).on(
    'click',
    '#saveRescheduleBtn',
    function(){

        let pck =
            $("#pck").val();

        let keywordId =
            $(".resKeywordCard.active")
            .data('id');

        let slotTime =
            $(".slot-card.active")
            .data('time');

        let slotDate =
            $("#slotDate").val();
	let getTotao=$('#totalCreditsInput').val();
        $.ajax({

            url:'/save-reschedule',

            type:'POST',

            data:{

                _token:$('meta[name="csrf-token"]').attr('content'),

                pck:pck,

                subscription_id:keywordId,

                slot_time:slotTime,

                slot_date:slotDate,

		credits:getTotao
            },

            success:function(res){

                if(res.status){

                    toastr.success(
                        res.message
                    );

                    $("#ReScheduled").modal(
                        'hide'
                    );

                }else{

                    toastr.error(
                        res.message
                    );

                }

            }

        });

});
$(document).on(
    'click',
    '#confirmReschedule',
    function(){

        let keywordId =
            $("#idof2").val();

        let slotTime =
            $("#selectedSlot").val();

        let slotDate =
            $("#selectedSlotDate").val();

        let pck =
            $("#pck").val();

        if(!keywordId){
            Swal.fire({

            icon:'error',

            title:'error',

            text:'Select keyword plan',

            confirmButtonColor:'var(--maincolor)'

        });

            return;
        }

        if(!slotTime){

            Swal.fire({

            icon:'error',

            title:'error',

            text:'Select Slot',

            confirmButtonColor:'var(--maincolor)'

        });

            return;
        }
	let getTotao=$('#totalCreditsInput').val();
        $.ajax({

            url:'/reschedule-ad',

            type:'POST',

            data:{

                _token:
                    $('meta[name="csrf-token"]')
                    .attr('content'),

                pck:pck,

                keyword_id:keywordId,

                slot_time:slotTime,

                slot_date:slotDate,

		credits:getTotao

            },

            beforeSend:function(){

                $("#confirmReschedule")
                    .html('Processing...');

            },

            success:function(res){

                $("#confirmReschedule")
                    .html(
                        'Confirm Reschedule'
                    );

                if(res.status){

                    $("#ReScheduled")
                        .modal('hide');

                    Swal.fire({

            icon:'success',

            title:'success...',

            text:'Ad Scheduled Successfully',

            confirmButtonColor:'var(--maincolor)'

        });

                    location.reload();

                }else{
                     Swal.fire({

            icon:'error',

            title:'error',

            text:res.message,

            confirmButtonColor:'var(--maincolor)'

        });



                }

            }

        });

});

$("#profilePhotoInput").on(
    'change',
    function(e){

        let file =
            e.target.files[0];

        if(file){

            let reader =
                new FileReader();

            reader.onload = function(ev){

                $("#profilePreview")
                    .attr(
                        'src',
                        ev.target.result
                    );

            }

            reader.readAsDataURL(file);

        }

});

let locations = [];

$(document).on(
    'keypress',
    '#locationInput',
    function(e){

        if(e.which == 44 || e.key === ','){

            e.preventDefault();

            let value = $(this).val().trim();

            if(value != ''){

                $("#locationTags").append(`

<div class="location-tag">

    ${value}

    <span class="remove-location"
          data-location="${value}">
        ×
    </span>

    <input type="hidden"
           name="locations[]"
           value="${value}">

</div>

`);

                $(this).val('');

            }

        }

});

function renderLocations(){

    let html = '';

    locations.forEach(function(loc,index){

        html += `

            <span class="badge bg-pink p-2">

                ${loc}

                <span
                    class="ms-2 cursor-pointer removeLocation"
                    data-index="${index}">

                    ×

                </span>

            </span>

        `;

    });

    $("#locationTags").html(html);

}
$(document).on(
    'click',
    '.remove-location',
    function(){

        $(this)
            .closest('.location-tag')
            .remove();

});
$(document).on(
    'click',
    '.removeLocation',
    function(){

        let index =
            $(this).data('index');

        locations.splice(index,1);

        renderLocations();

});

$("#profileUpdateForm").submit(function(e){

    e.preventDefault();

    let formData =
        new FormData(this);



    /*
    ===========================
    PROFILE PHOTO
    ===========================
    */

    let photo =
        $("#profilePhotoInput")[0].files[0];

    if(photo){

        formData.append(
            'profile_photo',
            photo
        );

    }
    formData.append('hide_phone', $("#hidePhoneToggle").is(':checked') ? 1 : 0);
formData.append('hide_whatsapp', $("#hideWhatsappToggle").is(':checked') ? 1 : 0);

    $.ajax({

        url:'/update-profile',

        type:'POST',

        data:formData,

        processData:false,

        contentType:false,

        success:function(res){

            if(res.status){

                Swal.fire({

                    icon:'success',

                    title:res.message

                });

                $("#profileModal")
                    .modal('hide');

            }

        }

    });

});
/*
=====================================
OPEN MODAL
=====================================
*/

$(document).on(
    'click',
    '#openPasswordModal',
    function(){

        $("#changePasswordModal")
            .modal('show');

});

/*
=====================================
CHANGE PASSWORD
=====================================
*/

$("#changePasswordForm").submit(function(e){

    e.preventDefault();

    $.ajax({

        url:'/change-password',

        type:'POST',

        data:$(this).serialize(),

        success:function(res){

            if(res.status){

                Swal.fire({

                    icon:'success',

                    title:res.message

                });

                $("#changePasswordModal")
                    .modal('hide');

                $("#changePasswordForm")[0]
                    .reset();

            }else{

                Swal.fire({

                    icon:'error',

                    title:res.message

                });

            }

        },

        error:function(xhr){

            Swal.fire({

                icon:'error',

                title:
                    xhr.responseJSON.message

            });

        }

    });

});
    let descriptionEditor;

ClassicEditor
.create(document.querySelector('#adDescription'))
.then(editor => {

    descriptionEditor = editor;

})
.catch(error => {
    console.error(error);
});

let editDescriptionEditor;

ClassicEditor
.create(document.querySelector('#edit_adDescription'))
.then(editor => {

    editDescriptionEditor = editor;

})
.catch(error => {
    console.error(error);
});

$("#adTitle").on("input", function(){

    $("#titleCount").text($(this).val().length);

});
let metaKeywords = [];

$("#metaKeywordInput").on(
'keyup',
function(e){

    let value = $(this).val();

    if(value.includes(',')){

        let keyword = value
            .replace(',','')
            .trim();

        if(keyword != ''){

            metaKeywords.push(keyword);

            renderMetaKeywords();

        }

        $(this).val('');

    }

});

function renderMetaKeywords(){

    let html = '';

    metaKeywords.forEach(function(item,index){

        html += `

        <div class="badge bg-dark p-2">

            ${item}

            <span class="ms-2 removeMetaKeyword"
                  data-index="${index}"
                  style="cursor:pointer;">

                ×

            </span>

        </div>

        `;

    });

    $("#metaKeywordWrapper").html(html);

}


// =====================================
// IMAGE LIMIT
// =====================================

let selectedImages = [];

// ADD IMAGE BUTTON
$("#addImageBtn").click(function(){

    // MAX 5 IMAGES
    if(selectedImages.length >= 5){

        Swal.fire({

            icon:'warning',

            title:'Maximum Limit Reached',

            text:'You can upload only 5 images',

            confirmButtonColor:'var(--maincolor)'

        });

        return;
    }

    $("#hiddenImageInput").click();

});

// IMAGE SELECT
$("#hiddenImageInput").change(function(e){

    let files = Array.from(e.target.files);

    // TOTAL CHECK
    if(selectedImages.length + files.length > 5){

        Swal.fire({

            icon:'warning',

            title:'Only 5 Images Allowed',

            text:'Please remove some images first',

            confirmButtonColor:'var(--maincolor)'

        });

        return;
    }

    files.forEach(function(file){

        // SAVE FILE
        selectedImages.push(file);

        let reader = URL.createObjectURL(file);

        let html = `

        <div class="image-preview-card">

            <img src="${reader}">

            <div class="image-preview-overlay">

                <button type="button"
                        class="remove-image-btn">

                    <i class="fa-solid fa-trash"></i>

                </button>

            </div>

        </div>

        `;

        $("#imageUploadWrapper").append(html);

    });

    // RESET INPUT
    $("#hiddenImageInput").val('');

});

// REMOVE IMAGE
$(document).on(
    'click',
    '.remove-image-btn',
    function(){

    let index = $(this)
        .closest('.image-preview-card')
        .index();

    // REMOVE FROM ARRAY
    selectedImages.splice(index, 1);

    // REMOVE UI
    $(this)
        .closest('.image-preview-card')
        .remove();

});
// ----------------------------------------------------------------

$(document).on(
'click',
'.removeMetaKeyword',
function(){

    let index = $(this).data('index');

    metaKeywords.splice(index,1);

    renderMetaKeywords();

});
/* SWIPER */
new Swiper(".adSwiper", {

    slidesPerView:1,
    spaceBetween:20,

    pagination:{
        el:".swiper-pagination",
        clickable:true,
    },

    navigation:{
        nextEl:".swiper-button-next",
        prevEl:".swiper-button-prev",
    },

    breakpoints:{

        768:{
            slidesPerView:2,
        },

        1200:{
            slidesPerView:3,
        }

    }

});

/* UPGRADE ACTIVE */
$(".upgrade-plan").click(function(){

    $(".upgrade-plan").removeClass("active");

    $(this).addClass("active");

});
/* IMAGE PREVIEW */
$("#postImage").change(function(e){

    $("#previewContainer").html('');

    let files = e.target.files;

    if(files.length > 0){

        Array.from(files).forEach(function(file){

            let reader = URL.createObjectURL(file);

            let html = `

                <div class="preview-box">

                    <img src="${reader}"
                         class="preview-img">

                </div>

            `;

            $("#previewContainer").append(html);

        });

    }

});

/* WALLET PLAN ACTIVE */
$(".wallet-plan").click(function(){

    $(".wallet-plan").removeClass("active");

    $(this).addClass("active");
    var data_id=$(this).data('id');
    var amount=$(this).data('amount');
    $('#productid').val(data_id);
    $('#amount_ttransac').val(amount);
});


$('.paymet_procced').on('click', function(){

    var amount_ttransac = $('#amount_ttransac').val();
    var productId = $('#productid').val();

    if(amount_ttransac == '' || amount_ttransac <= 0){
        Swal.fire({
            icon:'warning',
            title:'Enter Amount First'
        });
        return;
    }

    // OPEN PAYMENT PAGE — plan id bhi bhej rahe hain taaki credits calculate ho sake
    window.location.href =
        '/make-payment/' + amount_ttransac +
        (productId ? '/' + productId : '');

});




/* OPEN MODAL DYNAMIC DATA */

// CHANGE MAIN IMAGE
function changeMainImage(img){

    $("#adModalImage").attr("src", img);

}
//

// =====================================
// COUNTRY CHANGE
// =====================================

$("#countrySelect").change(function(){

    let countryId = $(this).val();

    $("#stateSelect").html(`
        <option value="">
            Loading...
        </option>
    `);

    $("#citySelect").html(`
        <option value="">
            Choose City
        </option>
    `);

    $.ajax({

        url:'/get-states/' + countryId,

        type:'GET',

        success:function(res){

            let html = `
                <option value="">
                    Choose State
                </option>
            `;

            res.data.forEach(function(state){

                html += `
                    <option value="${state.id}">
                        ${state.name}
                    </option>
                `;

            });

            $("#stateSelect").html(html);

        }

    });

});

// =====================================
// STATE CHANGE
// =====================================

$("#stateSelect").change(function(){

    let stateId = $(this).val();

    $("#citySelect").html(`
        <option value="">
            Loading...
        </option>
    `);

    $.ajax({

        url:'/get-cities/' + stateId,

        type:'GET',

        success:function(res){

            let html = `
                <option value="">
                    Choose City
                </option>
            `;

            res.data.forEach(function(city){

                html += `
                    <option value="${city.name}">
                        ${city.name}
                    </option>
                `;

            });

            $("#citySelect").html(html);

        }

    });

});

// ADD LOCATION
$(".add-location-btn").click(function(){

    let state = $("#stateSelect").val();
    let city = $("#citySelect").val();

    if(state == '' || city == ''){
        Swal.fire({

    icon:'error',

    title:'Oops...',

    text:'Please select state and city',

    confirmButtonColor:'var(--maincolor)'

});
        return;
    }

let stateName =
    $("#stateSelect option:selected").text();

let location =
    city + ", " + stateName;

    let exists = false;

    $(".location-tag").each(function(){

        if($(this).data("location") == location){
            exists = true;
        }

    });

    if(exists){

        Swal.fire({

    icon:'error',

    title:'Oops...',

    text:'Location already added',

    confirmButtonColor:'var(--maincolor)'

});
        return;
    }

    let tag = `
        <div class="location-tag"
             data-location="${location}">

            <span>${location}</span>

            <i class="fa-solid fa-xmark remove-location"></i>

            <input type="hidden"
                   name="locations[]"
                   value="${location}">

        </div>
    `;

    $("#selectedLocations").append(tag);

    updateLocationCount();


});

// REMOVE LOCATION
$(document).on("click",".remove-location",function(){

    $(this).closest(".location-tag").remove();

    updateLocationCount();


});

// UPDATE COUNT
function updateLocationCount(){

    let count = $(".location-tag").length;

    $(".location-count").text(count + " Added");

}

// ===============================
// KEYWORD PRICE
// ===============================

const keywordPrices = {};

$('#keywordSelect option').each(function(){

    let keyword = $(this).val();

    let price = $(this).data('price');

    if(keyword){

        keywordPrices[keyword] = parseInt(price);

    }

});
$(document).on(
    "change",
    "#keywordSelect, #slotType",
    function(){
	loadSlots();
        calculateTotal();

    }
);

// ===============================
// SERVICE PRICE
// ===============================

const servicePrices = {
    "Oral":0,
    "Anal":0,
    "BDSM":0,
    "Girlfriend Experience":0,
    "Erotic Massage":0,
    "Tantric Massage":0,
    "Fetish":0,
    "French Kiss":0,
    "Role Play":0,
    "Threesome":0
};

// ===============================
// PLACE PRICE
// ===============================

const placePrices = {
    "At Home":0,
    "Events and Parties":0,
    "Hotel / Motel":0,
    "Clubs":0,
    "Outcall":0
};

// ===============================
// CALCULATE TOTAL
// ===============================

function calculateTotal(){

    let keyword = $("#keywordSelect").val();

    let slotType = parseInt(
        $("#slotType").val() || 3
    );

    let basePrice =
        keywordPrices[keyword] || 0;

    let total =
        basePrice *
        (slotMultipliers[slotType] || 1);

    $("#estimatedTotal").text(
        total + " Credits"
    );

    $("#totalCreditsInput").val(total);

}
$(document).on(
    "change",
    "#keywordSelect, .service-check, .place-check",
    function(){
        calculateTotal();
    }
);
// ===============================
// SUBMIT POST AJAX
// ===============================

$("#publishAdBtn").click(function(){

    let formData = new FormData();

    // IMAGE
   selectedImages.forEach(function(file){

    formData.append(
        "images[]",
        file
    );

});
   metaKeywords.forEach(function(item){

    formData.append(
        'meta_keywords[]',
        item
    );

});
    // TITLE
    formData.append(
        "title",
        $("#adTitle").val()
    );

    formData.append(
    "category_id",
    $("#category_id").val()
    );
    formData.append(
    "subcategory_id",
    $("#subcategory_id").val()
);
    // DESCRIPTION
    formData.append(
        "description",
        descriptionEditor.getData()
    );
    formData.append(
    "slot_time",
    $("#selectedSlot").val()
);
    // KEYWORD
    formData.append(
        "keyword",
        $("#keywordSelect").val()
    );
formData.append(
    "slot_date",
    $("#selectedSlotDate").val()
);
    // TOTAL CREDITS
    formData.append(
        "credits",
        $("#totalCreditsInput").val()
    );

    formData.append(
        "subscription_id",
        $("#idof").val()
    );


    // ==========================================
// SOCIAL LINKS
// ==========================================
            formData.append(
            "ad_type",
            $("input[name='ad_type']:checked").val()
        );
        $(".social-card").each(function(index){

            let platform = $(this)
                .find(".social-platform")
                .val();

            let link = $(this)
                .find(".social-link")
                .val();

            formData.append(
                `social_links[${index}][platform]`,
                platform
            );

            formData.append(
                `social_links[${index}][link]`,
                link
            );

        });

    // SERVICES
    let services = [];

    $(".service-check:checked").each(function(){

    formData.append(
        "services[]",
        $(this).val()
    );

});

    // ATTENTION
    let attention = [];

    $(".attention-check:checked").each(function(){

    formData.append(
        "attention_to[]",
        $(this).val()
    );

});

    // PLACE
    $(".place-check:checked").each(function(){

    formData.append(
        "places[]",
        $(this).val()
    );

});


    // LOCATIONS
    let locations = [];

    $(".location-tag").each(function(){

    formData.append(
        "locations[]",
        $(this).data("location")
    );

});



    formData.append(
        "_token",
        $('meta[name="csrf-token"]').attr("content")
    );

        formData.append(
        'phone_number',
        $("#phone_number").val()
    );

        formData.append(
            'whatsapp_number',
            $("#whatsapp_number").val()
        );
    // AJAX
    $.ajax({

        url:"/submit-ad",

        type:"POST",

        data:formData,

        processData:false,

        contentType:false,

        beforeSend:function(){

            $("#publishAdBtn")
            .html("Publishing...")
            .prop("disabled", true);

        },

        success:function(res){

    location.reload();

            // SUCCESS ALERT
            if(res.status){

        Swal.fire({

            icon:'success',

            title:'Success',

            text:res.message,

            confirmButtonColor:'var(--maincolor)'

        });

        $("#publishAdBtn")
        .html("Publish Ad")
        .prop("disabled", false);

        fetchAds();

        $("#addPostModal").modal("hide");

    }else{

        Swal.fire({

            icon:'error',

            title:'Oops...',

            text:res.message,

            confirmButtonColor:'var(--maincolor)'

        });

        $("#publishAdBtn")
        .html("Publish Ad")
        .prop("disabled", false);

    }

        },

        error:function(xhr){

    console.log(xhr);

    let errorMessage = 'Something went wrong';

    // VALIDATION ERRORS
    if(xhr.responseJSON){

        // SINGLE MESSAGE
        if(xhr.responseJSON.message){

            errorMessage = xhr.responseJSON.message;

        }

        // ALL FIELD ERRORS
        if(xhr.responseJSON.errors){

            errorMessage = Object.values(
                xhr.responseJSON.errors
            )
            .map(err => err[0])
            .join('\n');

        }

    }

    Swal.fire({

        icon:'error',

        title:'Oops...',

        text:errorMessage,

        confirmButtonColor:'var(--maincolor)'

    });

    $("#publishAdBtn")
    .html("Publish Ad")
    .prop("disabled", false);

}

    });

});
function fetchAds(){

    $.ajax({

        url:'/my-ads',
        type:'GET',

        success:function(res){

            if(res.status){

                let html = '';

                res.data.forEach(function(ad){
                    let badgeClass = '';

                if (ad.status === 'Active') {
                    badgeClass = 'bg-success';
                }
                else if (ad.status === 'Blocked') {
                    badgeClass = 'bg-danger';
                }
                else if (ad.status === 'Pending') {
                    badgeClass = 'bg-warning text-dark';
                }
                else {
                    badgeClass = 'bg-secondary';
                }
                    // FIRST IMAGE
                    let firstImage =
                    ad.images && ad.images.length > 0
                    ? '/uploads/ads/' + ad.images[0]
                    : 'https://placehold.co/600x400';

                    html += `

                    <div class="swiper-slide">

                        <div class="ad-slide-card openAdModal"

                            data-id="${ad.id}"
                            data-pck="${ad.pck}"

                            data-bs-toggle="modal"

                            data-bs-target="#adDetailsModal">

                            <img src="${firstImage}"
                                 class="img-fluid rounded-top-4 ad-image">

                            <div class="p-3">

                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

                                    <p class="mb-0 ad-card-title" style="font-size:13px;">
                                        ${ad.title}
                                    </p>

                                    <span class="badge bg-success rounded-pill ${badgeClass}">
                                        ${ad.status}
                                    </span>

                                </div>

                                <small class=" d-block" style="color:var(--maincolor);">
                                    ${ad.keyword ?? 'No Keyword'}
                                </small>

                            </div>

                        </div>

                    </div>
                    `;
                });

                $(".adSwiper .swiper-wrapper").html(html);

                swiper.update();

            }

        }

    });

}

fetchAds();
function parseJsonData(data){

    if(!data) return [];

    try{

        // FIRST PARSE
        let parsed = typeof data === "string"
            ? JSON.parse(data)
            : data;

        // DOUBLE ENCODED JSON FIX
        if(typeof parsed === "string"){

            parsed = JSON.parse(parsed);

        }

        return Array.isArray(parsed)
            ? parsed
            : [];

    }catch(e){

        return [];

    }

}

$(document).on('click', '.openAdModal', function(){

    let data_id = $(this).data("id");
    $('#adId').val(data_id)
    let data_pck = $(this).data("pck");
    $('#pck').val(data_pck)


    $.ajax({

        url:'/singleAds',

        type:'GET',

        data:{
            single_ads:data_id
        },

        success:function(res){

            if(res.status){

                let ad = res.data;

                // =========================
                // ALL JSON DATA
                // =========================

                let images = parseJsonData(
                    ad.images
                );

                let meta_keywords = parseJsonData(
                    ad.meta_keywords
                );

                let attention = parseJsonData(
                    ad.attention_to
                );

                let places = parseJsonData(
                    ad.places
                );

                let locations = parseJsonData(
                    ad.locations
                );

                // =========================
                // FIRST IMAGE
                // =========================

                let firstImage = images.length > 0
                    ? '/uploads/ads/' + images[0]
                    : 'https://placehold.co/600x400';

                // =========================
                // MAIN DETAILS
                // =========================

                $("#adModalTitle").text(
                    ad.title ?? ''
                );

                $("#adModalImage").attr(
                    "src",
                    firstImage
                );

                $("#adModalCategory").text(
                    ad.keyword ?? 'No Keyword'
                );

                $("#adModalDays").text(
                    ad.status ?? ''
                );

                $("#ViewadDescription").html(
                    ad.description ?? ''
                );

                $("#adWhatsappNumber").text(
                    ad.whatsapp_number ?? '-'
                );

                $("#adPhoneNumber").text(
                    ad.phone_number ?? '-'
                );
                // =========================
// ANALYTICS
// =========================

                $("#adInteractions").text(
                    res.analytics.interactions ?? 0
                );

                $("#adConnections").text(
                    res.analytics.connections ?? 0
                );

                $("#adWhatsapp").text(
                    res.analytics.whatsapp ?? 0
                );

                $("#adCalls").text(
                    res.analytics.calls ?? 0
                );
                // =========================
                // SERVICES
                // =========================

                let servicesHtml = '';

                meta_keywords.forEach(function(item){

                    servicesHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#servicesContainer").html(
                    servicesHtml
                );


                // =========================
// SLOT STATUS
// =========================

let scheduledHtml = '';

if(res.slot){

    let now = new Date();

    let endTime = new Date(res.slot.end_time);

    let isExpired = now > endTime;

    scheduledHtml = `
        <div class="alert ${isExpired ? 'alert-danger' : 'alert-success'}">

            <strong>Scheduled:</strong>
            ${res.slot.slot_date}

            <br>

            <strong>Time:</strong>
            ${res.slot.slot_time}

            <br>

            <strong>Status:</strong>

            ${
                isExpired
                ? '<span class="text-danger">Expired</span>'
                : '<span class="text-success">Running</span>'
            }

        </div>
    `;

}else{

    scheduledHtml = `
        <div class="alert alert-secondary">
            No Scheduled Slot
        </div>
    `;
}

$(".scheduled").html(scheduledHtml);
                // =========================
                // ATTENTION
                // =========================

                let attentionHtml = '';

                attention.forEach(function(item){

                    attentionHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#attentionContainer").html(
                    attentionHtml
                );

                // =========================
                // PLACES
                // =========================

                let placesHtml = '';

                places.forEach(function(item){

                    placesHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#placesContainer").html(
                    placesHtml
                );

                // =========================
                // LOCATIONS
                // =========================

                let locationsHtml = '';

                locations.forEach(function(item){

                    locationsHtml += `
                        <span class="btn small_bedges m-1">
                            ${item}
                        </span>
                    `;

                });

                $("#locationsContainer").html(
                    locationsHtml
                );

                // =========================
                // IMAGE GALLERY
                // =========================

                let galleryHtml = '';

                images.forEach(function(img){

                    let fullImg =
                        '/uploads/ads/' + img;

                    galleryHtml += `

                        <img src="${fullImg}"
                             class="gallery-thumb"
                             onclick="changeMainImage('${fullImg}')">

                    `;

                });

                $("#galleryContainer").html(
                    galleryHtml
                );

            }

        }

    });

});

function changeMainImage(img){

    $("#adModalImage").attr("src", img);

}

$(document).on('click', '.delete_ad', function(e){

    e.stopPropagation();

    let id = $('#adId').val();

    Swal.fire({

        title: 'Are you sure?',

        text: "This advertisement will be deleted permanently.",

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',

        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Yes, Delete',

        cancelButtonText: 'Cancel'

    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({

                url:'/delete-ad/' + id,

                type:'DELETE',

                data:{
                    _token:$(
                        'meta[name="csrf-token"]'
                    ).attr('content')
                },

                beforeSend:function(){

                    Swal.fire({

                        title:'Deleting...',

                        text:'Please wait',

                        allowOutsideClick:false,

                        didOpen: () => {
                            Swal.showLoading();
                        }

                    });

                },

                success:function(res){

                    if(res.status){

                        Swal.fire({

                            icon:'success',

                            title:'Deleted',

                            text:res.message,

                            timer:2000,

                            showConfirmButton:false

                        });

                        fetchAds();

                    }else{

                        Swal.fire({

                            icon:'error',

                            title:'Failed',

                            text:res.message

                        });

                    }

                },

                error:function(){

                    Swal.fire({

                        icon:'error',

                        title:'Error',

                        text:'Something went wrong'

                    });

                }

            });

        }

    });

});
// ======================================
// EDIT AD CLICK
// ======================================
let editSelectedImages = [];
let removedOldImages = [];
$(document).on('click', '.edits_ad', function () {

    let adId = $('#pck').val();
    window.location.href='/dashboard/edit-ad/'+adId;


});



$(document).on('click', '.removeOldEditImage', function () {

    let box = $(this).closest('.preview-box');

    let imageName = box.data('name');

    // mark for deletion
    removedOldImages.push(imageName);

    // remove from UI
    box.remove();

    // remove from array
    editSelectedImages = editSelectedImages.filter(item => item.name !== imageName);
});
$('#editHiddenImageInput').on('change', function(e){

    let files = Array.from(e.target.files);

    files.forEach(function(file){

        let id = crypto.randomUUID();

        newImages.push(file);

        editSelectedImages.push({
            id: id,
            file: file,
            type: 'new'
        });

        let reader = new FileReader();

        reader.onload = function(event){

            $('#editImageUploadWrapper').append(`
                <div class="preview-box position-relative new-image-box" data-id="${id}">

                    <img src="${event.target.result}" class="preview-img">

                    <div class="preview-remove removeNewEditImage">
                        <i class="fa-solid fa-xmark"></i>
                    </div>

                </div>
            `);

        };

        reader.readAsDataURL(file);

    });

    $(this).val('');
});
$('#editAddImageBtn').click(function(){

    $('#editHiddenImageInput').click();

});
$(document).on('click', '.removeNewEditImage', function () {

    let box = $(this).closest('.preview-box');

    let id = box.data('id');

    newImages = newImages.filter(f => f.id !== id);

    editSelectedImages = editSelectedImages.filter(item => item.id !== id);

    box.remove();
});
// =====================================
// EDIT STATE CHANGE
// =====================================

$('#edit_stateSelect').change(function () {

    let stateId = $(this).val();

    $.get('/get-cities/' + stateId, function (res) {

        let options =
            '<option value="">Choose City</option>';

        res.data.forEach(function (city) {

            options += `
                <option value="${city.name}">
                    ${city.name}
                </option>
            `;
        });

        $('#edit_citySelect').html(options);

    });

});

let editMetaKeywords = [];

$('#editMetaKeywordInput').on('keyup', function(e){

    if(e.key === ','){

        let value = $(this).val()
            .replace(',', '')
            .trim();

        if(value !== ''){

            editMetaKeywords.push(value);

            renderEditMetaKeywords();

        }

        $(this).val('');
    }

});

function renderEditMetaKeywords(){

    let html = '';

    editMetaKeywords.forEach((item,index)=>{

        html += `
        <span class="badge bg-dark p-2">

            ${item}

            <span onclick="removeEditMetaKeyword(${index})"
                  style="cursor:pointer;margin-left:5px;">

                ×

            </span>

        </span>
        `;
    });

    $('#editMetaKeywordWrapper').html(html);

}

function removeEditMetaKeyword(index){

    editMetaKeywords.splice(index,1);

    renderEditMetaKeywords();

}

// =====================================
// ADD EDIT LOCATION
// =====================================

$(document).on(
    "click",
    ".add-edit-location-btn",
    function(){

        let state =
            $("#edit_stateSelect").val();

        let city =
            $("#edit_citySelect").val();

        if(state == '' || city == ''){

            Swal.fire({

        icon:'error',

        title:'Error',

        text:'Please select state and city ',

        confirmButtonColor:'var(--maincolor)'

    });

            return;

        }

        let location =
            city + ", " + state;

        let exists = false;

        $("#editSelectedLocations .location-tag")
        .each(function(){

            if(
                $(this).attr("data-location")
                == location
            ){

                exists = true;

            }

        });

        if(exists){



            Swal.fire({

        icon:'error',

        title:'Error',

        text:'Location already added ',

        confirmButtonColor:'var(--maincolor)'

    });
            return;

        }

        $("#editSelectedLocations").append(`

            <div class="location-tag"
                 data-location="${location}">

                <span>
                    ${location}
                </span>

                <i class="fa-solid fa-xmark remove-edit-location"></i>

            </div>

        `);

        updateEditLocationCount();

    }
);

// =====================================
// REMOVE EDIT LOCATION
// =====================================

$(document).on(
    "click",
    ".remove-edit-location",
    function(){

        $(this)
        .closest(".location-tag")
        .remove();

        updateEditLocationCount();

    }
);

// =====================================
// UPDATE LOCATION COUNT
// =====================================

function updateEditLocationCount(){

    let total =
        $("#editSelectedLocations .location-tag")
        .length;

    $(".edit-location-count").text(
        total + " Added"
    );

}

// ======================================
// EDIT IMAGE PREVIEW
// ======================================

$("#edit_postImage").change(function(e){

    $("#editPreviewContainer").html('');

    let files = e.target.files;

    Array.from(files).forEach(function(file){

        let url = URL.createObjectURL(file);

        $("#editPreviewContainer").append(`

            <div class="preview-box">

                <img src="${url}"
                     class="preview-img">

            </div>

        `);

    });

});

// ======================================
// UPDATE AD AJAX
// ======================================

$("#deleteProfileBtn").click(function(){

    Swal.fire({

        title: "Are you sure?",

        text: "Your account will be deleted permanently.",

        icon: "warning",

        showCancelButton: true,

        confirmButtonColor: "var(--maincolor)",

        cancelButtonColor: "#6c757d",

        confirmButtonText: "Yes, Delete"

    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({

                url:'/delete-profile',

                type:'DELETE',

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success:function(res){

                    if(res.status){

                        Swal.fire({

                            icon:'success',

                            title:'Deleted',

                            text:res.message

                        });

                        setTimeout(function(){

                            window.location.href = "/";

                        },1500);

                    }

                }

            });

        }

    });

});
$("#slotDate").change(function(){

    loadSlots();

});
$(document).on('click', '.keyword-card', function(){

    $('.keyword-card').removeClass('active');

    $(this).addClass('active');

    let keyword = $(this).data('keyword');

    let idof = $(this).data('idof');

    $('#idof').val(idof);

    $('#keywordSelect')
        .val(keyword)
        .trigger('change');

    // SHOW SLOT SECTION
    $("#slotSection").slideDown();

    // LOAD SLOTS
    loadSlots();

});

$(document).ready(function(){

    let today = new Date()
        .toISOString()
        .split('T')[0];

    $("#slotDate").val(today);

    loadSlots();

});


$("#category_id").change(function(){

    let categoryId = $(this).val();

    $("#subcategory_id").html(`
        <option>Loading...</option>
    `);

    $.ajax({

        url:'/get-subcategories/' + categoryId,

        type:'GET',

        success:function(res){

            let html = `
                <option value="">
                    Choose Sub Category
                </option>
            `;

            res.subcategories.forEach(function(item){

                html += `
                    <option value="${item.id}">
                        ${item.name}
                    </option>
                `;

            });

            $("#subcategory_id").html(html);

        }

    });

});

let verifiedPhone = false;

/* OPEN MODAL */


$(document).on('click', '#changePhoneBtn', function(e){

    e.preventDefault();

    $("#changePhoneModal").modal('show');

});

/* SEND OTP */
$(document).on('click', '#sendOtpBtn', function(){

    let phone = $("#newPhoneNumber").val();

    if(phone == ''){

        Swal.fire({
            icon:'error',
            title:'Phone Required'
        });

        return;
    }

    $.ajax({

        url:'/send-phone-otp',

        type:'POST',

        data:{
            phone:phone,
            _token:$('meta[name="csrf-token"]').attr('content')
        },

        success:function(res){

            if(res.status){

                Swal.fire({
                    icon:'success',
                    title:'OTP Sent Successfully'
                });

                $("#otpSection").slideDown();

            }else{

                Swal.fire({
                    icon:'error',
                    title:res.message
                });

            }

        }

    });

});


/* VERIFY OTP */
$(document).on('click', '#verifyOtpBtn', function(){

    let otp = $("#otpInput").val();

    let phone = $("#newPhoneNumber").val();

    $.ajax({

        url:'/verify-phone-otp',

        type:'POST',

        data:{
            otp:otp,
            phone:phone,
            _token:$('meta[name="csrf-token"]').attr('content')
        },

        success:function(res){

            if(res.status){

                verifiedPhone = true;

                $("#phone_number").val(phone);

                Swal.fire({
                    icon:'success',
                    title:'Phone Verified Successfully'
                });

                $("#changePhoneModal").modal('hide');

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Invalid OTP'
                });

            }

        }

    });

});

$(document).on('change', '#edit_category_id', function () {

    let categoryId = $(this).val();

    $('#edit_subcategory_id').html(
        '<option value="">Loading...</option>'
    );

    $.get('/get-subcategories/' + categoryId, function (res) {

        let html =
            '<option value="">Choose Sub Category</option>';

        res.subcategories.forEach(function (item) {

            html += `
                <option value="${item.id}">
                    ${item.name}
                </option>
            `;
        });

        $('#edit_subcategory_id').html(html);

    });

});

$('#edit_countrySelect').change(function () {

    let countryId = $(this).val();

    $.get('/get-states/' + countryId, function (res) {

        let options =
            '<option value="">Choose State</option>';

        res.data.forEach(function (state) {

            options += `
                <option value="${state.id}">
                    ${state.name}
                </option>
            `;
        });

        $('#edit_stateSelect').html(options);

    });

});














/* AD SUBMIT CHECK */
$(document).on('click', '#publishAdBtn', function(e){

    let currentPhone = $("#phone_number").val();
    let originalPhone = `{{ auth()->user()->phone }}`;

    if(currentPhone != originalPhone && !verifiedPhone){

        e.preventDefault();

        Swal.fire({
            icon:'error',
            title:'Please verify new phone number first'
        });

        return false;
    }

});
// ======================================
// FREE / PAID TOGGLE
// ======================================
$("input[name='ad_type']").change(function(){

    let type = $(this).val();

    if(type == "paid"){

        $("#paidKeywordSection").slideDown();

    }else{

        $("#paidKeywordSection").slideUp();

        // RESET KEYWORD
        $("#keywordSelect").val('').trigger('change');

        // RESET PLAN
        $("#idof").val('');

        // RESET SLOT
        $("#selectedSlot").remove();
        $("#selectedSlotDate").remove();

        // HIDE SLOT SECTION
        $("#slotSection").hide();

        // REMOVE ACTIVE
        $(".keyword-card").removeClass('active');
        $(".slot-card").removeClass('active');

        // RESET TOTAL
        $("#estimatedTotal").text('0 Credits');
        $("#totalCreditsInput").val(0);

        // CLEAR SLOT HTML
        $("#slotWrapper").html('');

    }

});
// ==========================================
// SOCIAL MEDIA ICONS
// ==========================================

const socialIcons = {

    Instagram : "fa-brands fa-instagram",

    Telegram : "fa-brands fa-telegram",

    Facebook : "fa-brands fa-facebook-f",

    Twitter : "fa-brands fa-x-twitter",

    YouTube : "fa-brands fa-youtube",

    Snapchat : "fa-brands fa-snapchat",

    Discord : "fa-brands fa-discord",

    WhatsApp : "fa-brands fa-whatsapp",

    Website : "fa-solid fa-globe"

};

// ==========================================
// ADD SOCIAL
// ==========================================

$("#addSocialBtn").click(function(){

    let html = `

    <div class="social-card">

        <div class="row align-items-center g-3">

            <!-- SELECT -->
            <div class="col-md-3">

                <select class="form-select social-platform">

                    <option value="">
                        Select Platform
                    </option>

                    ${Object.keys(socialIcons).map(item => `

                        <option value="${item}">
                            ${item}
                        </option>

                    `).join('')}

                </select>

            </div>

            <!-- ICON -->
            <div class="col-md-1">

                <div class="social-icon">

                    <i class="fa-solid fa-link"></i>

                </div>

            </div>

            <!-- LINK -->
            <div class="col-md-7">

                <input type="text"
                       class="form-control social-link"
                       placeholder="Enter social media link">

            </div>

            <!-- REMOVE -->
            <div class="col-md-1">

                <button type="button"
                        class="remove-social w-100">

                    <i class="fa-solid fa-trash"></i>

                </button>

            </div>

        </div>

    </div>

    `;

    $("#socialLinksWrapper").append(html);

});

// ==========================================
// CHANGE ICON
// ==========================================

$(document).on(
    "change",
    ".social-platform",
    function(){

    let platform = $(this).val();

    let icon =
        socialIcons[platform]
        || "fa-solid fa-link";

    $(this)
    .closest(".social-card")
    .find(".social-icon i")
    .attr("class", icon);

});

// ==========================================
// REMOVE SOCIAL
// ==========================================

$(document).on(
    "click",
    ".remove-social",
    function(){

    $(this)
    .closest(".social-card")
    .remove();

});
function loadSlots(){

    let selectedDate = $("#slotDate").val();

    let slotType = $("#slotType").val();

    $.ajax({

        url:'/get-slots',

        type:'GET',

        data:{
            date: selectedDate,
            slot_type: slotType
        },

        success:function(res){

            let html = '';

            res.slots.forEach(function(slot){

                html += `
                <div class="col-md-3">

                    <div class="slot-card
                        ${slot.is_expired || slot.is_full ? 'slot-full' : ''}"

                        data-time="${slot.slot}"
                        data-date="${selectedDate}"
                        data-type="${slotType}">

                        <h6>${slot.slot}</h6>

                        <small class="text-muted">
                            ${slot.booked} Booking
                        </small>

                        ${
                            slot.is_expired
                            ? '<div class="text-secondary mt-2">Time Passed</div>'
                            : slot.is_full
                            ? '<div class="text-danger mt-2">Slot Full</div>'
                            : `<div class="text-success mt-2"></div>`
                        }

                    </div>

                </div>
                `;

            });

            $("#slotWrapper").html(html);

        }

    });

}
$(document).on(
    'click',
    '.slot-card',
    function(){

        /*
        =====================================
        FULL OR EXPIRED SLOT
        =====================================
        */

        if(
            $(this).hasClass('slot-full')
        ){

            return;

        }

        /*
        =====================================
        ACTIVE SLOT
        =====================================
        */

        $('.slot-card').removeClass('active');

        $(this).addClass('active');

        let time = $(this).data('time');

        let date = $(this).data('date');

        $("#selectedSlot").remove();

        $("#selectedSlotDate").remove();

        $("body").append(`

            <input type="hidden"
                   id="selectedSlot"
                   value="${time}">

        `);

        $("body").append(`

            <input type="hidden"
                   id="selectedSlotDate"
                   value="${date}">

        `);

});

// html += `

// <div class="col-md-3">

//     <div class="slot-card
//         ${slot.is_full || slot.is_expired ? 'slot-full' : ''}"

//         data-time="${slot.slot}"
//         data-date="${selectedDate}">

//         <h6>
//             ${slot.slot}
//         </h6>

//         <small class="text-muted">

//             ${slot.booked} Booking
//         </small>

//         ${slot.is_expired
//             ?
//             `<div class="text-secondary mt-2">
//                 Time Passed
//             </div>`
//             :
//             slot.is_full
//             ?
//             `<div class="text-danger mt-2">
//                 Slot Full
//             </div>`
//             :
//             `<div class="text-success mt-2">
//                 ${slot.remaining} Left
//             </div>`
//         }

//     </div>

// </div>

// `;

// SUSPEND
document.getElementById('suspendBtn').addEventListener('click', function() {
    var pck = this.dataset.pck;
    Swal.fire({
        title: 'Suspend this ad?',
        text: 'Your ad will be hidden from listings.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Suspend',
        cancelButtonText: 'Cancel'
    }).then(result => {
        if (!result.isConfirmed) return;
        fetch('/ad-suspen/' + pck, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(r => r.json())
        .then(r => {
            if (r.status) {
                Swal.fire({ icon: 'success', title: 'Suspended', timer: 1500, showConfirmButton: false });
                setTimeout(() => location.reload(), 1600);
            } else {
                Swal.fire({ icon: 'error', title: 'Failed', text: r.message });
            }
        })
        .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' }));
    });
});
</script>




<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
