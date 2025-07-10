<html lang="{{ app()->getLocale() }}">
    <head>
        {{--- --- Meta Data -----------------------------------------------------------------------------------------}}
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="author" content="RBT Practice Exam - {{ config('app.url') }}">
        <meta name="keywords" content="rbt, practice, exam, questions, answers, quiz, test, certification, resources, study, guide">
        <meta name="description" content="">

        <meta property="og:title" content="RBT Practice Exam">
        <meta property="og:description" content="">
        <meta property="og:url" content="{{ url()->full() }}">
        <meta property="og:type" content="website">

        <link rel="canonical" href="{{ url()->full() }}">

        <link rel="icon" href="{{ asset('images/world.svg') }}" type="image/x-icon">

        {{-- --- Title ----------------------------------------------------------------------------------------------}}
        <title>RBT Practice Exam</title>

        {{--- --- Styles --------------------------------------------------------------------------------------------}}
        @vite('resources/css/app.css')

        @livewireStyles
    </head>

    <body class="flex flex-col min-h-screen">
        @include('components.nav')

        @include('components.navigation-bar')

        <main class="flex flex-col flex-grow max-w-screen-2xl mx-auto px-5 py-10 md:px-16">
            <h1 class="text-4xl font-medium"> {{ $exam->title }} </h1>

            <h2 class="text-lg text-gray-700 mt-8"> {{ $exam->description }}</h2>

            <livewire:questions :exam="$exam" />
        </main>

        @include('components.footer')

        @livewireScripts
    </body>
</html>
