@extends('layouts.app')

@section('title','All Categories')

@section('content')
<style>

    .category-box{
    border:1px solid #e3e3e3;
    border-radius:6px;
    background:#fff;
    padding:15px;
    min-height:260px;
}

.category-head{
    background:#eef1f4;
    border-radius:6px;
    padding:10px 15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.category-head span{
    font-size:16px;
    font-weight:600;
    color:#24589a;
}

.category-head i:first-child{
    font-size:18px;
    margin-right:8px;
}

.subcategory-list{
    list-style:none;
    padding:0;
    margin:0;
}

.subcategory-list li{
    margin-bottom:10px;
}

.subcategory-list li::before{
    content:"–";
    color:#999;
    margin-right:8px;
}

.subcategory-list a{
    text-decoration:none;
    color:#24589a;
    font-size:13px;
}

.subcategory-list a:hover{
    color:var(--maincolor);
}

.view-more{
    display:inline-block;
    margin-top:10px;
    text-decoration:none;
    color:#24589a;
    font-weight:500;
}

.view-more:hover{
    color:var(--maincolor);
}

@media(max-width:768px){

    .category-box{
        min-height:auto;
    }

}
.category-arrow{
    transition:.3s;
}

.category-arrow.rotate{
    transform:rotate(180deg);
}
.category-head a{
    text-decoration: none;
}
</style>
<div class="container py-4">

    <div class="card shadow-sm">

        <div class="card-header fw-bold">
            List of Categories and Sub-categories
        </div>

        <div class="card-body">

            <div class="row">

                @foreach($categories as $cat)

                <div class="col-md-4 mb-3">

                   <div class="category-box">

    {{-- Header --}}
    <div class="category-head"
         data-bs-toggle="collapse"
         data-bs-target="#cat{{ $cat->id }}"
         style="cursor:pointer;">

        <div>
            <i class="{{ $cat->icon }}"
               style="color:{{ $cat->icon_color ?? '#24589a' }}"></i>

             <a href="{{ url('category/'.$cat->slug) }}"
               class="category-link"><span>{{ $cat->name }}</span></a>
        </div>

        <i class="fa-solid fa-angle-down category-arrow"></i>

    </div>

    {{-- Category Open/Close --}}
    <div class="collapse show"
         id="cat{{ $cat->id }}">

        {{-- First 5 --}}
        <ul class="subcategory-list">

            @foreach($cat->subcategories->take(5) as $sub)

            <li>
                <a href="{{ url('category/'.$cat->slug.'/'.$sub->slug) }}">
                    {{ $sub->name }}
                </a>
            </li>

            @endforeach

        </ul>

        {{-- Extra Subcategories --}}
        @if($cat->subcategories->count() > 5)

        <div class="collapse"
             id="moreSub{{ $cat->id }}">

            <ul class="subcategory-list">

                @foreach($cat->subcategories->skip(5) as $sub)

                <li>
                    <a href="{{ url('category/'.$cat->slug.'/'.$sub->slug) }}">
                        {{ $sub->name }}
                    </a>
                </li>

                @endforeach

            </ul>

        </div>

        <a href="#moreSub{{ $cat->id }}"
           class="view-more toggleMore"
           data-bs-toggle="collapse"
           data-bs-target="#moreSub{{ $cat->id }}"
           data-more="View More ({{ $cat->subcategories->count() - 5 }})"
           data-less="View Less" style="font-size:13px;">

            View More ({{ $cat->subcategories->count() - 5 }})

        </a>

        @endif

    </div>

</div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    // Category Arrow
    document.querySelectorAll('[id^="cat"]').forEach(function(el){

        el.addEventListener('shown.bs.collapse', function(){

            const header = document.querySelector(
                '[data-bs-target="#' + this.id + '"]'
            );

            if(header){
                header.querySelector('.category-arrow')
                    ?.classList.add('rotate');
            }
        });

        el.addEventListener('hidden.bs.collapse', function(){

            const header = document.querySelector(
                '[data-bs-target="#' + this.id + '"]'
            );

            if(header){
                header.querySelector('.category-arrow')
                    ?.classList.remove('rotate');
            }
        });

    });

    // View More / Less
    document.querySelectorAll('.toggleMore').forEach(function(btn){

        const target = document.querySelector(
            btn.dataset.bsTarget
        );

        target.addEventListener('shown.bs.collapse', function(){
            btn.innerText = btn.dataset.less;
        });

        target.addEventListener('hidden.bs.collapse', function(){
            btn.innerText = btn.dataset.more;
        });

    });

});
</script>

@endsection
