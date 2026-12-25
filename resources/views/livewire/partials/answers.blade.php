{{-- Answer buttons. With $revealed the correct and the wrong answer are marked and the choice is final. --}}
@php($selected = $answers[$this->currentQuestion->id] ?? null)

<h2 class="font-sans text-xl font-semibold leading-snug outline-none md:text-2xl" tabindex="-1" data-question>
    {{ $this->currentQuestion->title }}
</h2>

<div class="mt-5 space-y-3" role="group" aria-label="Answers" wire:key="answers-{{ $this->currentQuestion->id }}">
    @foreach($this->currentQuestion->answers as $index => $answer)
        @php($isSelected = $selected === $answer->id)
        @php($state = match (true) {
            $revealed && $answer->is_correct => 'correct',
            $revealed && $isSelected => 'wrong',
            $isSelected => 'selected',
            default => 'default',
        })

        <button type="button"
                wire:key="answer-{{ $answer->id }}"
                wire:click="selectAnswer({{ $answer->id }})"
                data-answer
                aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                @disabled($revealed)
                @class([
                    'w-full flex items-center gap-3 rounded-xl border-2 p-3.5 text-left',
                    'cursor-pointer hover:border-pen hover:bg-pen-light' => !$revealed && !$isSelected,
                    'border-line' => $state === 'default',
                    'border-pen bg-pen-light' => $state === 'selected',
                    'border-green-700 bg-green-50' => $state === 'correct',
                    'border-red-700 bg-red-50' => $state === 'wrong',
                ])
        >
            <span @class([
                'flex-none w-8 h-8 rounded-lg flex items-center justify-center font-display font-bold',
                'bg-sun-light' => $state === 'default',
                'bg-pen text-white' => $state === 'selected',
                'bg-green-700 text-white' => $state === 'correct',
                'bg-red-700 text-white' => $state === 'wrong',
            ])>{{ chr(65 + $index) }}</span>

            <span class="flex-1">{{ $answer->title }}</span>

            @if($state === 'correct')
                <span class="font-semibold text-green-800">Correct</span>
            @elseif($state === 'wrong')
                <span class="font-semibold text-red-800">Your answer</span>
            @endif
        </button>
    @endforeach
</div>
