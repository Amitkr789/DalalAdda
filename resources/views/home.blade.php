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
}/* ===================== IMPORTANT NOTICE MODAL ===================== */
.notice-modal-content{
    border:none;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(255,46,136,0.25);
}
.notice-icon{
    width:64px;
    height:64px;
    margin:0 auto 15px;
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    color:#fff;
    box-shadow:0 8px 20px rgba(255,46,136,0.3);
}
.notice-title{
    font-family:'Playfair Display', serif;
    font-weight:700;
    color:#111827;
    margin-bottom:15px;
    font-size:22px;
}
.notice-text{
    font-size:14px;
    color:#555;
    line-height:1.7;
    margin-bottom:10px;
    text-align:left;
}
.notice-lang-btn{
    background:#fff0f7;
    color:#ff2e88;
    border:2px solid #ffd6e8;
    border-radius:50px;
    padding:8px 20px;
    font-size:13px;
    font-weight:600;
    transition:.3s;
}
.notice-lang-btn:hover{
    background:#ff2e88;
    color:#fff;
    border-color:#ff2e88;
}
.notice-ok-btn{
    background:linear-gradient(45deg,#ff2e88,#ff66b2);
    color:#fff !important;
    border:none;
    border-radius:50px;
    padding:12px;
    font-weight:700;
    font-size:15px;
    box-shadow:0 8px 20px rgba(255,46,136,0.3);
    transition:.3s;
}
.notice-ok-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(255,46,136,0.4);
    color:#fff;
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

/* ===================== BLOG (homepage list preview) ===================== */
.blog-directory{ margin-top:10px; }
.blog-directory .directory-header{
    display:flex; justify-content:space-between; align-items:center;
    margin-bottom:18px; flex-wrap:wrap; gap:10px;
}
.blog-directory .directory-header h2{
    font-size:26px; margin:0; font-weight:700;
}
.blog-directory .directory-header p{
    color:#8a8a8a; font-size:14px; margin:4px 0 0;
}
.blog-home-list{ display:flex; flex-direction:column; gap:14px; margin-bottom:22px; }

.blog-home-row{
    display:flex; gap:18px; text-decoration:none; color:#111827;
    background:#fff; border:1px solid #e5e5e5; border-radius:14px;
    padding:12px; transition:.2s ease;
}
.blog-home-row:hover{
    border-color:var(--maincolor);
    box-shadow:0 8px 22px rgba(0,0,0,.06);
    transform:translateY(-2px);
    color:#111827;
}

.blog-home-img{ flex:0 0 190px; width:190px; aspect-ratio:4/3; border-radius:10px; overflow:hidden; background:#f7f7f7; }
.blog-home-img img{ width:100%; height:100%; object-fit:cover; display:block; transition:.3s; }
.blog-home-row:hover .blog-home-img img{ transform:scale(1.04); }
.blog-home-img-empty{ width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#bbb; font-size:26px; }

.blog-home-body{ flex:1; min-width:0; display:flex; flex-direction:column; justify-content:center; padding:2px 4px; }
.blog-home-cat{
    font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.05em;
    color:var(--maincolor); margin-bottom:6px;
}
.blog-home-title{
    font-size:17px; font-weight:700; line-height:1.35; margin:0 0 6px; color:#111827;
}
.blog-home-excerpt{
    font-size:13.5px; color:#666; line-height:1.55; margin:0 0 10px;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
}
.blog-home-meta{ display:flex; gap:14px; font-size:12px; color:#999; flex-wrap:wrap; }
.blog-home-meta span{ display:inline-flex; align-items:center; gap:5px; }

.blog-empty-home{
    text-align:center; padding:40px 20px; border:1px dashed #e0e0e0; border-radius:14px; color:#999;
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

    /* blog list -> stack on mobile */
    .blog-home-row{ flex-direction:column; }
    .blog-home-img{ width:100%; flex-basis:auto; aspect-ratio:16/9; }
    .blog-home-title{ font-size:15.5px; }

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

<!-- ===================== BLOG (just below "Browse by city") ===================== -->
<section class="container blog-directory">

    <div class="directory-header">
        <div>
            <h2>From the <strong>Blog</strong></h2>
            <p>Guides, tips and updates from our team.</p>
        </div>
    </div>

    @if($blogPosts->count())
        <div class="blog-home-list">
            @foreach($blogPosts as $post)
            <a href="{{ url('/blog/'.$post->slug) }}" class="blog-home-row">
                <div class="blog-home-img">
                    @if($post->featured_image)
                        <img src="{{ $post->featured_image }}"
                             alt="{{ $post->featured_image_alt ?: $post->title }}"
                             loading="lazy"
                             width="{{ $post->featured_image_width }}"
                             height="{{ $post->featured_image_height }}">
                    @else
                        <div class="blog-home-img-empty"><i class="fa-regular fa-newspaper"></i></div>
                    @endif
                </div>

                <div class="blog-home-body">
                    @if($post->category)
                        <span class="blog-home-cat">{{ $post->category->name }}</span>
                    @endif

                    <h3 class="blog-home-title">{{ Str::limit($post->title, 70) }}</h3>

                    <p class="blog-home-excerpt">
                        {{ Str::limit($post->excerpt ?: strip_tags($post->content), 120) }}
                    </p>

                    <div class="blog-home-meta">
                        <span><i class="fa-regular fa-calendar"></i> {{ optional($post->published_at)->format('d M Y') }}</span>
                        <span><i class="fa-regular fa-clock"></i> {{ $post->reading_time_minutes }} min read</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <a href="/blog"><button class="viewall">VIEW ALL</button></a>
    @else
        <div class="blog-empty-home">
            <i class="fa-regular fa-newspaper" style="font-size:26px;display:block;margin-bottom:8px;"></i>
            No blog posts published yet.
        </div>
    @endif

</section>
<!-- IMPORTANT NOTICE MODAL -->
<div class="modal fade" id="importantNoticeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content notice-modal-content">
      <div class="modal-body text-center p-4">

        <div class="notice-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <!-- ENGLISH -->
        <div id="noticeEnglish">
            <h4 class="notice-title">Important Notice</h4>
            <p class="notice-text">
                As per <strong>dalaladda.com's</strong> policy, please do not make any <strong>advance payment</strong> to anyone while viewing or contacting any Ad.
            </p>
            <p class="notice-text">
                If you make a payment against this policy, you will be solely responsible for it.
            </p>
        </div>

        <!-- HINDI -->
        <div id="noticeHindi" style="display:none;">
            <h4 class="notice-title">महत्वपूर्ण सूचना</h4>
            <p class="notice-text">
                <strong>dalaladda.com</strong> की नीति के अनुसार, किसी भी विज्ञापन (Ads) को देखने या संपर्क करने पर किसी को भी <strong>अग्रिम भुगतान (Advance Payment)</strong> न करें।
            </p>
            <p class="notice-text">
                यदि आप नीति के खिलाफ जाकर कोई भुगतान करते हैं, तो इसके लिए आप स्वयं जिम्मेदार होंगे।
            </p>
        </div>

        <button type="button" class="btn notice-lang-btn mb-3" id="noticeLangToggle">
            <i class="fa-solid fa-language"></i> हिंदी में पढ़ें
        </button>

        <button type="button" class="btn notice-ok-btn w-100" id="noticeOkBtn">
            I Agree / समझ गया
        </button>

      </div>
    </div>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

    // FIRST VISIT CHECK
    if (!localStorage.getItem('dalaladda_notice_seen')) {

        var noticeModal = new bootstrap.Modal(
            document.getElementById('importantNoticeModal')
        );
        noticeModal.show();
    }

    // LANGUAGE TOGGLE
    document.getElementById('noticeLangToggle').addEventListener('click', function () {

        let eng = document.getElementById('noticeEnglish');
        let hin = document.getElementById('noticeHindi');

        if (eng.style.display === 'none') {
            eng.style.display = 'block';
            hin.style.display = 'none';
            this.innerHTML = '<i class="fa-solid fa-language"></i> हिंदी में पढ़ें';
        } else {
            eng.style.display = 'none';
            hin.style.display = 'block';
            this.innerHTML = '<i class="fa-solid fa-language"></i> Read in English';
        }
    });

    // OK / AGREE CLICK — save so it never shows again
    document.getElementById('noticeOkBtn').addEventListener('click', function () {

        localStorage.setItem('dalaladda_notice_seen', '1');

        let modalEl = document.getElementById('importantNoticeModal');
        let modalInstance = bootstrap.Modal.getInstance(modalEl);
        modalInstance.hide();
    });

});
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
