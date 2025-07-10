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
    </head>

    <body class="flex flex-col min-h-screen">
        @include('components.nav')

        @include('components.navigation-bar')

        <main class="flex flex-col flex-grow max-w-screen-2xl mx-auto py-8 px-5 md:px-16 md:py-10">
            <h1 class="text-4xl text-gray-900">About Us</h1>

            <h2 class="mt-10 text-xl text-gray-700">
                This is a free website that is dedicated to RBT test prep. We provide online practice questions that can be used to study for the Registered Behavior Technician certification exam. We are not affiliated with, or endorsed by, the Behavior Analyst Certification Board, Inc.® (BACB®)
            </h2>

            <h2 class="mt-8 text-xl text-gray-700">
                Our free practice tests focus on the important topics and skills that behavior technicians must know in order to pass their exam. The questions are scored instantly, and thorough explanations are provided for each of the answers.
            </h2>

            <h2 class="mt-8 text-xl text-gray-700">
                If you have any suggestions for improving our RBT test prep resources, please contact us. Thanks for visiting our website and good luck with your exam!
            </h2>
        </main>

        @include('components.footer')
    </body>
</html>
