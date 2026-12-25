<div class="mt-4 scroll-mt-4" @if(!$finished) x-on:keydown.window="press($event)" @endif @include('livewire.partials.controls')>
    @if($this->questions->isEmpty())
        <p class="text-lg text-gray-700">There are no questions here yet.</p>
    @elseif($finished)
        @include('livewire.partials.results', [
            'summary' => $this->answeredCount < $this->questions->count() ? 'You answered ' . $this->answeredCount . ' questions.' : null,
            'restart' => 'startOver',
            'restartLabel' => $exam || $domain || $missed ? 'Start over' : 'Try ' . $this->questions->count() . ' other questions',
        ])
    @else
        @php($total = $this->questions->count())
        @php($current = $this->currentQuestion)
        @php($answered = isset($answers[$current->id]))
        @php($isLast = $current->is($this->questions->last()))

        {{--- --- Progress ------------------------------------------------------------------------------------------}}
        <div class="flex justify-between gap-4 text-sm text-gray-700">
            <span>Question {{ $currentIndex + 1 }} of {{ $total }}</span>

            @if($answers)
                <span>{{ $this->correctCount }} of {{ $this->answeredCount }} correct so far</span>
            @endif
        </div>

        <div class="mt-2 h-2 bg-gray-200 rounded-full" aria-hidden="true">
            <div class="h-2 bg-blue-600 rounded-full transition-all" style="width: {{ $this->answeredCount * 100 / $total }}%"></div>
        </div>

        <div class="mt-6 lg:flex lg:gap-12">
            <div class="flex-1 min-w-0">
                @include('livewire.partials.answers', ['revealed' => $answered])

                {{--- --- Explanation -----------------------------------------------------------------------------}}
                <div aria-live="polite">
                    @if($answered)
                        @php($correct = $this->isCorrect($current))
                        @php($explanation = $correct ? $current->explanation_correct : ($current->explanation_wrong ?: $current->explanation_correct))

                        <div data-explanation class="mt-4 scroll-mb-24 rounded-xl p-4 {{ $correct ? 'bg-green-50' : 'bg-red-50' }}">
                            <p class="font-medium {{ $correct ? 'text-green-800' : 'text-red-800' }}">{{ $correct ? 'Correct' : 'Not quite' }}</p>

                            @if($explanation)
                                <p class="mt-1 text-gray-800">{{ $explanation }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                {{--- --- Buttons, "Next" stays in view after an answer -----------------------------------------}}
                <div class="{{ $answered ? 'sticky bottom-0' : '' }} mt-4 flex items-center justify-between gap-3 bg-white py-3">
                    <button type="button" data-previous wire:click="showQuestion({{ $currentIndex - 1 }})" @disabled($currentIndex === 0) class="border border-gray-400 rounded-full px-5 py-3 cursor-pointer disabled:invisible">
                        Previous
                    </button>

                    @if(!$isLast)
                        <button type="button" data-next wire:click="showQuestion({{ $currentIndex + 1 }})" class="rounded-full px-8 py-3 font-medium cursor-pointer {{ $answered ? 'bg-blue-600 text-white' : 'border border-gray-400' }}">
                            {{ $answered ? 'Next' : 'Skip' }}
                        </button>
                    @else
                        <button type="button" data-next wire:click="finish" class="rounded-full px-8 py-3 font-medium cursor-pointer {{ $answered ? 'bg-blue-600 text-white' : 'border border-gray-400' }}">
                            See results
                        </button>
                    @endif
                </div>

                <p class="hidden lg:block text-sm text-gray-600">Keyboard: A to D to answer, left and right arrows to move.</p>
            </div>

            @php($states = $this->questions->whereIn('id', array_keys($answers))->mapWithKeys(fn ($question) => [
                $question->id => $this->isCorrect($question) ? ['border-green-700 bg-green-700 text-white', 'correct'] : ['border-red-700 bg-red-700 text-white', 'incorrect'],
            ])->all())

            <div class="mt-4 lg:mt-0">
                @include('livewire.partials.question-list', ['states' => $states, 'legend' => 'Green: correct. Red: incorrect.'])

                @if($answers)
                    <button type="button" wire:click="startOver" wire:confirm="Start over? Your answers in this test will be cleared." class="mt-3 py-2 text-gray-700 underline cursor-pointer">Start over</button>
                @endif
            </div>
        </div>
    @endif
</div>
