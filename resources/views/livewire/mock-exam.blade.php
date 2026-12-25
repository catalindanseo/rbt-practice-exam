<div class="mt-8">
    @php($total = $exam->questions->count())

    @if(!$startedAt)
        {{--- --- Start ---------------------------------------------------------------------------------------------}}
        <ul class="list-disc pl-6 space-y-2 text-lg text-gray-700">
            <li>{{ $total }} multiple-choice questions, {{ $exam->duration_minutes }} minutes.</li>
            <li>You can skip questions, mark them for review and change your answers until you submit.</li>
            <li>The correct answers and explanations are shown at the end.</li>
            <li>If you refresh the page, you can continue where you left off. The timer keeps running.</li>
        </ul>

        <button type="button" wire:click="start" class="mt-8 bg-blue-600 rounded-full px-6 py-2.5 text-white text-lg cursor-pointer">
            Start the exam
        </button>
    @elseif($finishedAt)
        {{--- --- Results -------------------------------------------------------------------------------------------}}
        @php($percent = (int) round($this->correctCount * 100 / $total))
        @php($minutes = (int) ceil(($finishedAt - $startedAt) / 60))

        <h2 class="text-2xl font-medium text-gray-900">Results</h2>

        <div class="mt-4 bg-blue-200 rounded-md py-3 px-8 max-w-max font-medium text-gray-900 text-lg">
            {{ $this->correctCount }} of {{ $total }} correct ({{ $percent }}%)
        </div>

        <p class="mt-4 text-gray-700 md:max-w-2/3">
            You answered {{ $this->answeredCount }} of {{ $total }} questions in {{ $minutes }} {{ Str::plural('minute', $minutes) }}. The BACB does not publish a passing percentage, so this score does not predict a pass. Use it to find the areas you should study more.
        </p>

        @include('livewire.partials.domain-scores')

        <button type="button" wire:click="start" class="mt-8 bg-blue-600 rounded-full px-6 py-2.5 text-white cursor-pointer">
            Take the exam again
        </button>

        <h3 class="mt-10 text-xl font-medium text-gray-900">Review your answers</h3>

        <div class="mt-4 space-y-3 md:max-w-2/3">
            @foreach($exam->questions as $index => $question)
                @php($correct = $this->isCorrect($question))
                @php($selected = $question->answers->firstWhere('id', $answers[$question->id] ?? null))

                <details class="border border-gray-300 rounded-md p-4" wire:key="review-{{ $question->id }}">
                    <summary class="cursor-pointer text-gray-900">
                        <span class="font-medium {{ $correct ? 'text-green-700' : 'text-red-700' }}">{{ $correct ? 'Correct' : ($selected ? 'Incorrect' : 'Not answered') }}</span>
                        · {{ $index + 1 }}. {{ $question->title }}
                    </summary>

                    <div class="mt-3 space-y-2 text-gray-800">
                        @if($selected && !$correct)
                            <p><b>Your answer:</b> {{ $selected->title }}</p>
                        @endif

                        <p><b>Correct answer:</b> {{ $question->answers->firstWhere('is_correct', true)?->title }}</p>

                        <p>{{ $question->explanation_correct }}</p>
                    </div>
                </details>
            @endforeach
        </div>
    @else
        {{--- --- Questions -----------------------------------------------------------------------------------------}}
        <div class="sticky top-0 z-10 bg-white border-b border-gray-300 py-3 flex items-center justify-between gap-4">
            <div class="text-gray-800">{{ $this->answeredCount }} of {{ $total }} answered</div>

            <div class="font-medium text-lg text-gray-900 tabular-nums"
                 role="timer"
                 wire:ignore
                 x-data="{
                     end: Date.now() + {{ $this->secondsLeft }} * 1000,
                     left: {{ $this->secondsLeft }},
                     tick() {
                         this.left = Math.max(0, Math.ceil((this.end - Date.now()) / 1000));

                         if (this.left === 0) {
                             clearInterval(this.interval);
                             $wire.finish();
                         }
                     },
                     init() { this.interval = setInterval(() => this.tick(), 1000) },
                     destroy() { clearInterval(this.interval) },
                 }"
                 x-text="'Time left: ' + Math.floor(left / 60) + ':' + String(left % 60).padStart(2, '0')"
            ></div>
        </div>

        <div class="mt-6 text-gray-800">Question <b>{{ $currentIndex + 1 }}</b> of <b>{{ $total }}</b></div>

        <fieldset class="mt-3" wire:key="question-{{ $this->currentQuestion->id }}">
            <legend class="text-lg font-medium text-gray-900">{{ $this->currentQuestion->title }}</legend>

            <div class="mt-5 space-y-2 md:max-w-2/3">
                @foreach($this->currentQuestion->answers as $answer)
                    @php($isSelected = ($answers[$this->currentQuestion->id] ?? null) === $answer->id)

                    <label wire:key="answer-{{ $answer->id }}"
                           class="border flex items-center space-x-3 p-4 rounded-md cursor-pointer {{ $isSelected ? 'border-blue-500 bg-blue-100' : 'border-gray-100 bg-gray-100 hover:bg-blue-50' }}"
                    >
                        <input type="radio"
                               name="question-{{ $this->currentQuestion->id }}"
                               wire:click="selectAnswer({{ $answer->id }})"
                               @checked($isSelected)
                        >

                        <span>{{ $answer->title }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        @php($isFlagged = in_array($this->currentQuestion->id, $flagged))

        <div class="mt-5 flex flex-wrap items-center gap-3 md:max-w-2/3">
            <button type="button" wire:click="showQuestion({{ $currentIndex - 1 }})" @disabled($currentIndex === 0) class="border border-gray-400 rounded-full px-5 py-2 cursor-pointer disabled:opacity-40 disabled:cursor-default">
                Previous
            </button>

            <button type="button" wire:click="toggleFlag" aria-pressed="{{ $isFlagged ? 'true' : 'false' }}" class="border border-gray-400 rounded-full px-5 py-2 cursor-pointer {{ $isFlagged ? 'bg-yellow-200' : '' }}">
                {{ $isFlagged ? 'Marked for review' : 'Mark for review' }}
            </button>

            @if($currentIndex < $total - 1)
                <button type="button" wire:click="showQuestion({{ $currentIndex + 1 }})" class="bg-blue-600 text-white rounded-full px-6 py-2 cursor-pointer">
                    Next
                </button>
            @endif
        </div>

        <h2 class="mt-10 font-medium text-gray-900">All questions</h2>

        <div class="mt-3 flex flex-wrap gap-2 lg:max-w-2/3">
            @foreach($exam->questions as $index => $question)
                <button type="button"
                        wire:key="nav-{{ $question->id }}"
                        wire:click="showQuestion({{ $index }})"
                        aria-label="Question {{ $index + 1 }}{{ isset($answers[$question->id]) ? ', answered' : '' }}{{ in_array($question->id, $flagged) ? ', marked for review' : '' }}"
                        class="border rounded-md py-2 w-9 text-center text-sm cursor-pointer {{ in_array($question->id, $flagged) ? 'bg-yellow-200' : (isset($answers[$question->id]) ? 'bg-blue-100' : 'bg-white') }} {{ $currentIndex === $index ? 'border-blue-600 ring-2 ring-blue-400' : 'border-gray-300' }}"
                >
                    {{ $index + 1 }}
                </button>
            @endforeach
        </div>

        <p class="mt-3 text-sm text-gray-700">Blue: answered. Yellow: marked for review.</p>

        {{--- --- Submit, with a confirmation -------------------------------------------------------------------}}
        <div class="mt-8" x-data="{ confirming: false }">
            <button type="button" x-show="!confirming" x-on:click="confirming = true" class="bg-gray-900 text-white rounded-full px-6 py-2.5 cursor-pointer">
                Submit the exam
            </button>

            <div x-show="confirming" x-cloak class="flex flex-wrap items-center gap-3">
                <span class="text-gray-900">{{ $total - $this->answeredCount }} questions have no answer. Submit now?</span>

                <button type="button" wire:click="finish" class="bg-gray-900 text-white rounded-full px-5 py-2 cursor-pointer">Yes, submit</button>

                <button type="button" x-on:click="confirming = false" class="border border-gray-400 rounded-full px-5 py-2 cursor-pointer">Keep working</button>
            </div>
        </div>
    @endif
</div>
