@props([
    'title',
    'description',
    'exams',
    'livewire' => false,
    'bands' => false, //the page has its own full-width sections
    'focus' => false, //a test, with nothing around it that distracts
    'breadcrumbs' => [], //address by label, without the home page
    'schema' => [], //structured data for the search engines
    'noindex' => false,
])

@use('App\Support\Schema')
@php
    if ($breadcrumbs) {
        $breadcrumbs = ['Home' => route('home'), ...$breadcrumbs];
        $schema[] = Schema::breadcrumbs($breadcrumbs);
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth motion-reduce:scroll-auto">
    <head>
        @include('components.meta')

        {{--- --- Styles and scripts ------------------------------------------------------------------------------------}}
        <link rel="preload" href="{{ Vite::asset('node_modules/@fontsource-variable/plus-jakarta-sans/files/plus-jakarta-sans-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

        @vite($livewire ? ['resources/css/app.css', 'resources/js/practice.js'] : 'resources/css/app.css')

        @if($livewire)
            @livewireStyles
        @endif
    </head>

    <body class="flex flex-col min-h-screen">
        <a href="#content" class="sr-only focus:not-sr-only focus:p-3">Skip to content</a>

        @include('components.nav')

        <main id="content" class="flex-grow {{ $bands ? '' : 'band pt-5 pb-14 md:pt-8 md:pb-20' }}">
            @if($breadcrumbs)
                <nav class="mb-6 text-small print:hidden" aria-label="Breadcrumbs">
                    <ol class="flex flex-wrap gap-x-2">
                        @foreach($breadcrumbs as $label => $url)
                            <li class="flex gap-x-2">
                                @if($loop->last)
                                    <span class="py-1 text-ink-muted" aria-current="page">{{ $label }}</span>
                                @else
                                    <a href="{{ $url }}" class="py-1 font-semibold hover:text-brand">{{ $label }}</a> <span class="py-1 text-ink-muted" aria-hidden="true">/</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            {{ $slot }}
        </main>

        @include('components.footer')

        @if($livewire)
            @livewireScriptConfig
        @endif
    </body>
</html>
