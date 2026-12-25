@use('App\Support\Schema')

{{--- --- Meta Data ---------------------------------------------------------------------------------------------------}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ url()->current() }}">

@if($noindex)
    <meta name="robots" content="noindex">
@endif

@if(config('site.google_verification'))
    <meta name="google-site-verification" content="{{ config('site.google_verification') }}">
@endif

{{--- --- Preview when the page is shared -----------------------------------------------------------------------------}}
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('site.name') }}">
<meta property="og:image" content="{{ asset('images/share.png') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Free RBT practice exam: 85 questions, 90 minutes, every answer explained">
<meta name="twitter:card" content="summary_large_image">

{{--- --- Icons -------------------------------------------------------------------------------------------------------}}
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

{{--- --- Structured data for the search engines ----------------------------------------------------------------------}}
@foreach($schema as $data)
    <script type="application/ld+json">{!! Schema::toJson($data) !!}</script>
@endforeach
