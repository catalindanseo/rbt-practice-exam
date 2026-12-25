<html lang="{{ app()->getLocale() }}">
    <head>
        @include('components.meta', [
            'title' => $domain->getLabel() . ' Practice Questions | RBT Practice Exam',
            'description' => 'Free RBT practice questions on ' . $domain->getLabel() . ', with instant feedback and explanations.',
        ])

        {{--- --- Styles --------------------------------------------------------------------------------------------}}
        @vite('resources/css/app.css')

        @livewireStyles
    </head>

    <body class="flex flex-col min-h-screen">
        @include('components.nav')

        @include('components.navigation-bar')

        <main class="flex flex-col flex-grow w-full max-w-screen-2xl mx-auto px-5 py-10 md:px-16">
            <h1 class="text-4xl font-medium">{{ $domain->getLabel() }} Practice Questions</h1>

            <p class="text-lg text-gray-700 mt-8">
                {{ $domain->description() }} The official exam has {{ $domain->officialQuestions() }} scored questions from this area.
            </p>

            @if($hasQuestions)
                <livewire:questions :domain="$domain" />
            @else
                <p class="mt-8 text-lg text-gray-700">Questions for this content area are coming soon.</p>
            @endif
        </main>

        @include('components.footer')

        @livewireScripts
    </body>
</html>
