{{--- --- Meta Data ---------------------------------------------------------------------------------------------------}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta name="author" content="{{ config('site.name') }} - {{ config('app.url') }}">
<meta name="keywords" content="rbt, practice, exam, questions, answers, quiz, test, certification, resources, study, guide">
<meta name="description" content="{{ $description }}">

<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">

<meta property="og:site_name" content="{{ config('site.name') }}">
<meta name="theme-color" content="#ffffff">

<link rel="canonical" href="{{ url()->current() }}">

<link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">

{{--- --- Title -------------------------------------------------------------------------------------------------------}}
<title>{{ $title }}</title>
