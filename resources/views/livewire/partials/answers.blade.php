{{--
    Answer buttons, inside an element with the Alpine property "choice".
    revealed: the correct and the wrong answer are shown and the choice is final.
    save: the choice is saved right away, otherwise only after "Check answer".
--}}
@php($selected = $answers[$this->currentQuestion->id] ?? null)

<h2 class="text-question outline-none" tabindex="-1" data-question>
    {{ $this->currentQuestion->title }}
</h2>

<div class="mt-5 space-y-3" role="group" aria-label="Answers">
    @foreach($this->currentQuestion->answers as $index => $answer)
        @php($isSelected = $selected === $answer->id)
        @php($state = match (true) {
            $revealed && $answer->is_correct => 'correct',
            $revealed && $isSelected => 'wrong',
            $isSelected => 'selected',
            default => 'default',
        })

        <button type="button"
                wire:key="answer-{{ $answer->id }}-{{ $revealed ? 'revealed' : 'open' }}"
                class="answer"
                data-answer
                data-state="{{ $state }}"
                aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                @if($revealed)
                    disabled
                @else
                    x-on:click="choice = {{ $answer->id }}{{ $save ? '; $wire.selectAnswer(choice)' : '' }}"
                    x-bind:data-state="choice === {{ $answer->id }} ? 'selected' : 'default'"
                    x-bind:aria-pressed="choice === {{ $answer->id }}"
                @endif
        >
            <span class="answer-letter">{{ chr(65 + $index) }}</span>

            <span class="answer-text">{{ $answer->title }}</span>

            @if($state === 'correct')
                <span class="answer-status"><x-heroicon-s-check-circle aria-hidden="true" /> Correct</span>
            @elseif($state === 'wrong')
                <span class="answer-status"><x-heroicon-s-x-circle aria-hidden="true" /> Your answer</span>
            @endif
        </button>
    @endforeach
</div>
