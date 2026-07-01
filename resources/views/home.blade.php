@extends('layouts.app')
@section('title', 'Dalal Adda | No.#1 Leading Business & Service Directory')

@section('content')

<br>
<style>
    .city-category-box{
    background:#fff;
    border-radius:20px;
    padding:35px;
    margin-bottom:25px;
}

.category-title{
    text-align:center;
    font-size:34px;
    color:;
    margin-bottom:30px;
}

.city-list{
    display:flex;
    gap:15px;
    justify-content:center;
    flex-wrap:wrap;
}

.city-btn{
    border:1px solid var(--maincolor);
    padding:12px 24px;
    border-radius:50px;
    text-decoration:none;
    color:var(--maincolor);
    transition:0.3s;
    background:white;
}

.city-btn:hover{
    background:var(--maincolor);
    color:white !important;
}
.category-section{
    border:1px solid #dcdcdc;
    background:#f7f7f7;
    padding:10px;
}

.category-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

.category-header h3{
    font-size:20px;
    margin:0;
    font-weight:400;
}

.category-header strong{
    font-weight:700;
}

.category-header a{
    text-decoration:none;
    color:#999;
    font-size:14px;
    font-weight:600;
}

.category-item_home{
     width:100%;          /* IMPORTANT */
    height:140px;
    background:#fff;
    border:1px solid #e5e5e5;
    border-radius:5px;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;

    overflow:hidden;     /* IMPORTANT */
    box-sizing:border-box;
}

.category-item_home:hover{
    border-color:#cfcfcf;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

.cat-icon{
    font-size:58px;
    margin-bottom:15px;
}

.cat-title{
    width:100%;
    padding:0 10px;
    font-size:16px;
    font-weight:600;
    line-height:1.3;
    /*color: #ff2e88 !important;*/
    white-space:normal;
    word-break:break-word;
    margin-top: -20px;
}

.category-link{
    text-decoration:none;
}.mobile-action-row{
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
</style>
<section class="py-5">

<div class="container">
   <div class="category-section">

    <div class="category-header">
        <h3>Browse by <strong>Category</strong></h3>

        <a href="/all-categories">
            VIEW MORE <i class="fa-solid fa-bars"></i>
        </a>
    </div>

    <div class="row g-2">

        @foreach($categories as $cat)

        <div class="col-6 col-md-4 col-lg-2">

            <a href="{{ url('category/'.$cat->slug) }}"
               class="category-link">

                <div class="category-item_home">

                    <div class="cat-icon">
                        <i class="{{ $cat->icon }}"
                           style="color:{{ $cat->icon_color ?? '#4e67c8' }}"></i>
                    </div>

                    <div class="cat-title" style="color:{{ $cat->icon_color ?? '#4e67c8' }}">
                        {{ $cat->name }}
                    </div>

                </div>

            </a>

        </div>

        @endforeach

    </div>

</div>
</div>
<br><br>
<section class="container">
    <center><h1>Featured Premium Ads</h1>
    <p>Discover exclusive profiles and high-priority listings updated daily.</p></center>
    <div class="row">
        @foreach($featuredAds as $item)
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
        {{ strtolower($item->keyword) == 'vvip' 
        ? 'vvip-border' 
        : (strtolower($item->keyword) == 'premium' 
            ? 'premium-border' 
            : '') }}"
        data-id="{{ $item->id }}"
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

        <div id="adSlider{{ $item->id }}"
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

  <a href="premium-ads"><button class="viewall">
        VIEW ALL
    </button></a>
    </div>
</section>

<section class="container city-directory">

    <div class="directory-header">

        <h2>

           Browse by city

            <span class="total-count">
               {{ $cities->sum('count') }}
            </span>

        </h2>

        <input type="text"
               id="citySearch"
               class="city-search form-control"
               placeholder="Search city...">

    </div>

    <div class="row g-3" id="cityGrid">

       @foreach($cities as $city)
<div class="col-lg-3 col-md-4 col-6 city-item">
    <a href="/locations/{{ $city['slug'] }}"
       class="city-link">
        <span class="city-name">
           {{ $city['name'] }} 
        </span>
        <span class="city-badge">
            {{ $city['count'] }}
        </span>
    </a>
</div>
@endforeach
    </div>
 <a href="/locations"><button class="viewall">
        VIEW ALL
    </button></a>
</section>
<script>
document
.getElementById('citySearch')
.addEventListener('keyup', function(){

    let value =
        this.value.toLowerCase();

    document
    .querySelectorAll('.city-item')
    .forEach(function(item){

        let text =
            item.innerText.toLowerCase();

        item.style.display =
            text.includes(value)
            ? ''
            : 'none';
    });

});
</script>
@endsection