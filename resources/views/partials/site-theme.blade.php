{{-- Ise apne main layout ke <head> me, existing CSS ke BAAD include karo,
     taaki brand colors/fonts baaki styles ko override kar sakein.
     Usage:  @include('partials.site-theme')  --}}

@php
    $__ss = $globalSiteSetting ?? \App\Models\SiteSetting::current();
    $__fonts = collect([$__ss->heading_font, $__ss->body_font])->filter()->unique();
@endphp

@if($__fonts->isNotEmpty())
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?{{ $__fonts->map(fn($f) => 'family=' . str_replace(' ', '+', $f) . ':wght@400;500;600;700')->implode('&') }}&display=swap">
@endif

@if($__ss->favicon_url)
<link rel="icon" type="image/png" href="{{ $__ss->favicon_url }}">
@endif

<style>
    :root{
        --maincolor: {{ $__ss->primary_color ?? '#ff2e88' }};
        --primary: {{ $__ss->primary_color ?? '#ff2e88' }};
        --brand-secondary: {{ $__ss->secondary_color ?? '#1B1D24' }};
        --brand-accent: {{ $__ss->accent_color ?? '#FF5A36' }};
        --font-heading: '{{ $__ss->heading_font ?? 'Space Grotesk' }}', sans-serif;
        --font-body: '{{ $__ss->body_font ?? 'Inter' }}', sans-serif;
        --pink: {{ $__ss->primary_color ?? '#ff2e88' }};
       --pink-gradient: linear-gradient(
    45deg,
    {{ $__ss->primary_color ?? '#ff2e88' }},
    color-mix(in srgb, {{ $__ss->primary_color ?? '#ff2e88' }} 10%, white)
);
          /* Main color ka light version */
    --pink-light: color-mix(
        in srgb,
        {{ $__ss->primary_color ?? '#ff2e88' }} 10%,
        white
    );
    --pink-shadow: color-mix(
    in srgb,
    {{ $__ss->primary_color ?? '#ff2e88' }} 18%,
    transparent
);
    }
    body{ font-family: var(--font-body) !important; }
    h1,h2,h3,h4,h5,h6{ font-family: var(--font-heading) !important;}
    button{
        background: var(--maincolor) !important;
        color:white !important;
    }
</style>