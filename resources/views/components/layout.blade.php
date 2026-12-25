@props(['title', 'description', 'exams', 'livewire' => false, 'bands' => false, 'focus' => false])

{{-- bands: the page has its own full-width sections. focus: a test, with nothing around it that distracts --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth motion-reduce:scroll-auto">
    <head>
        @include('components.meta')

        {{--- --- Styles and scripts ------------------------------------------------------------------------------------}}
        @vite($livewire ? ['resources/css/app.css', 'resources/js/practice.js'] : 'resources/css/app.css')

        @if($livewire)
            @livewireStyles
        @endif
    </head>

    <body class="flex flex-col min-h-screen">
        <a href="#content" class="sr-only focus:not-sr-only focus:p-3">Skip to content</a>

        @include('components.nav')

        <main id="content" class="flex-grow {{ $bands ? '' : 'band pt-5 pb-14 md:pt-8 md:pb-20' }}">
            {{ $slot }}
        </main>

        @include('components.footer')

        @if($livewire)
            @livewireScripts
        @endif
    </body>
</html>
