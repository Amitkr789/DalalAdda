<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Ads</title>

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
</head>
<body>
<style>
:root {
    --pink: #ff2e88;
    --pink-light: #fff0f7;
    --pink-gradient: linear-gradient(45deg, #ff2e88, #ff66b2);
    --radius-card: 20px;
    --radius-input: 14px;
    --shadow-card: 0 8px 28px rgba(0,0,0,0.07);
}

/* ======================= */
/* REUSE FROM MAIN LISTING */
/* ======================= */

.wh_btn {
    background: #25D366 !important;
    border-color: #25D366 !important;
    color: #fff !important;
    border-radius: 30px;
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 600;
    transition: .3s;
}
.wh_btn:hover {
    background: #1ebe5d !important;
    border-color: #1ebe5d !important;
    transform: translateY(-2px);
}
.wh_btn i { margin-right: 5px; }

.phone_btn {
    background: #111827 !important;
    color: #fff !important;
    border-radius: 30px;
    padding: 8px 16px;
    border: none;
}

.product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: 0.3s;
    cursor: pointer;
    margin-bottom: 25px;
    height: 280px;
    position: relative;
}
.product-card:hover { transform: translateY(-5px); }

.product-img {
    position: relative;
    height: 100%;
}
.product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.product-body { padding: 18px; }

.badge-premium {
    background: #fff0f7;
    color: #ff2e88;
    padding: 8px 15px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    display: inline-block;
}

