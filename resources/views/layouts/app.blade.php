<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title')</title>
	<meta name="description"
content="@yield('meta_description', 'Buy, sell and discover classified ads across India on Dalal Adda.')">
	<meta name="keywords" content="@yield('meta_keywords','classified ads, free ads, India classifieds, Dalal Adda')">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
	<link rel="stylesheet" type="text/css" href="{{ asset('css/main.css') }}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<link rel="icon" type="image/png" href="{{ asset('img/favicon.jpeg') }}">
    	<link rel="canonical" href="{{ url()->current() }}">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('partials.site-theme')
	<style>
		/* =====================================
BREADCRUMB
===================================== */
/* =====================================
GLOBAL BREADCRUMB
===================================== */

.global-breadcrumb{

    background:#fff;

    padding:14px 20px;

    border-radius:14px;

    display:flex;

    align-items:center;

    flex-wrap:wrap;

    gap:8px;

    margin-bottom:20px;
    font-size: 13px;

}

.global-breadcrumb a{

    text-decoration:none;

    color:var(--brand-accent);

    font-weight:600;

    transition:0.3s;

}

.global-breadcrumb a:hover{

    color:#111;

}

.global-breadcrumb .separator{

    color:#999;

}
	</style>
</head>
<body>
<section>
@include('partials.header')
</section>
{{-- =====================================
GLOBAL BREADCRUMB
===================================== --}}
{{-- =====================================
GLOBAL BREADCRUMB
===================================== --}}
@if(Request::segment(1) && Request::segment(1) !== 'make-payment')
    @php
        $segments = Request::segments();
        $url = url('/');
    @endphp

    <div class="container mt-3">
        <div class="global-breadcrumb">
            <a href="{{ url('/') }}">Home</a>

            @foreach($segments as $segment)

                @php
                    $url .= '/' . $segment;

                    $realName = null;

                    $city = \App\Models\Admin\City::where('slug', $segment)->first();
                    $state = \App\Models\Admin\State::where('slug', $segment)->first();
                    $country = \App\Models\Admin\Country::where('slug', $segment)->first();
                    $cat = \App\Models\Admin\Category::where('slug', $segment)->first();
                    $subcat = \App\Models\Admin\SubCategory::where('slug', $segment)->first();

                    if ($city) {
                        $realName = $city->name;
                    } elseif ($state) {
                        $realName = $state->name;
                    } elseif ($country) {
                        $realName = $country->name;
                    } elseif ($cat) {
                        $realName = $cat->name;
                    } elseif ($subcat) {
                        $realName = $subcat->name;
                    } else {
                        $realName = ucwords(str_replace('-', ' ', $segment));
                    }
                @endphp

                <span class="separator">/</span>

                @if($segment == 'ad')

                    <a href="{{ url('/') }}">Listings</a>

                @elseif($loop->last && Request::segment(1) == 'ad')

                    @php
                        $title = preg_replace('/-[a-zA-Z0-9]{8}$/', '', $segment);
                    @endphp

                    <span>
                        {{ ucwords(str_replace('-', ' ', $title)) }}
                    </span>

                @else

                    <a href="{{ $url }}">{{ $realName }}</a>

                @endif

            @endforeach

        </div>
    </div>
@endif

@yield('content')

@include('partials.footer')

<script>
	$(document).on(
'click',
'.trackClick',
function(){

let ad_id = $(this).data('id');

let type = $(this).data('type');

$.post(

'/track-click',

{
    _token:'{{ csrf_token() }}',

    ad_id:ad_id,

    type:type
});

});

</script>
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>