@php($total = $this->questions->count())

<div class="mt-4 scroll-mt-4" @if($startedAt && !$finishedAt) x-on:keydown.window="press($event)" @endif @include('livewire.partials.controls')>
    @if(!$startedAt)
        {{--- --- Start ---------------------------------------------------------------------------------------------}}
        <p class="text-lg max-w-prose">{{ $exam->description }}</p>

        <dl class="mt-6 grid grid-cols-2 gap-3 max-w-md">
            <div class="rounded-2xl bg-sun p-5">
                <dd class="font-display text-6xl font-extrabold leading-none">{{ $total }}</dd>
                <dt class="mt-1 text-lg font-semibold">questions</dt>
            </div>

            <div class="rounded-2xl bg-sun p-5">
                <dd class="font-display text-6xl font-extrabold leading-none">{{ $exam->duration_minutes }}</dd>
                <dt class="mt-1 text-lg font-semibold">minutes</dt>
            </div>
        </dl>

        <button type="button" wire:click="start" class="btn btn-main mt-6 w-full sm:w-auto sm:px-10 text-lg">
            Start the exam
        </button>

        <ul class="mt-6 list-disc pl-5 space-y-2 max-w-prose">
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
                <span class="text-ink-soft">Question {{ $currentIndex + 1 }} of {{ $total }}</span>

                <span class="font-display font-bold text-xl tabular-nums rounded-full px-3 py-0.5"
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
                      x-bind:class="left <= 300 ? 'bg-red-100 text-red-800' : 'bg-sun'"
                      x-text="Math.floor(left / 60) + ':' + String(left % 60).padStart(2, '0') + ' left'"
                ></span>
            </div>

            @include('livewire.partials.progress-bar')
        </div>

        <div class="mt-3 lg:flex lg:gap-12">
            <div class="flex-1 min-w-0">
                @include('livewire.partials.answers', ['revealed' => false])

                {{--- --- Buttons, always within thumb reach on phones ------------------------------------------}}
                <div class="sticky bottom-0 mt-4 flex items-center justify-between gap-2 bg-white py-3">
                    <button type="button" data-previous wire:click="showQuestion({{ $currentIndex - 1 }})" @disabled($currentIndex === 0) class="btn btn-line px-4!">
                        Previous
                    </button>

                    <button type="button" wire:click="toggleFlag" aria-pressed="{{ $isFlagged ? 'true' : 'false' }}" class="btn px-4! {{ $isFlagged ? 'bg-sun' : 'btn-line' }}">
                        {{ $isFlagged ? 'Marked' : 'Mark' }}<span class="sr-only sm:not-sr-only">&nbsp;for review</span>
                    </button>

                    <button type="button" data-next wire:click="showQuestion({{ $currentIndex + 1 }})" @disabled($currentIndex >= $total - 1) class="btn btn-main">
                        Next
                    </button>
                </div>

                <p class="hidden lg:block text-sm text-ink-soft">Keyboard: A to D to answer, left and right arrows to move.</p>
            </div>

            @php($states = $this->questions->mapWithKeys(fn ($question) => [
                $question->id => match (true) {
                    in_array($question->id, $flagged) => ['border-ink bg-sun', isset($answers[$question->id]) ? 'answered, marked for review' : 'not answered, marked for review'],
                    isset($answers[$question->id]) => ['border-pen bg-pen text-white', 'answered'],
                    default => null,
                },
            ])->filter()->all())

            <div class="mt-4 lg:mt-0">
                @include('livewire.partials.question-list', ['states' => $states, 'legend' => 'Blue: answered. Yellow: marked for review.'])

                {{--- --- Submit, with a confirmation ---------------------------------------------------------------}}
                <div class="mt-5 lg:w-72" x-data="{ confirming: false }">
                    <button type="button" x-show="!confirming" x-on:click="confirming = true" class="btn btn-line w-full">
                        Submit the exam
                    </button>

                    <div x-show="confirming" x-cloak class="rounded-xl bg-sun-light p-4">
                        <p>{{ $unanswered ? $unanswered . ' ' . Str::plural('question', $unanswered) . ' without an answer. Submit now?' : 'You answered every question. Submit now?' }}</p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button" wire:click="finish" class="btn btn-main">Yes, submit</button>

                            <button type="button" x-on:click="confirming = false" class="btn btn-line">Keep working</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
