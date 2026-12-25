@php
    $title = 'Free RBT Flashcards | ' . config('site.name');
    $description = 'Study the key terms for the RBT exam with free flashcards for all six content areas. Print them or save them as a PDF.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams">
    <h1 class="text-4xl font-extrabold md:text-5xl">RBT Flashcards</h1>

    <p class="text-lg max-w-prose mt-4 print:hidden">
        {{ collect($flashcards)->sum(fn ($cards) => count($cards)) }} key terms for the RBT exam. Say the meaning out loud, then select the card to check it.
    </p>

    <button type="button" id="print-cards" class="btn btn-main mt-6 print:hidden">
        Print or save as PDF
    </button>

    @foreach($flashcards as $domain => $cards)
        <h2 class="mt-12 text-3xl font-bold print:mt-6">{{ App\Enums\ExamDomain::from($domain)->getLabel() }}</h2>

        <div class="mt-4 grid items-start gap-4 md:grid-cols-2 lg:grid-cols-3 print:grid-cols-2">
            @foreach($cards as $term => $meaning)
                <details class="flashcard group rounded-xl border-2 border-ink p-4 break-inside-avoid open:bg-sun-light print:bg-white">
                    <summary class="flex list-none [&::-webkit-details-marker]:hidden items-center justify-between gap-3 cursor-pointer font-display text-xl font-bold">
                        {{ $term }}

                        <span class="flex-none text-pen text-base font-sans group-open:hidden" aria-hidden="true">Show</span>
                    </summary>

                    <p class="mt-2 border-t-2 border-pen pt-2">{{ $meaning }}</p>
                </details>
            @endforeach
        </div>
    @endforeach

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
</x-layout>
