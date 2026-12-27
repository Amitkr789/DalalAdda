{{-- resources/views/partials/home-massage-spa.blade.php --}}
@php
    $spaLink  = url('category/personals/'.($spaCategory->slug ?? 'massage-spa'));
    $spaImage = 'https://burst.shopifycdn.com/photos/candles-stones-and-towels.jpg?width=1000&format=pjpg';
@endphp
<style>
.ms{display:grid;grid-template-columns:1.15fr .85fr;gap:32px;align-items:center;margin:28px 0 18px;padding:44px;border-radius:28px;color:#fff;
    background:radial-gradient(circle at 92% 0%,rgba(255,46,136,.4),transparent 45%),radial-gradient(circle at 8% 100%,rgba(124,58,237,.5),transparent 52%),#131a2a}
.ms h2{font-size:clamp(30px,4.4vw,48px);line-height:1.12;font-weight:800;margin:0 0 14px;color:#fff}
.ms h2 span{color:#ff7ab8}
.ms p{color:#d1d5db;max-width:460px;margin:0 0 24px}
.ms-btn{display:inline-block;border-radius:50px;padding:13px 28px;font-weight:700;color:#fff;background:linear-gradient(45deg,#e91e75,#ff5ca8);text-decoration:none}
.ms-btn:hover{color:#fff;filter:brightness(1.1)}
.ms-safe{display:block;margin-top:16px;font-size:13px}
.ms-art{aspect-ratio:4/3;border-radius:24px;overflow:hidden;border:8px solid #fff;transform:rotate(2deg)}
.ms-art img,.ms-card img{width:100%;height:100%;object-fit:cover;display:block}
.ms-row{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(220px,calc((100% - 48px)/4));gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:12px;margin-bottom:16px}
.ms-card{scroll-snap-align:start;border:1px solid #eceef2;border-radius:18px;overflow:hidden;background:#fff;color:#111827;text-decoration:none}
.ms-card:hover{border-color:#e91e75;color:#111827}
.ms-pic{display:grid;place-items:center;aspect-ratio:4/3;overflow:hidden;background:#fff0f7;color:#e91e75;font-size:34px}
.ms-card strong,.ms-card small{display:block;padding:10px 14px 0}
.ms-card small{color:#6b7280;padding:4px 14px 14px}
@media(max-width:768px){
    .ms{grid-template-columns:1fr;padding:28px 18px;border-radius:20px;text-align:center}
    .ms p{margin-left:auto;margin-right:auto}
    .ms-row{grid-auto-columns:72%}
}
</style>

<section class="ms" id="massage-spa">
    <div>
        <h2>Relax and recharge, <span>massage &amp; spa</span></h2>
        <p>Find spa and wellness services in your city and talk directly to the advertiser.</p>
        <a class="ms-btn" href="{{ $spaLink }}">Explore Massage &amp; Spa</a>
        <span class="ms-safe"><i class="fa-solid fa-shield-halved"></i> Never pay in advance</span>
    </div>
    <div class="ms-art"><img src="{{ $spaImage }}" alt="Candles, stones and folded towels" loading="lazy"></div>
</section>

@if(isset($spaAds) && $spaAds->isNotEmpty())
    <div class="ms-row">
        @foreach($spaAds as $item)
            @php $img = collect($item->images ?? [])->filter()->first(); @endphp
            <a class="ms-card trackClick" href="{{ url('ad/'.$item->slug) }}" data-id="{{ $item->id }}" data-type="connect">
                <span class="ms-pic">
                    @if($img)
                        <img src="{{ asset('uploads/ads/'.$img) }}" alt="" loading="lazy">
                    @else
                        <i class="fa-solid fa-spa" aria-hidden="true"></i>
                    @endif
                </span>
                <strong>{{ Str::limit($item->title, 50) }}</strong>
                <small><i class="fa-solid fa-location-dot"></i> {{ $item->locations[0] ?? 'India' }}</small>
            </a>
        @endforeach
    </div>
@endif
