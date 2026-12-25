<html lang="{{ app()->getLocale() }}">
    <head>
        @include('components.meta', [
            'title' => $exam->title . ' | RBT Practice Exam',
            'description' => Str::limit(Str::squish($exam->description ?? ''), 155) ?: 'Take the free ' . $exam->title . ' practice test for the RBT exam, with instant scoring and explanations.',
        ])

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

            @if($exam->questions()->exists())
                @if($exam->duration_minutes)
                    <livewire:mock-exam :exam="$exam" />
                @else
                    <livewire:questions :exam="$exam" />
                @endif
            @else
                <p class="mt-8 text-lg text-gray-700">Questions for this practice test are coming soon.</p>

                <a href="{{ route('home') }}" class="mt-8 block bg-blue-500 rounded-full px-4 p-2 max-w-max text-white">
                    Main menu
                </a>
            @endif
        </main>

        @include('components.footer')

        @livewireScripts
    </body>
</html>
