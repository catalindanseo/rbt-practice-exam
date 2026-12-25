<div class="mt-4 scroll-mt-4" @if(!$finished) x-on:keydown.window="press($event)" @endif @include('livewire.partials.controls')>
    @if($this->questions->isEmpty())
        <p class="text-lg">There are no questions here yet.</p>
    @elseif($finished)
        @include('livewire.partials.results', [
            'summary' => $this->answeredCount < $this->questions->count() ? 'You answered ' . $this->answeredCount . ' questions.' : null,
            'restart' => 'startOver',
            'restartLabel' => $exam || $domain || $missed ? 'Start over' : 'Try ' . $this->questions->count() . ' other questions',
        ])
    @else
        @php($total = $this->questions->count())
        @php($current = $this->currentQuestion)
        @php($compact = !$exam && !$domain && !$missed)
        @php($answered = isset($answers[$current->id]))
        @php($isLast = $current->is($this->questions->last()))

        {{--- --- Progress ------------------------------------------------------------------------------------------}}
        <div class="flex justify-between gap-4 text-ink-soft">
            <span>Question {{ $currentIndex + 1 }} of {{ $total }}</span>

            @if($answers)
                <span>{{ $this->correctCount }} of {{ $this->answeredCount }} correct so far</span>
            @endif
        </div>

        @if($total <= 25)
            <x-tally :total="$total" :done="$this->answeredCount" class="mt-2 gap-x-2 gap-y-1 [&_svg]:h-7" />
        @else
            @include('livewire.partials.progress-bar')
        @endif

        <div class="mt-5 {{ $compact ? '' : 'lg:flex lg:gap-12' }}">
            <div class="flex-1 min-w-0">
                @include('livewire.partials.answers', ['revealed' => $answered])

                {{--- --- Explanation -----------------------------------------------------------------------------}}
                <div aria-live="polite">
                    @if($answered)
                        @php($correct = $this->isCorrect($current))
                        @php($explanation = $correct ? $current->explanation_correct : ($current->explanation_wrong ?: $current->explanation_correct))

                        <div data-explanation class="mt-4 scroll-mb-24 rounded-xl p-4 {{ $correct ? 'bg-green-50' : 'bg-red-50' }}">
                            <p class="font-display text-xl font-bold {{ $correct ? 'text-green-800' : 'text-red-800' }}">{{ $correct ? 'Correct' : 'Not quite' }}</p>

                            @if($explanation)
                                <p class="mt-1">{{ $explanation }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                {{--- --- Buttons, "Next" stays in view after an answer -----------------------------------------}}
                <div class="{{ $answered ? 'sticky bottom-0' : '' }} mt-4 flex items-center justify-between gap-3 bg-white py-3">
                    <button type="button" data-previous wire:click="showQuestion({{ $currentIndex - 1 }})" @disabled($currentIndex === 0) class="btn btn-line disabled:invisible">
                        Previous
                    </button>

                    @if(!$isLast)
                        <button type="button" data-next wire:click="showQuestion({{ $currentIndex + 1 }})" class="btn {{ $answered ? 'btn-main' : 'btn-line' }}">
                            {{ $answered ? 'Next' : 'Skip' }}
                        </button>
                    @else
                        <button type="button" data-next wire:click="finish" class="btn {{ $answered ? 'btn-main' : 'btn-line' }}">
                            See results
                        </button>
                    @endif
                </div>

                <p class="hidden lg:block text-sm text-ink-soft">Keyboard: A to D to answer, left and right arrows to move.</p>
            </div>

            @if(!$compact)
                @php($states = $this->questions->whereIn('id', array_keys($answers))->mapWithKeys(fn ($question) => [
                    $question->id => $this->isCorrect($question) ? ['border-green-700 bg-green-700 text-white', 'correct'] : ['border-red-700 bg-red-700 text-white', 'incorrect'],
                ])->all())

                <div class="mt-4 lg:mt-0">
                    @include('livewire.partials.question-list', ['states' => $states, 'legend' => 'Green: correct. Red: incorrect.'])

                    @if($answers)
                        <button type="button" wire:click="startOver" wire:confirm="Start over? Your answers in this test will be cleared." class="mt-3 py-2 underline underline-offset-4 cursor-pointer">Start over</button>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
