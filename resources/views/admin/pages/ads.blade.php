@extends('admin.layouts.app')

@section('title', $category->name.' Ads')

@section('content')

<div class="pc-container">

<div class="pc-content">

<div class="card border-0 shadow-sm">

<div class="card-body">

<div class="d-flex align-items-center mb-4">

<img src="{{ asset('uploads/categories/'.$category->image) }}"
     width="80"
     height="80"
     class="me-3"
     style="
        border-radius:15px;
        object-fit:cover;
     ">

<div>

<h3 class="mb-1">
    {{ $category->name }}
</h3>

<p class="text-muted mb-0">

    Total Listings:
    {{ $ads->count() }}

</p>

</div>

</div>

<div class="row g-4">

@foreach($ads as $ad)

<div class="col-lg-4">

<div class="card border-0 shadow-sm h-100">

@if($ad->images && count($ad->images))

<img src="{{ asset('uploads/ads/'.$ad->images[0]) }}"
     class="card-img-top"
     style="
        height:250px;
        object-fit:cover;
     ">

@endif

<div class="card-body">

<h5 class="fw-bold">

    {{ $ad->title }}

</h5>

<p class="text-muted small">

{{ Str::limit($ad->description,100) }}

</p>

<div class="mb-3">

<span class="badge bg-primary">

{{ $ad->keyword }}

</span>

</div>

<div class="d-flex justify-content-between">

<span>

<i class="ti ti-user"></i>

{{ $ad->user->name ?? 'N/A' }}

</span>

<span>

<i class="ti ti-phone"></i>

{{ $ad->phone_number }}

</span>

</div>

</div>

</div>

</div>

@endforeach

</div>

</div>

</div>

</div>

</div>

@endsection