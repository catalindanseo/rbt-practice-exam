@props(['title', 'description', 'exams', 'livewire' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth motion-reduce:scroll-auto">
    <head>
        @include('components.meta')

        {{--- --- Styles --------------------------------------------------------------------------------------------}}
        @vite('resources/css/app.css')

        @if($livewire)
            @livewireStyles
        @endif
    </head>

    <body class="flex flex-col min-h-screen bg-white text-gray-900">
        <a href="#content" class="sr-only focus:not-sr-only focus:p-3">Skip to content</a>

        @include('components.nav')

        <main id="content" class="flex-grow w-full max-w-6xl mx-auto px-4 py-6 md:px-8 md:py-10">
            {{ $slot }}
        </main>

        @include('components.footer')

        @if($livewire)
            @livewireScripts
        @endif
    </body>
</html>
