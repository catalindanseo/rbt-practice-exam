{{-- Question numbers: always visible next to the question on large screens, behind a button on phones. --}}
<div x-data="{ open: false }">
    <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open" class="lg:hidden btn btn-secondary w-full">
        All questions
    </button>

    <div class="mt-4 lg:mt-0 lg:block!" x-show="open" x-cloak>
        <h2 class="hidden lg:block text-heading">All questions</h2>

        <div class="mt-4 grid grid-cols-7 gap-2.5">
            @foreach($this->questions as $index => $question)
                @php($state = $states[$question->id] ?? null)
                @php($isMarked = in_array($question->id, $marked ?? []))

                <button type="button"
                        wire:key="number-{{ $question->id }}"
                        wire:click="showQuestion({{ $index }})"
                        x-on:click="open = false"
                        class="number"
                        data-state="{{ $state }}"
                        @if($isMarked) data-marked @endif
                        aria-label="Question {{ $index + 1 }}, {{ $state ?? 'not answered' }}{{ $isMarked ? ', marked for review' : '' }}"
                        @if($index === $currentIndex) aria-current="true" @endif
                >{{ $index + 1 }}</button>
            @endforeach
        </div>
    </div>
</div>
