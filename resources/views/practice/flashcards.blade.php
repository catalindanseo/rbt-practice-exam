@use('App\Support\Schema')
@php
    $count = collect($flashcards)->sum(fn ($cards) => count($cards));
    $title = $count . ' Free RBT Flashcards, With PDF | ' . config('site.name');
    $description = $count . ' free RBT flashcards with the key terms of all six content areas of the 3rd edition outline. Study on your phone, print them or save a PDF.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" :breadcrumbs="['Flashcards' => route('flashcards')]" :schema="[Schema::flashcards(array_merge(...array_values($flashcards)))]">
    <h1 class="text-title">RBT flashcards</h1>

    <p class="text-lead max-w-prose mt-4 print:hidden">
        {{ $count }} key terms for the RBT exam. Say the meaning out loud, then select the card to check it.
    </p>

    <button type="button" id="print-cards" class="btn btn-secondary mt-6 print:hidden">
        <x-heroicon-o-printer aria-hidden="true" /> Print or save as PDF
    </button>

    <nav class="mt-8 flex flex-wrap gap-x-6 gap-y-2 print:hidden" aria-label="Content areas">
        @foreach(array_keys($flashcards) as $value)
            @php($domain = App\Enums\ExamDomain::from($value))

            <a href="#{{ $value }}" class="flex items-center gap-2.5 py-1 font-semibold underline-offset-4 hover:underline"><x-area-icon :domain="$domain" small /> {{ $domain->getLabel() }}</a>
        @endforeach
    </nav>

    @foreach($flashcards as $value => $cards)
        @php($domain = App\Enums\ExamDomain::from($value))

        <section id="{{ $value }}" class="scroll-mt-4 pt-12 print:pt-6" data-area="{{ $value }}">
            <div class="flex items-center gap-3.5">
                <x-area-icon :domain="$domain" class="print:hidden" />

                <h2 class="text-heading">{{ $domain->getLabel() }}</h2>
            </div>

            <div class="mt-5 grid items-start gap-3 md:grid-cols-2 lg:grid-cols-3 print:grid-cols-2">
                @foreach($cards as $term => $meaning)
                    <details class="flashcard break-inside-avoid">
                        <summary>{{ $term }} <x-heroicon-o-chevron-down class="print:hidden" aria-hidden="true" /></summary>

                        <p>{{ $meaning }}</p>
                    </details>
                @endforeach
            </div>

            <p class="mt-4 print:hidden"><a href="{{ route('study-guide.area', $domain) }}" class="link">Read the {{ $domain->getLabel() }} study guide</a></p>
        </section>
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
