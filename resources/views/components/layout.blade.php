@props(['title', 'description', 'exams', 'livewire' => false, 'bands' => false])

{{-- bands: the page has its own full-width sections --}}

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

    <body class="flex flex-col min-h-screen bg-white text-ink">
        <a href="#content" class="sr-only focus:not-sr-only focus:p-3">Skip to content</a>

        @include('components.nav')

        <main id="content" class="flex-grow {{ $bands ? '' : 'band py-6 md:py-10' }}">
            {{ $slot }}
        </main>

        @include('components.footer')

        @if($livewire)
            @livewireScripts
        @endif
    </body>
</html>
