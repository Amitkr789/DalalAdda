@extends('layouts.app')
@section('title', 'Dalal Adda | No.#1 Leading Business & Service Directory')

@section('content')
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
    color: var(--maincolor) !important;
    white-space:normal;
    word-break:break-word;
    margin-top: -20px;
}

.category-link{
    text-decoration:none;
}
</style>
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