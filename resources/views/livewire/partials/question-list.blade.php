{{-- Question numbers: always visible next to the question on large screens, behind a button on phones. --}}
<aside class="lg:w-72 lg:flex-none" x-data="{ open: false }">
    <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open" class="lg:hidden btn btn-line w-full">
        All questions
    </button>

    <div class="mt-3 lg:mt-0 lg:block!" x-show="open" x-cloak>
        <h2 class="hidden lg:block text-xl font-bold">All questions</h2>

        <div class="mt-3 grid grid-cols-7 gap-2">
            @foreach($this->questions as $index => $question)
                @php([$style, $label] = $states[$question->id] ?? ['border-line bg-white', 'not answered'])

                <button type="button"
                        wire:key="number-{{ $question->id }}"
                        wire:click="showQuestion({{ $index }})"
                        x-on:click="open = false"
                        aria-label="Question {{ $index + 1 }}, {{ $label }}"
                        @if($index === $currentIndex) aria-current="true" @endif
                        class="h-10 rounded-lg border text-sm cursor-pointer {{ $style }} {{ $index === $currentIndex ? 'ring-2 ring-offset-1 ring-ink' : '' }}"
                >{{ $index + 1 }}</button>
            @endforeach
        </div>

        <p class="mt-3 text-sm text-ink-soft">{{ $legend }}</p>
    </div>
</aside>
