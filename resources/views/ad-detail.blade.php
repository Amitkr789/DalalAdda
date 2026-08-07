<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ad Detail – Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.jpeg') }}">

<style>
:root {
    --pink: #ff2e88;
    --pink-light: #fff0f7;
    --pink-gradient: linear-gradient(45deg, #ff2e88, #ff66b2);
    --radius-card: 20px;
    --shadow-card: 0 8px 28px rgba(0,0,0,0.07);
}

* { box-sizing: border-box; }

body {
    background: #f7f8fc;
    font-family: 'Montserrat', sans-serif;
    color: #111827;
}

/* ── NAVBAR ── */
.create-navbar {
    background: #fff;
    box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    padding: 14px 0;
    top: 0;
    z-index: 100;
}
.back-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    transition: .25s;
}
.back-arrow {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: var(--pink-gradient);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    box-shadow: 0 6px 18px rgba(255,46,136,.28);
    flex-shrink: 0;
}
.back-btn:hover { transform: translateX(-3px); }
.back-btn strong { color: #111; font-size: 15px; }

/* ── STATUS BADGE ── */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .8px;
    text-transform: uppercase;
}
.status-active    { background: #d1fae5; color: #065f46; }
.status-scheduled { background: #dbeafe; color: #1e40af; }
.status-expired   { background: #fee2e2; color: #991b1b; }
.status-free      { background: #f3f4f6; color: #374151; }

/* ── MAIN CARD ── */
.detail-card {
    background: #fff;
    border-radius: 24px;
    /*box-shadow: var(--shadow-card);*/
    overflow: hidden;
    margin-bottom: 24px;
    padding-bottom: 10px;
}

/* ── IMAGE GALLERY ── */
.gallery-wrap {
    position: relative;
    height: 360px;
    background: #f3f4f6;
    overflow: hidden;
}
.gallery-wrap img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
}
.gallery-wrap .swiper {
    height: 100%;
}
.gallery-wrap .swiper-slide img {
    width: 100%; height: 100%;
    object-fit: cover;
}
.img-count-pill {
    position: absolute;
    bottom: 14px; right: 14px;
    background: rgba(0,0,0,.55);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 50px;
    z-index: 5;
    backdrop-filter: blur(4px);
}

/* No image placeholder */
.no-img {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #d1d5db;
}
.no-img i { font-size: 52px; margin-bottom: 10px; }
.no-img span { font-size: 13px; }

/* ── ONLINE AD PREVIEW BUTTON ── */
.btn-view-online {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--pink-gradient);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 10px 22px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
    box-shadow: 0 4px 14px rgba(255,46,136,.25);
}
.btn-view-online:hover {
    transform: translateY(-2px);
    color: #fff;
    box-shadow: 0 6px 18px rgba(255,46,136,.35);
}

/* ── CARD PREVIEW ── */
.preview-mock-phone {
    background: #1a1a2e;
    border-radius: 36px;
    padding: 14px;
    box-shadow: 0 20px 60px rgba(0,0,0,.22);
    max-width: 320px;
    margin: 0 auto;
}
.phone-notch {
    width: 90px; height: 22px;
    background: #1a1a2e;
    border-radius: 0 0 14px 14px;
    margin: 0 auto 10px;
    position: relative;
    z-index: 2;
}
.phone-screen {
    background: #f7f8fc;
    border-radius: 24px;
    overflow: hidden;
    min-height: 520px;
}
/* mini browser bar inside phone */
.mini-browser {
    background: #fff;
    padding: 8px 12px;
    display: flex;
    align-items: center;
    gap: 6px;
    border-bottom: 1px solid #f0f0f0;
}
.mini-dots { display: flex; gap: 4px; }
.mini-dots span { width: 7px; height: 7px; border-radius: 50%; }
.mini-url {
    flex: 1;
    background: #f3f4f6;
    border-radius: 50px;
    padding: 3px 10px;
    font-size: 9px;
    color: #9ca3af;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Ad card inside phone */
.mock-ad-card {
    background: #fff;
    margin: 10px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}
.mock-ad-img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
    background: #f3f4f6;
}
.mock-ad-img-placeholder {
    width: 100%;
    height: 180px;
    background: linear-gradient(135deg,#f3f4f6,#e5e7eb);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #d1d5db;
    font-size: 36px;
}
.mock-ad-body { padding: 12px; }
.mock-keyword {
    display: inline-block;
    background: var(--pink-light);
    color: var(--pink);
    font-size: 9px;
    font-weight: 800;
    padding: 3px 10px;
    border-radius: 50px;
    margin-bottom: 6px;
    text-transform: uppercase;
}
.mock-title {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 5px;
    line-height: 1.4;
}
.mock-desc {
    font-size: 10px;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 8px;
}
.mock-location {
    font-size: 10px;
    color: #9ca3af;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 10px;
}
.mock-actions {
    display: flex;
    gap: 6px;
}
.mock-btn-call {
    flex: 1;
    background: #111827;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 8px;
    font-size: 10px;
    font-weight: 700;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}
.mock-btn-wa {
    flex: 1;
    background: #25D366;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 8px;
    font-size: 10px;
    font-weight: 700;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}
/* vvip/premium border glow */
.mock-ad-card.vvip-glow   { border: 2px solid #ffd700; box-shadow: 0 0 16px rgba(255,215,0,.2); }
.mock-ad-card.premium-glow{ border: 2px solid #ff2e88; box-shadow: 0 0 16px rgba(255,46,136,.15); }

/* ── INFO SECTION ── */
.info-body { padding: 28px; }

.ad-title {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 10px;
}


.keyword-badge {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    background: var(--pink-light);
    color: var(--pink);
    margin-bottom: 14px;
}

.meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 20px;
}
.meta-item {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 13px;
    color: #6b7280;
}
.meta-item i { color: var(--pink); font-size: 15px; }
.meta-item strong { color: #111827; }

.section-label {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 8px;
}

.desc-box {
    background: #f9fafb;
    border-radius: 14px;
    padding: 18px 20px;
    font-size: 14px;
    line-height: 1.8;
    color: #374151;
    margin-bottom: 24px;
    border: 1px solid #f0f0f0;
}

/* ── SLOT STRIP ── */
.slot-card {
    background: #fff0f7;
    border-radius: 16px;
    padding: 16px 20px;
    margin-bottom: 24px;
    border: 1px solid #ffd6ea;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}
.slot-card i { color: var(--pink); }
.slot-pill {
    background: #fff;
    color: var(--pink);
    border-radius: 50px;
    padding: 3px 12px;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid #ffc0da;
}
.slot-label { font-size: 13px; color: #6b7280; font-weight: 600; }
.slot-time  { font-size: 13px; font-weight: 700; color: #111; }

/* Active promotion → green theme instead of default pink */
.slot-card.slot-card-active {
    background: #ecfdf5;
    border-color: #a7f3d0;
}
.slot-card.slot-card-active i { color: #059669; }
.slot-card.slot-card-active .slot-pill {
    color: #059669;
    border-color: #a7f3d0;
}
.slot-card.slot-card-active .slot-time { color: #065f46; }

/* ── CONTACT ROW ── */
.contact-row {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}
.btn-call-big {
    flex: 1;
    min-width: 140px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #111827;
    color: #fff;
    border: none;
    border-radius: 14px;
    padding: 13px 20px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}
.btn-call-big:hover { background: #1f2937; color: #fff; transform: translateY(-2px); }

.btn-wa-big {
    flex: 1;
    min-width: 140px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #25D366;
    color: #fff;
    border: none;
    border-radius: 14px;
    padding: 13px 20px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}
.btn-wa-big:hover { background: #1ebe5d; color: #fff; transform: translateY(-2px); }

/* ── ACTION GRID ── */
.action-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 28px;
}
.action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 16px 8px;
    border-radius: 16px;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
    text-decoration: none;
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
.action-btn i { font-size: 22px; }
.action-btn:hover { transform: translateY(-3px); }

.ab-suspend  { background: #fef3c7; color: #92400e; }
.ab-edit     { background: #ede9fe; color: #5b21b6; }
.ab-delete   { background: #fee2e2; color: #991b1b; }
.ab-promote  { background: var(--pink-light); color: var(--pink); }

.ab-suspend:hover { background: #fde68a; }
.ab-edit:hover    { background: #ddd6fe; }
.ab-delete:hover  { background: #fecaca; }
.ab-promote:hover { background: #ffd6ea; }

/* ── STATS ROW ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}
.stat-card {
    background: #f9fafb;
    border-radius: 16px;
    padding: 16px;
    text-align: center;
    border: 1px solid #f0f0f0;
}
.stat-num {
    font-size: 26px;
    font-weight: 700;
    color: var(--pink);
    line-height: 1;
    margin-bottom: 4px;
}
.stat-lbl {
    font-size: 11px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: .8px;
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
/* ── PREVIEW SECTION ── */
.preview-section {
    background: #fff;
    border-radius: 24px;
    box-shadow: var(--shadow-card);
    overflow: hidden;
    margin-bottom: 24px;
}
.preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px 16px;
    border-bottom: 1px solid #f3f4f6;
    flex-wrap: wrap;
    gap: 10px;
}
.preview-header h5 {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    margin: 0;
}

/* ── MOBILE ── */
@media (max-width: 768px) {
    .gallery-wrap { height: 240px; }
    .info-body { padding: 18px; }
    .ad-title { font-size: 18px; }
    .action-grid { grid-template-columns: repeat(4, 1fr); gap: 8px; }
    .action-btn { padding: 12px 4px; font-size: 11px; }
    .action-btn i { font-size: 18px; }
    .stats-row { grid-template-columns: repeat(3, 1fr); }
    .stat-num { font-size: 20px; }
    .preview-frame { height: 320px; }
}
.card_sus{
    color: var(--pink);
    cursor: pointer;

}.card_sus label{
    font-size: 13px;
    font-weight: bold;
    text-transform: uppercase;cursor: pointer;
}.card_sus i{
    font-size: 18px;
}.card_sus button{
    background: var(--pink);

}
</style>
</head>
<body>

@php
    $ad       = $ad;
    $images   = $ad->images ?? [];
    $keyword  = strtolower($ad->keyword ?? 'free');
    $isPaid   = in_array($keyword, ['top','vvip','premium']);
    $slot     = $ad->activeSlot ?? null;
    $adStatus = $ad->ad_status ?? 'free';

    $statusClass = match($adStatus) {
        'active'    => 'status-active',
        'scheduled' => 'status-scheduled',
        'expired'   => 'status-expired',
        default     => 'status-free',
    };
    $statusIcon = match($adStatus) {
        'active'    => '● ',
        'scheduled' => '⏱ ',
        'expired'   => '✕ ',
        default     => '○ ',
    };
    $onlineUrl = url('ad/' . $ad->slug);
@endphp

<!-- NAVBAR -->
<nav class="create-navbar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ url('/dashboard/') }}" class="back-btn">
                <span class="back-arrow"><i class="bi bi-arrow-left"></i></span>
                <div>
                    <small class="text-muted d-block" style="font-size:12px;">Go Back</small>
                    <strong>Home Page</strong>
                </div>
            </a>
            <!-- Status badge top right -->
        <!--     <span class="status-badge {{ $statusClass }}">
                {{ $statusIcon }}{{ ucfirst($adStatus) }}
            </span> -->
        </div>
    </div>
</nav>

<div class="container py-4">
<div class="row g-4">

    <!-- ══════════════════════════════════════ -->
    <!-- LEFT COLUMN: IMAGE + INFO             -->
    <!-- ══════════════════════════════════════ -->
    <div class="col-lg-7">

        <div class="detail-card" style="background:none;overflow: unset;">

            <div class="ad_load">
        <div class="row">

@php
$item = $ad;
$images = $item->images ?? [];

$firstImage = !empty($images[0])
    ? asset('uploads/ads/'.$images[0])
    : 'https://placehold.co/600x800';

$isPremiumSlider = in_array(
    strtolower($item->keyword ?? ''),
    ['vvip','premium']
);
@endphp

<div class="col-md-12 col-12 mb-4">

    <div class="product-card trackClick
        {{ strtolower($item->keyword) == 'vvip'
        ? 'vvip-border'
        : (strtolower($item->keyword) == 'premium'
            ? 'premium-border'
            : '') }}"
        data-id="{{ $item->id }}"
        data-type="connect"
         onclick="window.location.href='{{ url('/ad-details/'.$item->pck) }}'">

        <!-- PREMIUM ICON -->
        @if(in_array(strtolower($ad->keyword), ['vvip','premium']))

        <div class="premium-badge">

            <i class="fa-solid fa-crown"></i>

            {{($ad->keyword)}}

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

                <a href="{{ url('ad/'.$ad->slug) }}" style="color:var(--maincolor);text-decoration: none;">{{ Str::limit($item->title, 40) }}</a>


            </div>
            <div class="title deskto_desc">

                <a href="{{ url('ad/'.$ad->slug) }}" style="color:var(--maincolor);text-decoration: none;">{{ Str::limit($item->title, 60) }}</a>


            </div>
            <div class="description phone_desc" style="font-size:13px;">
               {!! \Illuminate\Support\Str::words(strip_tags($item->description), 12) !!}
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

        <a href="https://wa.me/{{ $ad->whatsapp_number }}"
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

 <input type="hidden" id="pck" value="{{$item->pck}}">
        <input type="hidden" id="adId" value="{{$item->id}}">

    </div>
        </div>



    </div>

</div>


</div>
    </div>
@if($slot)
                <div class="section-label">Promotion Slot</div>
                <div class="slot-card {{ $adStatus === 'active' ? 'slot-card-active' : '' }}">
                    <i class="bi bi-clock-fill fs-5"></i>
                    <span class="slot-label">Slot:</span>
                    <span class="slot-pill">{{ $slot->slot_time }}</span>
                    <span class="slot-time">
                        {{ \Carbon\Carbon::parse($slot->start_time)->format('d M Y, h:i A') }}
                    </span>
                    <span class="text-muted">→</span>
                    <span class="slot-time">
                        {{ \Carbon\Carbon::parse($slot->end_time)->format('d M Y, h:i A') }}
                    </span>
                    @if(isset($slot->boost) && $slot->boost > 1)
                    <span class="slot-pill">
                        <i class="fa-solid fa-rocket"></i> {{ $slot->boost }}× Boost
                    </span>
                    @endif
                    @if(isset($slot->duration) && $slot->duration > 1)
                    <span class="slot-pill">{{ $slot->duration }} Days</span>
                    @endif
                </div>
                @endif
        </div>

        <!-- ── AD ACTIONS ── -->
        <div class="action-grid">
            <!-- Suspend -->
            <button class="action-btn {{ $ad->status === 'suspended' ? 'ab-activate' : 'ab-suspend' }}"
        id="suspendBtn"
        data-id="{{ $ad->id }}"
        data-pck="{{ $ad->pck }}"
        data-suspended="{{ $ad->status === 'suspended' ? '1' : '0' }}">
    <i class="bi {{ $ad->status === 'suspended' ? 'bi-play-btn-fill' : 'bi-pause-btn-fill' }}"></i>
    {{ $ad->status === 'suspended' ? 'Activate' : 'Suspend' }}
</button>

            <!-- Edit -->
            <a href="/dashboard/edit-ad/{{ $ad->pck }}" class="action-btn ab-edit">
                <i class="bi bi-pencil-fill"></i>
                Edit
            </a>

            <!-- Delete -->
            <button class="action-btn ab-delete" id="deleteBtn"
                    data-id="{{ $ad->id }}" data-pck="{{ $ad->pck }}">
                <i class="bi bi-trash3-fill"></i>
                Delete
            </button>

            <!-- Promote -->
            <a href="/promote/{{ $ad->pck }}" class="action-btn ab-promote">
                <i class="bi bi-award-fill"></i>
                {{ $slot ? 'Re-promote' : 'Promote' }}
            </a>
        </div>

    </div>


    <!-- ══════════════════════════════════════ -->
    <!-- RIGHT COLUMN: AD PREVIEW (CARD)      -->
    <!-- ══════════════════════════════════════ -->
    <div class="col-lg-5">

        <div class="preview-section">
            <div class="preview-header">
                <h5><i class="bi bi-phone-fill me-2" style="color:var(--pink)"></i>Ad Preview</h5>
                <a href="{{ $onlineUrl }}" target="_blank" class="btn-view-online">
                    <i class="bi bi-box-arrow-up-right"></i> View Online
                </a>
            </div>

            <div style="padding: 20px 20px 28px; display: none;">

                <!-- Phone mockup -->
                <div class="preview-mock-phone">
                    <div class="phone-notch"></div>
                    <div class="phone-screen">

                        <!-- Mini browser bar -->
                        <div class="mini-browser">
                            <div class="mini-dots">
                                <span style="background:#fc5c65;"></span>
                                <span style="background:#fed330;"></span>
                                <span style="background:#26de81;"></span>
                            </div>
                            <div class="mini-url">{{ $onlineUrl }}</div>
                        </div>

                        <!-- Ad card replica -->
                        <div class="mock-ad-card
                            {{ $keyword === 'vvip' ? 'vvip-glow' : '' }}
                            {{ $keyword === 'premium' ? 'premium-glow' : '' }}">

                            {{-- Image --}}
                            @if(!empty($images[0]))
                                <img src="{{ asset('uploads/ads/'.$images[0]) }}"
                                     class="mock-ad-img" alt="{{ $ad->title }}">
                            @else
                                <div class="mock-ad-img-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif

                            <div class="mock-ad-body">

                                {{-- Keyword badge --}}
                                <div class="mock-keyword">
                                    @if($keyword === 'vvip')
                                        👑 VVIP
                                    @elseif($keyword === 'premium')
                                        💎 Premium
                                    @elseif($keyword === 'top')
                                        ⭐ Top
                                    @else
                                        Free
                                    @endif
                                </div>

                                {{-- Title --}}
                                <div class="mock-title">
                                    {{ Str::limit($ad->title, 50) }}
                                </div>

                                {{-- Description --}}
                                <div class="mock-desc">
                                    {{ Str::limit(strip_tags($ad->description), 80) }}
                                </div>

                                {{-- Location --}}
                                @if(!empty($ad->locations[0]))
                                <div class="mock-location">
                                    <i class="fa-solid fa-location-dot" style="color:var(--pink);font-size:9px;"></i>
                                    {{ $ad->locations[0] }}
                                </div>
                                @endif

                                {{-- Action buttons (paid only) --}}
                                @if($isPaid)
                                <div class="mock-actions">
                                    <div class="mock-btn-call">
                                        <i class="fa-solid fa-phone" style="font-size:9px;"></i> Call
                                    </div>
                                    @if(in_array($keyword, ['premium','vvip']))
                                    <div class="mock-btn-wa">
                                        <i class="fa-brands fa-whatsapp" style="font-size:9px;"></i> WhatsApp
                                    </div>
                                    @endif
                                </div>
                                @endif

                            </div>
                        </div>

                        {{-- Status ribbon at bottom of screen --}}
                        <div style="margin:10px;padding:8px 14px;border-radius:10px;background:
                            {{ $adStatus === 'active' ? '#d1fae5' : ($adStatus === 'scheduled' ? '#dbeafe' : ($adStatus === 'expired' ? '#fee2e2' : '#f3f4f6')) }};
                            display:flex;align-items:center;gap:6px;">
                            <span style="font-size:9px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;
                                color:{{ $adStatus === 'active' ? '#065f46' : ($adStatus === 'scheduled' ? '#1e40af' : ($adStatus === 'expired' ? '#991b1b' : '#374151')) }};">
                                @if($adStatus === 'active')    ● Active — visible to users
                                @elseif($adStatus === 'scheduled') ⏱ Scheduled — goes live soon
                                @elseif($adStatus === 'expired')   ✕ Expired — not visible
                                @else                              ○ Free listing
                                @endif
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Open online link -->
                <div class="text-center mt-4">
                    <a href="{{ $onlineUrl }}" target="_blank"
                       style="color:var(--pink);font-weight:700;font-size:13px;text-decoration:none;">
                        <i class="bi bi-arrow-up-right-circle-fill me-1"></i>
                        Open live ad page
                    </a>
                </div>

            </div>
        </div>

        <!-- AD INFO CARD (right column bottom) -->
        <div class="detail-card p-0">
            <div class="info-body">
                <div class="section-label mb-3">Ad Details</div>
                <table class="w-100" style="font-size:13px;border-collapse:separate;border-spacing:0 6px;">
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;width:40%;">Ad ID</td>
                        <td style="font-weight:600;">#{{ $ad->id }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;">PCK</td>
                        <td style="font-weight:600;font-family:monospace;">{{ $ad->pck }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;">Posted On</td>
                        <td style="font-weight:600;">{{ $ad->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;">Plan</td>
                        <td>
                            <span class="keyword-badge" style="font-size:11px;padding:4px 12px;">
                                {{ ucfirst($keyword) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;">Status</td>
                        <td>
                            <span class="status-badge {{ $statusClass }}" style="font-size:11px;padding:4px 12px;">
                                {{ ucfirst($adStatus) }}
                            </span>
                        </td>
                    </tr>
                    @if($ad->category)
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;">Category</td>
                        <td style="font-weight:600;">{{ $ad->category->name }}</td>
                    </tr>
                    @endif
                    @if(!empty($ad->locations))
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;">Locations</td>
                        <td style="font-weight:600;">{{ implode(', ', $ad->locations) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="color:#9ca3af;padding:6px 0;">URL</td>
                        <td>
                            <a href="{{ $onlineUrl }}" target="_blank"
                               style="color:var(--pink);font-weight:600;font-size:12px;text-decoration:none;word-break:break-all;">
                                {{ Str::limit($onlineUrl, 35) }}
                                <i class="bi bi-arrow-up-right" style="font-size:10px;"></i>
                            </a>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </div>

</div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
// Swiper gallery
@if(count($images) > 1)
new Swiper('#adGallery', {
    loop: true,
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    autoplay: { delay: 3500, disableOnInteraction: false }
});
@endif

// DELETE
document.getElementById('deleteBtn').addEventListener('click', function() {
    var pck = this.dataset.pck;
    var id  = this.dataset.id;
    Swal.fire({
        title: 'Delete this ad?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Delete!',
        cancelButtonText: 'Cancel'
    }).then(result => {
        if (!result.isConfirmed) return;
        fetch('/ad/delete/' + pck, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(r => r.json())
        .then(r => {
            if (r.status) {
                Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false });
                setTimeout(() => window.location.href = '/dashboard/my-ads', 1600);
            } else {
                Swal.fire({ icon: 'error', title: 'Failed', text: r.message });
            }
        })
        .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' }));
    });
});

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
</body>
</html>
