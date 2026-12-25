<div class="scroll-mt-4" @include('livewire.partials.screen')>
    @if($this->questions->isEmpty())
        <p class="text-lead">There are no questions here yet.</p>
    @elseif($finishedAt)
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

        <div class="{{ $compact ? '' : 'lg:grid lg:grid-cols-[minmax(0,1fr)_19rem] lg:gap-14' }}">
            <div>
                {{--- --- Progress ----------------------------------------------------------------------------------}}
                <div class="flex justify-between gap-4 text-small font-semibold text-ink-muted">
                    <span>Question {{ $currentIndex + 1 }} of {{ $total }}</span>

                    @if($answers)
                        <span>{{ $this->correctCount }} of {{ $this->answeredCount }} correct so far</span>
                    @endif
                </div>

                @include('livewire.partials.progress')

                {{-- an answer is checked in two steps, so a wrong tap can still be changed --}}
                <div class="mt-6" wire:key="question-{{ $current->id }}" x-data="{ choice: null }">
                    @if(($compact || $missed) && $current->domain)
                        <p class="mb-3 flex items-center gap-2 text-small font-bold" data-area="{{ $current->domain->value }}">
                            <x-area-icon :domain="$current->domain" small /> <span class="text-(--area)">{{ $current->domain->getLabel() }}</span>
                        </p>
                    @endif

                    @include('livewire.partials.answers', ['revealed' => $answered, 'save' => false])

                    {{--- --- Explanation ---------------------------------------------------------------------------}}
                    <div aria-live="polite">
                        @if($answered)
                            @php($correct = $this->isCorrect($current))
                            @php($explanation = $correct ? $current->explanation_correct : ($current->explanation_wrong ?: $current->explanation_correct))

                            <div data-explanation class="notice mt-5 scroll-mb-24" data-tone="{{ $correct ? 'success' : 'danger' }}">
                                @svg($correct ? 'heroicon-s-check-circle' : 'heroicon-s-x-circle', ['aria-hidden' => 'true'])

                                <div>
                                    <p class="notice-title">{{ $correct ? 'Correct' : 'Not quite' }}</p>

                                    @if($explanation)
                                        <p class="mt-1">{{ $explanation }}</p>
                                    @endif

                                    @include('livewire.partials.study-link', ['question' => $current])

                                    <button type="button" x-on:click="$dispatch('report-question', {{ $current->id }})" class="link mt-2 py-1 text-small text-ink">Report a problem</button>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{--- --- Buttons, within thumb reach on the test pages --------------------------------------------}}
                    <div class="{{ $compact ? '' : 'sticky bottom-0' }} mt-3 flex items-center gap-3 bg-surface py-3">
                        <button type="button" data-previous wire:click="showQuestion({{ $currentIndex - 1 }})" @disabled($currentIndex === 0) class="btn btn-secondary btn-icon disabled:hidden" aria-label="Previous question">
                            <x-heroicon-o-arrow-left aria-hidden="true" />
                        </button>

                        @if($answered)
                            <button type="button" data-next wire:key="next" wire:click="{{ $isLast ? 'finish' : 'showQuestion(' . ($currentIndex + 1) . ')' }}" class="btn btn-primary ml-auto min-w-40">
                                {{ $isLast ? 'See results' : 'Next' }} <x-heroicon-o-arrow-right aria-hidden="true" />
                            </button>
                        @else
                            <button type="button" data-next wire:key="skip" wire:click="{{ $isLast ? 'finish' : 'showQuestion(' . ($currentIndex + 1) . ')' }}" class="btn btn-secondary ml-auto">
                                {{ $isLast ? 'See results' : 'Skip' }}
                            </button>

                            <button type="button" data-check wire:key="check" x-on:click="$wire.selectAnswer(choice)" x-bind:disabled="choice === null" class="btn btn-primary min-w-40">
                                Check answer
                            </button>
                        @endif
                    </div>
                </div>

                <p class="hidden lg:block mt-1 text-small text-ink-muted">Keyboard: A to D to choose, Enter to check, arrows to move.</p>
            </div>

            @if(!$compact)
                <aside class="mt-5 lg:mt-0">
                    @include('livewire.partials.question-list', [
                        'states' => $this->questions->whereIn('id', array_keys($answers))->mapWithKeys(fn ($question) => [$question->id => $this->isCorrect($question) ? 'correct' : 'wrong'])->all(),
                    ])

                    @if($answers)
                        <button type="button" wire:click="startOver" wire:confirm="Start over? Your answers in this test will be cleared." class="link mt-4 py-2">Start over</button>
                    @endif
                </aside>
            @endif
        </div>
    @endif

    @if($answers)
        @include('livewire.partials.report')
    @endif
</div>
