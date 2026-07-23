@extends('layouts.app')

@section('title',$page->meta_title)

@section('meta_description',$page->meta_description)

@section('content')

@if($page->schema_markup)

<script type="application/ld+json">

{!! $page->schema_markup !!}

</script>

@endif

<section class="py-5">

<div class="container">

<h1 class="fw-bold mb-4">

{{ $page->title }}

</h1>

<!-- GALLERY -->

<div class="row mb-4">

@if($page->gallery)

@foreach($page->gallery as $img)

<div class="col-lg-3 mb-3">

<img src="{{ asset('uploads/cms/'.$img) }}"
     class="img-fluid rounded-4"
     style="
        height:220px;
        width:100%;
        object-fit:cover;
     ">

</div>

@endforeach

@endif

</div>

<!-- CONTENT -->

<div>

{!! $page->content !!}

</div>

</div>

</section>

@endsection
