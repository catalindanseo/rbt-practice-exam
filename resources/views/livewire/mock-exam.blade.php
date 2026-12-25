@php($total = $this->questions->count())

<div class="mt-4 scroll-mt-4" @if($startedAt && !$finishedAt) x-on:keydown.window="press($event)" @endif @include('livewire.partials.controls')>
    @if(!$startedAt)
        {{--- --- Start ---------------------------------------------------------------------------------------------}}
        <p class="text-lg text-gray-700">{{ $exam->description }}</p>

        <dl class="mt-6 grid grid-cols-2 gap-3 max-w-md text-center">
            <div class="rounded-xl bg-blue-50 p-4">
                <dd class="text-3xl font-bold text-blue-700">{{ $total }}</dd>
                <dt>questions</dt>
            </div>

            <div class="rounded-xl bg-blue-50 p-4">
                <dd class="text-3xl font-bold text-blue-700">{{ $exam->duration_minutes }}</dd>
                <dt>minutes</dt>
            </div>
        </dl>

        <button type="button" wire:click="start" class="mt-6 w-full sm:w-auto bg-blue-600 hover:bg-blue-700 rounded-full px-10 py-3.5 text-white text-lg font-medium cursor-pointer">
            Start the exam
        </button>

        <ul class="mt-6 list-disc pl-5 space-y-2 text-gray-700">
            <li>No account needed.</li>
            <li>Skip questions, mark them for review and change your answers until you submit.</li>
            <li>If you close or refresh the page, you can continue where you left off in the same browser. The timer keeps running.</li>
        </ul>
    @elseif($finishedAt)
        @php($minutes = (int) ceil(($finishedAt - $startedAt) / 60))

        @include('livewire.partials.results', [
            'summary' => 'You answered ' . $this->answeredCount . ' of ' . $total . ' questions in ' . $minutes . ' ' . Str::plural('minute', $minutes) . '. The BACB does not publish a passing percentage, so this score does not predict a pass.',
            'restart' => 'start',
            'restartLabel' => 'Take the exam again',
        ])
    @else
        @php($current = $this->currentQuestion)
        @php($isFlagged = in_array($current->id, $flagged))
        @php($unanswered = $total - $this->answeredCount)

        {{--- --- Progress and timer --------------------------------------------------------------------------------}}
        <div class="sticky top-0 z-10 bg-white pt-2 pb-3">
            <div class="flex items-center justify-between gap-4">
                <span class="text-gray-700">Question {{ $currentIndex + 1 }} of {{ $total }}</span>

                <span class="font-medium text-lg tabular-nums rounded-full px-3 py-0.5"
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
                      x-bind:class="left <= 300 ? 'bg-red-100 text-red-800' : 'bg-gray-100'"
                      x-text="Math.floor(left / 60) + ':' + String(left % 60).padStart(2, '0') + ' left'"
                ></span>
            </div>

            <div class="mt-2 h-2 bg-gray-200 rounded-full" aria-hidden="true">
                <div class="h-2 bg-blue-600 rounded-full transition-all" style="width: {{ $this->answeredCount * 100 / $total }}%"></div>
            </div>
        </div>

        <div class="mt-3 lg:flex lg:gap-12">
            <div class="flex-1 min-w-0">
                @include('livewire.partials.answers', ['revealed' => false])

                {{--- --- Buttons, always within thumb reach on phones ------------------------------------------}}
                <div class="sticky bottom-0 mt-4 flex items-center justify-between gap-2 bg-white py-3">
                    <button type="button" data-previous wire:click="showQuestion({{ $currentIndex - 1 }})" @disabled($currentIndex === 0) class="border border-gray-400 rounded-full px-4 py-3 cursor-pointer disabled:opacity-40 disabled:cursor-default">
                        Previous
                    </button>

                    <button type="button" wire:click="toggleFlag" aria-pressed="{{ $isFlagged ? 'true' : 'false' }}" class="rounded-full px-4 py-3 border cursor-pointer {{ $isFlagged ? 'border-yellow-500 bg-yellow-100' : 'border-gray-400' }}">
                        {{ $isFlagged ? 'Marked' : 'Mark' }}<span class="sr-only sm:not-sr-only"> for review</span>
                    </button>

                    <button type="button" data-next wire:click="showQuestion({{ $currentIndex + 1 }})" @disabled($currentIndex >= $total - 1) class="bg-blue-600 text-white rounded-full px-7 py-3 font-medium cursor-pointer disabled:opacity-40 disabled:cursor-default">
                        Next
                    </button>
                </div>

                <p class="hidden lg:block text-sm text-gray-600">Keyboard: A to D to answer, left and right arrows to move.</p>
            </div>

            @php($states = $this->questions->mapWithKeys(fn ($question) => [
                $question->id => match (true) {
                    in_array($question->id, $flagged) => ['border-yellow-500 bg-yellow-100', isset($answers[$question->id]) ? 'answered, marked for review' : 'not answered, marked for review'],
                    isset($answers[$question->id]) => ['border-blue-600 bg-blue-600 text-white', 'answered'],
                    default => null,
                },
            ])->filter()->all())

            <div class="mt-4 lg:mt-0">
                @include('livewire.partials.question-list', ['states' => $states, 'legend' => 'Blue: answered. Yellow: marked for review.'])

                {{--- --- Submit, with a confirmation ---------------------------------------------------------------}}
                <div class="mt-5 lg:w-72" x-data="{ confirming: false }">
                    <button type="button" x-show="!confirming" x-on:click="confirming = true" class="w-full bg-gray-900 text-white rounded-full px-6 py-3 cursor-pointer">
                        Submit the exam
                    </button>

                    <div x-show="confirming" x-cloak class="rounded-xl bg-gray-100 p-4">
                        <p>{{ $unanswered ? $unanswered . ' ' . Str::plural('question', $unanswered) . ' without an answer. Submit now?' : 'You answered every question. Submit now?' }}</p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button" wire:click="finish" class="bg-gray-900 text-white rounded-full px-5 py-2.5 cursor-pointer">Yes, submit</button>

                            <button type="button" x-on:click="confirming = false" class="border border-gray-400 rounded-full px-5 py-2.5 cursor-pointer">Keep working</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
