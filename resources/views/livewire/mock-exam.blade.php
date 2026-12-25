@php($total = $this->questions->count())

<div class="scroll-mt-4" @include('livewire.partials.screen')>
    @if(!$startedAt)
        {{--- --- Start ---------------------------------------------------------------------------------------------}}
        <div class="lg:grid lg:grid-cols-2 lg:gap-14 lg:items-start">
            <div>
                <p class="text-lead max-w-prose">{{ $exam->description }}</p>

                <dl class="mt-6 flex gap-10">
                    @foreach([$total => 'questions', $exam->duration_minutes => 'minutes'] as $number => $label)
                        <div class="flex flex-col-reverse">
                            <dt class="font-semibold text-ink-muted">{{ $label }}</dt>
                            <dd class="text-display text-brand">{{ $number }}</dd>
                        </div>
                    @endforeach
                </dl>

                <button type="button" wire:click="start" class="btn btn-primary mt-7 w-full sm:w-auto sm:px-10">
                    Start the exam <x-heroicon-o-arrow-right aria-hidden="true" />
                </button>
            </div>

            <ul class="card mt-8 space-y-5 lg:mt-0 lg:p-7">
                @foreach([
                    ['heroicon-o-flag', 'Skip, mark, change your mind', 'You can go back to any question until you submit.'],
                    ['heroicon-o-eye-slash', 'Hide the time', 'If the clock makes you nervous, hide it. It comes back for the last five minutes.'],
                    ['heroicon-o-arrow-path', 'Come back later', 'If you close the page you can continue in the same browser. The clock keeps running.'],
                    ['heroicon-o-light-bulb', 'Learn from it', 'After you submit, every answer is explained and scored by content area.'],
                ] as [$icon, $heading, $text])
                    <li class="flex gap-4">
                        @svg($icon, 'w-7 h-7 flex-none text-brand', ['aria-hidden' => 'true'])

                        <div><b>{{ $heading }}</b><br>{{ $text }}</div>
                    </li>
                @endforeach
            </ul>
        </div>
    @elseif($finishedAt)
        @php($minutes = (int) ceil(($finishedAt - $startedAt) / 60))

        @include('livewire.partials.results', [
            'summary' => 'You answered ' . $this->answeredCount . ' of ' . $total . ' questions in ' . $minutes . ' ' . Str::plural('minute', $minutes) . '. The BACB does not publish a passing percentage, so this score does not predict a pass.',
            'restart' => 'start',
            'restartLabel' => 'Take the exam again',
        ])

        @include('livewire.partials.report')
    @else
        @php($current = $this->currentQuestion)
        @php($isFlagged = in_array($current->id, $flagged))
        @php($isLast = $currentIndex >= $total - 1)
        @php($unanswered = $total - $this->answeredCount)

        {{--- --- Progress and time ---------------------------------------------------------------------------------}}
        <div class="sticky top-0 z-10 bg-surface pt-1 pb-3">
            <div class="flex items-center justify-between gap-4">
                <span class="font-semibold">{{ $reviewing ? $this->answeredCount . ' of ' . $total . ' answered' : 'Question ' . ($currentIndex + 1) . ' of ' . $total }}</span>

                @include('livewire.partials.timer')
            </div>

            @include('livewire.partials.progress')
        </div>

        <p wire:offline class="notice mt-3" data-tone="warning" role="alert">You are offline. New answers are not saved until you are connected again.</p>

        @if($reviewing)
            {{--- --- Review before submitting ----------------------------------------------------------------------}}
            <div class="mt-5" wire:key="review" x-data="{ filter: 'all' }">
                <h2 class="text-title outline-none" tabindex="-1" data-question>Review before you submit</h2>

                <p class="mt-3 text-lead max-w-prose">Select a question to go back to it.</p>

                <div class="filter mt-5" role="group" aria-label="Show">
                    @foreach(['all' => "All $total", 'unanswered' => "Unanswered $unanswered", 'marked' => 'Marked ' . count($flagged)] as $value => $label)
                        <button type="button" x-on:click="filter = '{{ $value }}'" x-bind:aria-pressed="filter === '{{ $value }}'">{{ $label }}</button>
                    @endforeach
                </div>

                <ul class="mt-5 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($this->questions as $index => $question)
                        @php($isAnswered = isset($answers[$question->id]))
                        @php($isMarked = in_array($question->id, $flagged))

                        <li wire:key="review-{{ $question->id }}" x-show="filter === 'all' || (filter === 'unanswered' && {{ $isAnswered ? 'false' : 'true' }}) || (filter === 'marked' && {{ $isMarked ? 'true' : 'false' }})">
                            <button type="button" wire:click="showQuestion({{ $index }})" class="flex w-full items-center gap-3 rounded-control py-1.5 pr-3 pl-1.5 text-left cursor-pointer hover:bg-surface-subtle">
                                <span class="number w-10 flex-none" data-state="{{ $isAnswered ? 'answered' : '' }}" @if($isMarked) data-marked @endif>{{ $index + 1 }}</span>

                                <span>{{ $isAnswered ? 'Answered' : 'Not answered' }}{{ $isMarked ? ', marked' : '' }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>

                @if($unanswered)
                    <p class="notice mt-6 max-w-prose" data-tone="warning">
                        <x-heroicon-o-exclamation-triangle aria-hidden="true" />

                        <span>{{ $unanswered }} {{ Str::plural('question', $unanswered) }} without an answer. A blank answer counts as wrong here, so choose your best guess.</span>
                    </p>
                @endif

                <div class="sticky bottom-0 mt-4 flex justify-between gap-3 bg-surface py-3">
                    <button type="button" wire:click="showQuestion({{ $currentIndex }})" class="btn btn-secondary px-4" aria-label="Back to question {{ $currentIndex + 1 }}">
                        <x-heroicon-o-arrow-left aria-hidden="true" /> Question {{ $currentIndex + 1 }}
                    </button>

                    <button type="button" wire:click="finish" class="btn btn-primary">Submit the exam</button>
                </div>
            </div>
        @else
            <div class="mt-4 lg:grid lg:grid-cols-[minmax(0,1fr)_19rem] lg:gap-14" wire:key="questions">
                <div>
                    <div wire:key="question-{{ $current->id }}" x-data="{ choice: {{ $answers[$current->id] ?? 'null' }} }">
                        @include('livewire.partials.answers', ['revealed' => false, 'save' => true])
                    </div>

                    {{--- --- Buttons, always within thumb reach ----------------------------------------------------}}
                    <div class="sticky bottom-0 mt-3 flex items-center gap-2 sm:gap-3 bg-surface py-3">
                        <button type="button" data-previous wire:click="showQuestion({{ $currentIndex - 1 }})" @disabled($currentIndex === 0) class="btn btn-secondary btn-icon" aria-label="Previous question">
                            <x-heroicon-o-arrow-left aria-hidden="true" />
                        </button>

                        <button type="button" wire:click="toggleFlag" aria-pressed="{{ $isFlagged ? 'true' : 'false' }}" class="btn btn-secondary px-4">
                            @svg($isFlagged ? 'heroicon-s-flag' : 'heroicon-o-flag', ['aria-hidden' => 'true'])

                            <span>{{ $isFlagged ? 'Marked' : 'Mark' }}<span class="sr-only sm:not-sr-only"> for review</span></span>
                        </button>

                        <button type="button" data-next wire:click="{{ $isLast ? 'review' : 'showQuestion(' . ($currentIndex + 1) . ')' }}" class="btn btn-primary ml-auto px-4 sm:min-w-40">
                            {{ $isLast ? 'Review' : 'Next' }} <x-heroicon-o-arrow-right aria-hidden="true" />
                        </button>
                    </div>

                    <p class="hidden lg:block mt-1 text-small text-ink-muted">Keyboard: A to D to answer, arrows to move.</p>
                </div>

                <aside class="mt-4 lg:mt-0">
                    @include('livewire.partials.question-list', ['states' => array_map(fn () => 'answered', $answers), 'marked' => $flagged])

                    <button type="button" wire:click="review" class="btn btn-secondary mt-4 w-full">Review and submit</button>
                </aside>
            </div>
        @endif
    @endif
</div>
