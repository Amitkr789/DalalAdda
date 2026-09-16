

<!-- ======================= -->
<!-- NAVBAR -->
<!-- ======================= -->

<div class="container-fluid menubar">

    <div class="row align-items-center">

        <!-- LOGO -->
        <div class="col-lg-2 col-4">

            <a href="/"><img src="{{ $globalSiteSetting->logo_url ?? asset('img/logoss.png') }}" alt="{{ $globalSiteSetting->site_name }}" class="logo"></a>
        </div>

        <!-- SEARCH -->
        <!-- SEARCH -->
<div class="col-lg-7 d-none d-lg-block">

    <form action="{{ url('/search') }}" method="GET" class="search-boxnor">

        <i class="fa-solid fa-magnifying-glass search-icon-btn"
           onclick="this.closest('form').submit()"></i>

        <input type="text"
               name="q"
               value="{{ request('q') }}"
               placeholder="Search profiles, city, category..."
               autocomplete="off">

        <!-- ADVANCE SEARCH — ab modal SIRF isse khulega -->
        <button type="button"
                class="advance-search-btn"
                data-bs-toggle="modal"
                data-bs-target="#searchModal"
                title="Advance Search">
            <i class="fa-solid fa-sliders"></i>
            <span class="d-none d-xl-inline">Advance</span>
        </button>

    </form>

</div>

        <!-- RIGHT -->
        <div class="col-lg-3 col-8">

            <div class="nav-right">

                <div style="">
                    @guest
                    <a href="/register"><button class="post-btn login-btn mx-2"><i class="fa-solid fa-plus"></i> <span class="hiss">POST</span> AD</button></a>
                <a href="/login"><button class="post-btn"><i class="fa-solid fa-user"></i> <span class="hiss">Login</span></button></a>
                @endguest
                @auth

<div class="d-flex">
<div> <a href="/dashboard/create-ads"><button class="post-btn login-btn mx-2"><i class="fa-solid fa-plus"></i> <span class="hiss">POST</span> AD</button></a></div>
<div>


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

            <a class="dropdown-item"
               href="/my-profile/{{ auth()->user()->slug }}">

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

</div></div>
</div>

    @endauth
                </div>

            </div>

        </div>

    </div>

</div>

<!-- MOBILE SEARCH -->
<!-- MOBILE SEARCH -->
<div class="container mt-3 d-lg-none">

    <form action="{{ url('/search') }}" method="GET" class="search-boxnor">

        <i class="fa-solid fa-magnifying-glass search-icon-btn"
           onclick="this.closest('form').submit()"></i>

        <input type="text"
               name="q"
               value="{{ request('q') }}"
               placeholder="Search here..."
               autocomplete="off">

        <button type="button"
                class="advance-search-btn"
                data-bs-toggle="modal"
                data-bs-target="#searchModal"
                title="Advance Search">
            <i class="fa-solid fa-sliders"></i>
        </button>

    </form>

</div>
<style>
/* =========================
PROFILE BUTTON FIX
========================= */

.profile-btn{
    width:50px;
    height:50px;
    border-radius:50% !important;
    border:1px solid #ff2e88 !important;
    padding:0 !important;
    overflow:hidden;
    background:#fff;
    align-items:center;
    justify-content:center;
    transition:0.3s;
    box-shadow:0 4px 12px rgba(255,46,136,0.15);
}

/* HOVER */
.profile-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(255,46,136,0.25);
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
    background:linear-gradient(135deg,#ff4d8d,#ff7aa8);
    color:#fff;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:15px;
    letter-spacing:1px;
    text-transform:uppercase;
}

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
    color:#ff2e88;
    transform:translateX(4px);
}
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
    border-color:#ff2e88;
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
    color:#ff2e88;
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
    color:#ff2e88;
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
    background:#ff2e88;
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

.category-scroll::-webkit-scrollbar{
    display:none;
}

.category-item{
    min-width:max-content;
    background:#fff5f9;
    padding:12px 20px;
    border-radius:50px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.category-item:hover{
    background:#ff2e88;
    color:white;
}

/* ======================= */
/* HERO */
/* ======================= */

.hero{
    background:
    linear-gradient(rgba(255,255,255,0.85),rgba(255,255,255,0.85)),
    url('https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e');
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
}

.product-card:hover{
    transform:translateY(-5px);
}

.product-img{
    position:relative;
}

.product-img img{
    width:100%;
    height:240px;
    object-fit:cover;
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
    color:#ff2e88;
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
    color:#ff2e88;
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

}</style>

<!-- Need to set head section
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-serif="X-UA-Compatible" content="IE=edge">

    <title>DalalAdda | Free Classified Ads - Buy, Sell & Services</title>

    <meta name="description" content="Post free classified ads on DalalAdda. Buy, sell, Services, or rent properties, cars, mobiles, electronics, furniture, and find jobs or local services near you instantly.">

    <meta name="keywords" content="dalaladda, free classified ads, buy sell online, post free ads, property for rent, used cars sale, second hand mobiles, local services, job vacancies, online marketplace india">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <link rel="canonical" href="https://dalaladda.com/">

    <meta property="og:type" content="website">
    <meta property="og:url" content="https://dalaladda.com/">
    <meta property="og:title" content="DalalAdda | Free Classified Ads - Buy, Sell & Rent Near You">
    <meta property="og:description" content="Post free classified ads on DalalAdda. Find local buyers and sellers for properties, cars, electronics, jobs, and services. Fast & secure local marketplace.">
    <meta property="og:image" content="https://dalaladda.com/assets/images/og-main-banner.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="DalalAdda">
    <meta property="og:locale" content="en_US">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://dalaladda.com/">
    <meta name="twitter:title" content="DalalAdda | Free Classified Ads - Buy, Sell & Rent Near You">
    <meta name="twitter:description" content="Looking to buy, sell, or rent? Post your free ad today on DalalAdda and reach thousands of local buyers instantly.">
    <meta name="twitter:image" content="https://dalaladda.com/...............og-main-banner.jpg">

    <link rel="icon" type="image/png" href="https://dalaladda.com/favicon.png">
</head>
-->