.title { font-weight: 600; margin: 10px 0; }
.location { color: #888; font-size: 14px; }


/* ======================= */
/* STATUS OVERLAY BADGES   */
/* ======================= */

/* Expired — dark overlay on card */
.product-card.expired-card {
    opacity: 0.72;
    filter: grayscale(40%);
}
.mobile-action-row{
position:relative !important;
top:-20px !important;
float: right !important;
}

.product-card.expired-card::after {
    content: 'EXPIRED';
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(30,30,30,0.82);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    padding: 5px 12px;
    border-radius: 50px;
    z-index: 10;
    pointer-events: none;
    display: none;
}

/* Scheduled — blue tint ribbon */
.product-card.scheduled-card::after {
    content: 'SCHEDULED';
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(59,130,246,0.88);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    padding: 5px 12px;
    border-radius: 50px;
    z-index: 10;
    pointer-events: none;
    display: none;
}

/* Active — green dot ribbon */
.product-card.active-card::after {
    content: '● ACTIVE';
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(16,185,129,0.88);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    padding: 5px 12px;
    border-radius: 50px;
    z-index: 10;
    pointer-events: none;
    display: none;
}

/* ======================= */
/* FILTER TABS             */
/* ======================= */

.ads-filter-bar {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 28px;
}

.filter-tab {
    padding: 10px 24px;
    border-radius: 50px;
    border: 2px solid #f0f0f0;
    background: white;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    color: #6b7280;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
}
.filter-tab:hover { border-color: #ffc0da; color: #ff2e88; }
.filter-tab.active-tab {
    background: linear-gradient(45deg,#ff2e88,#ff66b2);
    border-color: transparent;
    color: white;
    box-shadow: 0 4px 14px rgba(255,46,136,0.25);
}

.tab-count {
    background: rgba(255,255,255,0.28);
    border-radius: 50px;
    padding: 1px 8px;
    font-size: 11px;
    font-weight: 800;
}
.filter-tab:not(.active-tab) .tab-count {
    background: #f3f4f6;
    color: #374151;
}

/* ======================= */
/* AD ACTION BUTTONS       */
/* ======================= */

.ad-actions {
    display: flex;
    gap: 8px;
    padding: 0 18px 14px;
    flex-wrap: wrap;
}
.btn-promote-ad {
    background: linear-gradient(45deg,#ff2e88,#ff66b2);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 7px 16px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-promote-ad:hover { transform: translateY(-2px); color: white; box-shadow: 0 4px 12px rgba(255,46,136,0.3); }

.btn-edit-ad {
    background: #f3f4f6;
    color: #374151;
    border: none;
    border-radius: 50px;
    padding: 7px 16px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-edit-ad:hover { background: #e5e7eb; color: #111; }

.btn-delete-ad {
    background: #fff0f0;
    color: #ef4444;
    border: none;
    border-radius: 50px;
    padding: 7px 16px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-delete-ad:hover { background: #fee2e2; }

/* Slot info strip */
.slot-strip {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 18px;

    font-size: 11px;
    color: #6b7280;
    font-weight: 600;
    flex-wrap: wrap;
}
.slot-strip i { color: #ff2e88; }
.slot-strip .slot-pill {
    background: #fff0f7;
    color: #ff2e88;
    border-radius: 50px;
    padding: 2px 10px;
    font-size: 11px;
    font-weight: 700;
}

/* Active promotion → green theme instead of default pink */
.slot-strip.slot-strip-active i { color: #059669; }
.slot-strip.slot-strip-active .slot-pill {
    background: #ecfdf5;
    color: #059669;
}

/* Page header */
.page-header {
    padding: 28px 0 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.page-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.btn-post-new {
    background: linear-gradient(45deg,#ff2e88,#ff66b2);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 11px 24px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 4px 14px rgba(255,46,136,0.25);
    transition: .2s;
}
.btn-post-new:hover { transform: translateY(-2px); color: white; }

/* Empty state */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #9ca3af;
}
.empty-state i {
    font-size: 48px;
    display: block;
    margin-bottom: 14px;
    opacity: .35;
}
.empty-state p { font-size: 15px; margin: 0; }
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
    }.product-card.free-card::after {
    content: 'FREE';
    position: absolute;
    top: 14px;
    left: 14px;
    background: #6b7280;
    color: #fff;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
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
        margin-top:-20px !important;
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
    color: var(--maincolor);
    cursor: pointer;

}.card_sus label{
    font-size: 13px;
    font-weight: bold;
    text-transform: uppercase;cursor: pointer;
}.card_sus i{
    font-size: 18px;
}.card_sus button{
    background: var(--maincolor);

}
/* ======================= */
/* MOBILE                  */
/* ======================= */

@media (max-width: 768px) {
    .mobile_v { display: none; }

    .wh_btn {
        width: 42px; height: 42px;
        padding: 0; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
    }
    .wh_btn i { margin: 0; font-size: 20px; }

    .phone_btn {
        width: 42px; height: 42px;
        padding: 0; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
    }

    .product-card { border-radius: 15px; height: 260px; }
    .product-body { padding: 10px; }
    .badge-premium { padding: 5px 10px; font-size: 11px; }
    .title { font-size: 14px; line-height: 1.4; margin: 5px 0; }
    .description { font-size: 12px !important; line-height: 1.4; }
    .location { font-size: 12px; margin-top: 5px !important; }
    .ad-actions { padding: 0 10px 12px; }
    .btn-promote-ad,
    .btn-edit-ad,
    .btn-delete-ad { padding: 6px 12px; font-size: 11px; }

    .page-header h2 { font-size: 22px; }
}
.create-navbar {
    background: #fff;
    box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    padding: 14px 0;
    position: sticky;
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
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: var(--pink-gradient);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 6px 18px rgba(255,46,136,.28);
    transition: .25s;
    flex-shrink: 0;
}

.back-btn:hover { transform: translateX(-3px); }
.back-btn:hover .back-arrow { transform: scale(1.08); }
.back-btn strong { color: #111; font-size: 15px; }

</style>
<!-- NAVBAR -->
<nav class="create-navbar">
    <div class="container">
        <a href="/dashboard" class="back-btn">
            <span class="back-arrow"><i class="bi bi-arrow-left"></i></span>
            <div>
                <small class="text-muted d-block" style="font-size:12px;">Go Back</small>
                <strong>Home Page</strong>
            </div>
        </a>
    </div>
</nav>

<!-- ======================= -->
<!-- PAGE HEADER             -->
<!-- ======================= -->
<div class="container">
    <div class="page-header">
        <h2>My Ads</h2>
        <a href="{{ url('dashboard/create-ads') }}" class="btn-post-new">
            <i class="fa-solid fa-plus"></i> Post New Ad
        </a>
    </div>

    <!-- ======================= -->
    <!-- FILTER TABS             -->
    <!-- ======================= -->
    @php
        $filter       = request('filter', 'all');
        $allCount       = $allAds->count();
        $activeCount    = $activeAds->count();
        $scheduledCount = $scheduledAds->count();
        $expiredCount   = $expiredAds->count();

        /* Which collection to show */
        $displayAds = match($filter) {
            'active'    => $activeAds,
            'scheduled' => $scheduledAds,
            'expired'   => $expiredAds,
            default     => $allAds,
        };
    @endphp

    <div class="ads-filter-bar">

        <a href="?filter=all"
           class="filter-tab {{ $filter === 'all' ? 'active-tab' : '' }}">
            <i class="fa-solid fa-grid-2"></i> All Ads
            <span class="tab-count">{{ $allCount }}</span>
        </a>

        <a href="?filter=active"
           class="filter-tab {{ $filter === 'active' ? 'active-tab' : '' }}">
            <i class="fa-solid fa-circle-check"></i> Active
            <span class="tab-count">{{ $activeCount }}</span>
        </a>

        <a href="?filter=scheduled"
           class="filter-tab {{ $filter === 'scheduled' ? 'active-tab' : '' }}">
            <i class="fa-solid fa-clock"></i> Scheduled
            <span class="tab-count">{{ $scheduledCount }}</span>
        </a>

        <a href="?filter=expired"
           class="filter-tab {{ $filter === 'expired' ? 'active-tab' : '' }}">
            <i class="fa-solid fa-circle-xmark"></i> Expired
            <span class="tab-count">{{ $expiredCount }}</span>
        </a>

    </div>

    <!-- ======================= -->
    <!-- ADS LISTING             -->
    <!-- ======================= -->

    @if($displayAds->count())

    <div class="row">

    @foreach($displayAds as $ad)

    @php
        $images   = $ad->images ?? [];
        $firstImage = !empty($images[0])
            ? asset('uploads/ads/'.$images[0])
            : 'https://placehold.co/600x800';

        $isPremiumSlider = in_array(
            strtolower($ad->keyword ?? ''),
            ['vvip','premium']
        );

        $keyword = strtolower($ad->keyword ?? 'free');
        $isPaid  = in_array($keyword, ['top','vvip','premium']);

        /* Card status class */
        $adStatus = $ad->ad_status ?? 'active'; // set in controller
        $statusClass = match($adStatus) {
    'expired'   => 'expired-card',
    'scheduled' => 'scheduled-card',
    'free'      => 'active-card', // ya free-card agar alag CSS banana hai
    default     => 'active-card',
};

        /* Slot info */
        $slot = $ad->activeSlot ?? null;
    @endphp

    <div class="col-md-12 col-12 mb-4 main_back bg-light p-2 rounded">
        {{-- SLOT INFO STRIP (outside card, below it) --}}
        @if($slot)
        <div class="slot-strip {{ $adStatus === 'active' ? 'slot-strip-active' : '' }}" style="border-radius:0 0 16px 16px;margin-top:-20px;padding-top:24px;">
            <i class="fa-solid fa-clock"></i>
            <span>Slot:</span>
            <span class="slot-pill">{{ $slot->slot_time }}</span>
            <span>{{ \Carbon\Carbon::parse($slot->start_time)->format('d M, h:i A') }}</span>
            <span>→</span>
            <span>{{ \Carbon\Carbon::parse($slot->end_time)->format('d M, h:i A') }}</span>

            @if($slot->boost > 1)
            <span class="slot-pill">
                <i class="fa-solid fa-rocket"></i> {{ $slot->boost }}× Boost
            </span>
            @endif

            @if($slot->duration > 1)
            <span class="slot-pill">{{ $slot->duration }} Days</span>
            @endif
        </div>
        @endif
        <div class="product-card {{ $statusClass }}
            {{ $keyword === 'vvip'    ? 'vvip-border'    : '' }}
            {{ $keyword === 'premium' ? 'premium-border' : '' }}"
            data-id="{{ $ad->id }}"
            onclick="window.location.href='{{ url('/ad-details/'.$ad->pck) }}'">

            {{-- PREMIUM CROWN BADGE --}}
            @if(in_array($keyword, ['vvip','premium']))
            <div class="premium-badge">
                <i class="fa-solid fa-crown"></i> {{ ucfirst($keyword) }}
            </div>
            @endif

            <div class="row g-0 h-100">

                {{-- IMAGE COL (only for paid ads) --}}
                @if($isPaid)
                <div class="col-4 col-md-3 d-flex p-0">
                    <div class="product-img w-100">

                        @if($isPremiumSlider && count($images) > 1)
                        <div id="adSlider{{ $ad->id }}"
                             class="carousel slide w-100 h-100"
                             data-bs-ride="carousel">
                            <div class="carousel-inner h-100">
                                @foreach($images as $key => $img)
                                <div class="carousel-item h-100 {{ $key == 0 ? 'active' : '' }}">
                                    <img src="{{ asset('uploads/ads/'.$img) }}"
                                         class="d-block w-100 h-100"
                                         style="object-fit:cover;"
                                         alt="{{ $ad->title }}">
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
                </div>
                @endif

                {{-- CONTENT COL --}}
                <div class="{{ $isPaid ? 'col-8 col-md-9' : 'col-12' }} p-0 d-flex flex-column">

                    <div class="product-body flex-grow-1">

                        <div class="badge-premium">
                            {{ $ad->keyword ?? 'Free' }}
                        </div>

                        <div class="title phone_desc">
                            <a href="{{ url('ad/'.$ad->slug) }}"
                               style="color:var(--maincolor);text-decoration:none;"
                               onclick="event.stopPropagation()">
                                {{ Str::limit($ad->title, 40) }}
                            </a>
                        </div>
                        <div class="title deskto_desc">
                            <a href="{{ url('ad/'.$ad->slug) }}"
                               style="color:var(--maincolor);text-decoration:none;"
                               onclick="event.stopPropagation()">
                                {{ Str::limit($ad->title, 60) }}
                            </a>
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

                    {{-- CALL / WHATSAPP (paid only) --}}
                    @if($isPaid)
                    <div class="row mobile-action-row mx-2" onclick="event.stopPropagation()">
                        <div class="d-flex">
                            <a href="tel:{{ $ad->phone_number }}"
                               class="btn-call trackClick"
                               data-id="{{ $ad->id }}" data-type="call"
                               style="position:relative;top:-30px;text-decoration:none;">
                                <button class="btn phone_btn">
                                    <i class="fa-solid fa-phone"></i>
                                    <span class="mobile_v">Call</span>
                                </button>
                            </a>

                            @if(in_array($keyword, ['premium','vvip']))
                            <a href="https://wa.me/{{ $ad->whatsapp_number }}"
                               target="_blank"
                               class="btn-whatsapp trackClick mx-2"
                               data-id="{{ $ad->id }}" data-type="whatsapp"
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

            </div>{{-- /row --}}

        </div>{{-- /product-card --}}



        {{-- AD ACTION BUTTONS --}}
        <div class="row">
    <div class="col-3">

        <div class="card_sus text-center suspendBtn {{ $ad->status === 'suspended' ? 'ab-activate' : 'ab-suspend' }}" id="suspendBtn" data-pck="{{$ad->pck}}"
             data-suspended="{{ $ad->status === 'suspended' ? '1' : '0' }}">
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
                <label>{{ $slot ? 'Re-promote' : 'Promote' }}</label>
            </span>
        </div>
    </a>
    </div>
</div>

    </div>{{-- /col --}}

    @endforeach

    </div>{{-- /row --}}

    @else

    <div class="empty-state">
        <i class="fa-solid fa-rectangle-ad"></i>
        <p>
            @if($filter === 'active')    No active ads right now.
            @elseif($filter === 'scheduled') No scheduled ads.
            @elseif($filter === 'expired')   No expired ads.
            @else                            You haven't posted any ads yet.
            @endif
        </p>
        @if($filter === 'all')
        <a href="{{ url('/dashboard/create-ads') }}" class="btn-post-new mt-4" style="display:inline-flex;">
            <i class="fa-solid fa-plus"></i> Post Your First Ad
        </a>
        @endif
    </div>

    @endif

</div>{{-- /container --}}

<script>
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
function confirmDelete(pck) {
    Swal.fire({
        icon: 'warning',
        title: 'Delete Ad?',
        text: 'This action cannot be undone.',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Delete!'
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
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(() => location.reload(), 1600);
            } else {
                Swal.fire({ icon: 'error', title: 'Failed', text: r.message });
            }
        });
    });
}
document.querySelectorAll('.suspendBtn').forEach(function(button){

    button.addEventListener('click', function () {

        let pck = this.dataset.pck;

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

                    Swal.fire({
                        icon: 'success',
                        title: 'Suspended',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    setTimeout(() => location.reload(), 1600);

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: r.message
                    });

                }

            })
            .catch(() => {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong.'
                });

            });

        });

    });

});
</script>
</body>
</html>
