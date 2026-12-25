<html lang="{{ app()->getLocale() }}">
    <head>
        @include('components.meta', [
            'title' => 'Free RBT Flashcards | RBT Practice Exam',
            'description' => 'Study the key terms for the RBT exam with free flashcards for all six content areas. Print them or save them as a PDF.',
        ])

        {{--- --- Styles --------------------------------------------------------------------------------------------}}
        @vite('resources/css/app.css')
    </head>

    <body class="flex flex-col min-h-screen">
        <div class="print:hidden">
            @include('components.nav')

            @include('components.navigation-bar')
        </div>

        <main class="flex-grow w-full max-w-screen-2xl mx-auto px-5 py-10 md:px-16">
            <h1 class="text-4xl font-medium">RBT Flashcards</h1>

            <p class="text-lg text-gray-700 mt-8 print:hidden">
                {{ collect($flashcards)->sum(fn ($cards) => count($cards)) }} key terms for the RBT exam. Say the meaning out loud, then select the card to check it.
            </p>

            <button type="button" id="print-cards" class="mt-6 bg-blue-600 text-white rounded-full px-6 py-2.5 cursor-pointer print:hidden">
                Print or save as PDF
            </button>

            @foreach($flashcards as $domain => $cards)
                <h2 class="mt-10 text-2xl text-gray-900">{{ App\Enums\ExamDomain::from($domain)->getLabel() }}</h2>

                <div class="mt-4 grid items-start gap-3 md:grid-cols-2 lg:grid-cols-3 print:grid-cols-2">
                    @foreach($cards as $term => $meaning)
                        <details class="flashcard border border-gray-300 rounded-md p-4 break-inside-avoid">
                            <summary class="cursor-pointer font-medium text-gray-900">{{ $term }}</summary>

                            <p class="mt-2 text-gray-700">{{ $meaning }}</p>
                        </details>
                    @endforeach
                </div>
            @endforeach
        </main>

        <div class="print:hidden">
            @include('components.footer')
        </div>

        <script>
            const cards = document.querySelectorAll('.flashcard');
            let closedCards = [];

            //show all the meanings on paper, then close the cards that were closed before
            window.addEventListener('beforeprint', () => {
                closedCards = [...cards].filter(card => !card.open);
                closedCards.forEach(card => card.open = true);
            });

            window.addEventListener('afterprint', () => closedCards.forEach(card => card.open = false));

            document.getElementById('print-cards').addEventListener('click', () => window.print());
        </script>
    </body>
</html>
