{{-- ======================= NAVBAR ======================= --}}
@php
    $siteName = $globalSiteSetting->site_name ?? 'Dalal Adda';
    $logoUrl  = $globalSiteSetting->logo_url ?? asset('img/logoss.png');
@endphp

<header class="dh" id="siteHeader">
    <div class="container dh-row">

        <a href="{{ url('/') }}" class="dh-logo">
            <img src="{{ $logoUrl }}" alt="{{ $siteName }}">
        </a>

        {{-- One search form for desktop and mobile. Modal opens only from the Advance button --}}
        <form action="{{ url('/search') }}" method="GET" class="dh-search" role="search">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search ads, city or category..."
                   aria-label="Search ads" autocomplete="off">
            <button type="button" class="dh-adv" data-bs-toggle="modal" data-bs-target="#searchModal"
                    aria-label="Advance search">
                <i class="fa-solid fa-sliders"></i> <span>Advance</span>
            </button>
        </form>

        <nav class="dh-actions" aria-label="Account">
            @guest
                <a href="{{ url('register') }}" class="dh-post"><i class="fa-solid fa-plus"></i> Post Ad</a>
                <a href="{{ url('login') }}" class="dh-login" aria-label="Login">
                    <i class="fa-regular fa-user"></i> <span>Login</span>
                </a>
            @endguest

            @auth
                @php
                    $parts    = preg_split('/\s+/', trim(auth()->user()->name));
                    $initials = mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
                @endphp

                <a href="{{ url('dashboard/create-ads') }}" class="dh-post"><i class="fa-solid fa-plus"></i> Post Ad</a>

                <div class="dropdown">
                    <button class="dh-avatar" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                        @if(auth()->user()->profile_photo)
                            <img src="{{ asset('uploads/profile/'.auth()->user()->profile_photo) }}" alt="{{ auth()->user()->name }}">
                        @else
                            {{ $initials }}
                        @endif
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end dh-menu">
                        <li class="dh-who">{{ auth()->user()->name }}</li>
                        <li><a class="dropdown-item" href="{{ url('dashboard') }}"><i class="fa-solid fa-table-columns"></i> Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ url('my-profile/'.auth()->user()->slug) }}"><i class="fa-solid fa-user"></i> My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="{{ url('logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                    </ul>
                </div>
            @endauth
        </nav>
    </div>
</header>
{{-- Keeps page content from hiding under the fixed header --}}
<div id="siteHeaderSpace" class="dh-space" aria-hidden="true"></div>

<style>
.dh{position:fixed;top:0;left:0;right:0;z-index:1030;background:rgba(255,255,255,.92);backdrop-filter:blur(12px);
    border-bottom:1px solid #f1f2f6;transition:box-shadow .25s}
.dh.is-scrolled{box-shadow:0 8px 28px rgba(17,24,39,.09)}
.dh-space{height:77px}
.dh-row{display:flex;align-items:center;gap:24px;min-height:76px}
.dh-logo{flex:0 0 auto}
.dh-logo img{width:145px;max-height:56px;object-fit:contain;display:block}

.dh-search{flex:1;max-width:640px;margin:0 auto;display:flex;align-items:center;gap:6px;height:52px;
    padding:0 5px 0 20px;background:#f6f7f9;border:2px solid transparent;border-radius:50px;transition:.2s}
.dh-search:focus-within{background:#fff;border-color:#ff2e88;box-shadow:0 0 0 4px rgba(255,46,136,.12)}
.dh-search > i{color:#9ca3af}
.dh-search input{flex:1;min-width:0;border:0;background:transparent;outline:0;padding:0 8px;font-size:15px;color:#111827}
.dh-adv,.dh-go{border:0;border-radius:50px;height:40px;font-size:13px;font-weight:700;white-space:nowrap}
.dh-adv{background:transparent;color:#4b5563;padding:0 12px}
.dh-adv:hover{background:#fff0f7;color:#ff2e88}
.dh-go{background:#111827;color:#fff;padding:0 22px}
.dh-go:hover{background:#ff2e88}

.dh-actions{display:flex;align-items:center;gap:10px;flex:0 0 auto}
.dh-post,.dh-login{display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:50px;
    font-size:14px;font-weight:700;text-decoration:none;white-space:nowrap;transition:.2s}
.dh-post{background:linear-gradient(45deg,#ff2e88,#ff66b2);color:#fff;box-shadow:0 8px 18px rgba(255,46,136,.3)}
.dh-post:hover{color:#fff;transform:translateY(-2px)}
.dh-login{border:1px solid #e5e7eb;color:#111827;background:#fff}
.dh-login:hover{border-color:#ff2e88;color:#ff2e88}

.dh-avatar{width:44px;height:44px;border-radius:50%;border:2px solid #ff2e88;padding:2px;background:#fff;
    font-size:14px;font-weight:800;color:#ff2e88;overflow:hidden}
.dh-avatar img{width:100%;height:100%;border-radius:50%;object-fit:cover;display:block}
.dh-menu{min-width:230px;margin-top:12px!important;border:0!important;border-radius:18px!important;padding:8px;
    box-shadow:0 20px 45px rgba(17,24,39,.15)}
.dh-menu .dh-who{padding:8px 14px;font-weight:800;border-bottom:1px solid #f1f2f6;margin-bottom:6px}
.dh-menu .dropdown-item{border-radius:12px;padding:10px 14px;font-weight:600;font-size:14px}
.dh-menu .dropdown-item i{width:22px}
.dh-menu .dropdown-item:hover{background:#fff0f7;color:#ff2e88}

@media (max-width:991px){
    .dh-space{height:125px}
    .dh-row{flex-wrap:wrap;gap:10px;padding-top:10px;padding-bottom:10px;min-height:0}
    .dh-actions{margin-left:auto}
    .dh-search{order:3;flex:1 0 100%;max-width:none;height:48px;padding-left:16px}
    .dh-go{display:none}
    .dh-adv{background:#fff0f7;color:#ff2e88;height:36px}
    .dh-adv span{display:none}
}
@media (max-width:420px){
    .dh-logo img{width:112px}
    .dh-post,.dh-login{height:40px;padding:0 14px;font-size:13px}
    .dh-login span{display:none}
}
</style>

{{-- Purani page styles (category, hero, product card): doosre pages inhe use kar sakte hain --}}
<style>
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

}
</style>

<script>
(function () {
    var header = document.getElementById('siteHeader');
    var space = document.getElementById('siteHeaderSpace');
    function fit() { space.style.height = header.offsetHeight + 'px'; }
    window.addEventListener('resize', fit);
    window.addEventListener('load', fit);
    fit();
    function onScroll() { header.classList.toggle('is-scrolled', window.scrollY > 8); }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();
</script>
